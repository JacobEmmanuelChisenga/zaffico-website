<?php

namespace Tests\Feature;

use App\Enums\GalleryItemType;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\TeamMember;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_slug_is_generated_from_title(): void
    {
        $post = NewsPost::factory()->create(['title' => 'ZAFFICO Plants One Million Trees']);

        $this->assertSame('zaffico-plants-one-million-trees', $post->slug);
    }

    public function test_slug_is_generated_from_name_for_products(): void
    {
        $product = Product::factory()->create(['name' => 'Pine Sawn Timber']);

        $this->assertSame('pine-sawn-timber', $product->slug);
    }

    public function test_duplicate_titles_get_unique_slugs(): void
    {
        $first = NewsPost::factory()->create(['title' => 'Annual General Meeting']);
        $second = NewsPost::factory()->create(['title' => 'Annual General Meeting']);
        $third = NewsPost::factory()->create(['title' => 'Annual General Meeting']);

        $this->assertSame('annual-general-meeting', $first->slug);
        $this->assertSame('annual-general-meeting-2', $second->slug);
        $this->assertSame('annual-general-meeting-3', $third->slug);
    }

    public function test_custom_slug_is_kept(): void
    {
        $post = NewsPost::factory()->create(['title' => 'Long title here', 'slug' => 'short']);

        $this->assertSame('short', $post->slug);
    }

    public function test_published_news_excludes_drafts_and_scheduled_posts(): void
    {
        $published = NewsPost::factory()->create();
        NewsPost::factory()->draft()->create();
        NewsPost::factory()->scheduled()->create();
        NewsPost::factory()->create(['published_at' => null]);

        $this->assertEquals([$published->id], NewsPost::published()->pluck('id')->all());
    }

    public function test_active_and_featured_product_scopes(): void
    {
        $featured = Product::factory()->featured()->create();
        $regular = Product::factory()->create();
        Product::factory()->featured()->inactive()->create();

        $this->assertEqualsCanonicalizing([$featured->id, $regular->id], Product::active()->pluck('id')->all());
        $this->assertEquals([$featured->id], Product::active()->featured()->pluck('id')->all());
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = ProductCategory::factory()->has(Product::factory())->create();

        $this->expectException(QueryException::class);

        $category->delete();
    }

    public function test_published_documents_exclude_unpublished_and_future_dated(): void
    {
        $visible = Document::factory()->create(['published_at' => today()]);
        $undated = Document::factory()->create(['published_at' => null]);
        Document::factory()->create(['is_published' => false]);
        Document::factory()->create(['published_at' => today()->addDay()]);

        $this->assertEqualsCanonicalizing([$visible->id, $undated->id], Document::published()->pluck('id')->all());
    }

    public function test_active_team_members_are_ordered(): void
    {
        $second = TeamMember::factory()->create(['sort_order' => 2]);
        $first = TeamMember::factory()->create(['sort_order' => 1]);
        TeamMember::factory()->create(['is_active' => false]);

        $this->assertEquals([$first->id, $second->id], TeamMember::active()->ordered()->pluck('id')->all());
    }

    public function test_replacing_an_image_deletes_the_old_file(): void
    {
        Storage::fake('public');
        $old = UploadedFile::fake()->image('old.jpg')->store('news', 'public');
        $new = UploadedFile::fake()->image('new.jpg')->store('news', 'public');
        $post = NewsPost::factory()->create(['cover_image' => $old]);

        $post->update(['cover_image' => $new]);

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($new);
    }

    public function test_deleting_a_record_deletes_its_file(): void
    {
        Storage::fake('public');
        $photo = UploadedFile::fake()->image('photo.jpg')->store('team', 'public');
        $member = TeamMember::factory()->create(['photo' => $photo]);

        $member->delete();

        Storage::disk('public')->assertMissing($photo);
    }

    public function test_deleting_an_album_deletes_its_items_and_files(): void
    {
        Storage::fake('public');
        $cover = UploadedFile::fake()->image('cover.jpg')->store('gallery/covers', 'public');
        $itemImage = UploadedFile::fake()->image('item.jpg')->store('gallery/items', 'public');
        $album = GalleryAlbum::factory()->create(['cover_image' => $cover]);
        $album->items()->create(['type' => GalleryItemType::Image, 'image_path' => $itemImage]);

        $album->delete();

        $this->assertSame(0, GalleryItem::count());
        Storage::disk('public')->assertMissing([$cover, $itemImage]);
    }

    public function test_document_file_metadata_is_recorded(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->create('report.pdf', 120, 'application/pdf')->store('documents', 'public');

        $document = Document::factory()->create(['file_path' => $path]);

        $this->assertSame(Storage::disk('public')->size($path), $document->file_size);
        $this->assertNotNull($document->mime_type);
    }

    public function test_database_seeder_runs(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, ProductCategory::count());
        $this->assertSame(8, Product::count());
        $this->assertSame(12, NewsPost::published()->count());
        $this->assertSame(3, GalleryAlbum::count());
        $this->assertSame(21, GalleryItem::count());
        $this->assertSame(10, TeamMember::count());
        $this->assertSame(4, Document::count());
        $this->assertTrue(Document::all()->every(fn (Document $document) => $document->file_size > 0));
    }
}
