<?php

namespace Tests\Feature;

use App\Enums\GalleryItemType;
use App\Models\CsrInitiative;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\TeamMember;
use Database\Seeders\DatabaseSeeder;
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

    public function test_published_gallery_albums_exclude_unpublished(): void
    {
        $published = GalleryAlbum::factory()->create();
        GalleryAlbum::factory()->unpublished()->create();

        $this->assertEquals([$published->id], GalleryAlbum::published()->pluck('id')->all());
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
        $path = UploadedFile::fake()->createWithContent('report.pdf', "%PDF-1.4\n".str_repeat('x', 2048))->store('documents', 'public');

        $document = Document::factory()->create(['file_path' => $path]);

        $this->assertSame(2057, $document->file_size);
        $this->assertSame('application/pdf', $document->mime_type);
    }

    public function test_database_seeder_runs(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(12, NewsPost::published()->count());
        $this->assertTrue(NewsPost::published()->where('slug', 'zaffico-marathon')->exists());
        $this->assertSame(5, GalleryAlbum::count());
        $this->assertSame(26, GalleryItem::count());
        $this->assertTrue(GalleryAlbum::where('slug', 'partnerships-and-events')->exists());
        $this->assertSame(16, TeamMember::count());
        $this->assertSame(8, TeamMember::where('group', 'board')->count());
        $this->assertSame(8, TeamMember::where('group', 'management')->count());
        $this->assertTrue(TeamMember::where('name', 'Dr. Alvert Namasamu Ng\'andu')->exists());
        $this->assertTrue(TeamMember::where('name', 'Brian Jere')->exists());
        $this->assertSame(5, Document::count());
        $this->assertSame(5, CsrInitiative::published()->count());
        $this->assertTrue(CsrInitiative::where('slug', 'mothers-shelter-lufwanyama')->exists());
        $this->assertTrue(CsrInitiative::where('slug', 'forest-rangers-football-club')->exists());
        $this->assertTrue(Document::where('title', 'Strategic Plan 2024 to 2028')->exists());
        $this->assertTrue(
            Document::all()->every(fn (Document $document) => $document->isExternalFile() || $document->file_size > 0)
        );
    }
}
