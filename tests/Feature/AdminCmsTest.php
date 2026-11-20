<?php

namespace Tests\Feature;

use App\Enums\DocumentCategory;
use App\Enums\GalleryItemType;
use App\Enums\TeamGroup;
use App\Filament\Resources\Documents\Pages\CreateDocument;
use App\Filament\Resources\GalleryAlbums\Pages\EditGalleryAlbum;
use App\Filament\Resources\GalleryAlbums\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\NewsPosts\Pages\CreateNewsPost;
use App\Filament\Resources\NewsPosts\Pages\EditNewsPost;
use App\Filament\Resources\NewsPosts\Pages\ListNewsPosts;
use App\Filament\Resources\TeamMembers\Pages\CreateTeamMember;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\TeamMember;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function actingAsEditor(): User
    {
        $editor = User::factory()->admin()->create();
        $this->actingAs($editor);

        return $editor;
    }

    private function actingAsSuperAdmin(): User
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $this->actingAs($superAdmin);

        return $superAdmin;
    }

    public function test_every_admin_page_loads_for_an_editor(): void
    {
        $this->actingAsEditor();
        $album = GalleryAlbum::factory()->has(GalleryItem::factory()->count(2), 'items')->create();
        NewsPost::factory(3)->create();
        TeamMember::factory(2)->create();
        Document::factory(2)->create();

        foreach (['/admin', '/admin/news', '/admin/news/create', '/admin/gallery', '/admin/gallery/create',
            "/admin/gallery/{$album->id}/edit", '/admin/team', '/admin/team/create',
            '/admin/documents', '/admin/documents/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_editor_can_create_a_news_article(): void
    {
        $this->actingAsEditor();

        Livewire::test(CreateNewsPost::class)
            ->fillForm([
                'title' => 'New Nursery Opens in Ndola',
                'slug' => 'new-nursery-opens-in-ndola',
                'excerpt' => 'A short summary.',
                'body' => '<p>Full story.</p>',
                'is_published' => true,
                'published_at' => now()->subHour(),
                'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = NewsPost::sole();
        $this->assertSame('new-nursery-opens-in-ndola', $post->slug);
        $this->assertTrue(NewsPost::published()->whereKey($post)->exists());
        Storage::disk('public')->assertExists($post->cover_image);
    }

    public function test_news_validation_errors_are_shown(): void
    {
        $this->actingAsEditor();
        NewsPost::factory()->create(['slug' => 'taken']);

        Livewire::test(CreateNewsPost::class)
            ->fillForm(['title' => '', 'slug' => 'taken', 'body' => ''])
            ->call('create')
            ->assertHasFormErrors(['title' => 'required', 'slug' => 'unique', 'body']);
    }

    public function test_news_list_status_filter_shows_drafts(): void
    {
        $this->actingAsEditor();
        $published = NewsPost::factory()->create();
        $draft = NewsPost::factory()->draft()->create();

        Livewire::test(ListNewsPosts::class)
            ->filterTable('status', 'draft')
            ->assertCanSeeTableRecords([$draft])
            ->assertCanNotSeeTableRecords([$published]);
    }

    public function test_deleting_news_from_the_edit_page_removes_its_cover(): void
    {
        $this->actingAsEditor();
        $cover = UploadedFile::fake()->image('cover.jpg')->store('news', 'public');
        $post = NewsPost::factory()->create(['cover_image' => $cover]);

        Livewire::test(EditNewsPost::class, ['record' => $post->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertModelMissing($post);
        Storage::disk('public')->assertMissing($cover);
    }

    public function test_editor_can_bulk_upload_gallery_images(): void
    {
        $this->actingAsEditor();
        $album = GalleryAlbum::factory()->create();

        Livewire::test(ItemsRelationManager::class, ['ownerRecord' => $album, 'pageClass' => EditGalleryAlbum::class])
            ->callAction(TestAction::make('uploadImages')->table(), [
                'images' => [
                    UploadedFile::fake()->image('one.jpg'),
                    UploadedFile::fake()->image('two.jpg'),
                ],
            ])
            ->assertHasNoFormErrors();

        $items = $album->items()->get();
        $this->assertCount(2, $items);
        $this->assertEquals([1, 2], $items->pluck('sort_order')->all());
        $this->assertTrue($items->every(fn (GalleryItem $item) => $item->type === GalleryItemType::Image));
    }

    public function test_editor_can_add_a_video_item(): void
    {
        $this->actingAsEditor();
        $album = GalleryAlbum::factory()->create();

        Livewire::test(ItemsRelationManager::class, ['ownerRecord' => $album, 'pageClass' => EditGalleryAlbum::class])
            ->callAction(TestAction::make('create')->table(), [
                'type' => GalleryItemType::Video->value,
                'video_url' => 'https://www.youtube.com/watch?v=abcdefghijk',
                'caption' => 'Plantation tour',
            ])
            ->assertHasNoFormErrors();

        $item = $album->items()->sole();
        $this->assertSame(GalleryItemType::Video, $item->type);
        $this->assertNull($item->image_path);
    }

    public function test_video_links_must_be_youtube_or_vimeo(): void
    {
        $this->actingAsEditor();
        $album = GalleryAlbum::factory()->create();

        Livewire::test(ItemsRelationManager::class, ['ownerRecord' => $album, 'pageClass' => EditGalleryAlbum::class])
            ->callAction(TestAction::make('create')->table(), [
                'type' => GalleryItemType::Video->value,
                'video_url' => 'https://example.com/video.mp4',
            ])
            ->assertHasFormErrors(['video_url' => 'regex']);

        $this->assertSame(0, $album->items()->count());
    }

    public function test_new_team_members_go_to_the_end_of_their_group(): void
    {
        $this->actingAsEditor();
        TeamMember::factory()->board()->create(['sort_order' => 5]);

        Livewire::test(CreateTeamMember::class)
            ->fillForm([
                'name' => 'Jane Banda',
                'position' => 'Board Member',
                'group' => TeamGroup::Board->value,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame(6, TeamMember::where('name', 'Jane Banda')->value('sort_order'));
    }

    public function test_editor_can_upload_a_document(): void
    {
        $this->actingAsEditor();

        Livewire::test(CreateDocument::class)
            ->fillForm([
                'title' => 'Annual Report 2026',
                'category' => DocumentCategory::AnnualReport->value,
                'file_path' => UploadedFile::fake()->createWithContent('report.pdf', "%PDF-1.4\n".str_repeat('x', 2048)),
                'is_published' => true,
                'published_at' => today(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $document = Document::sole();
        $this->assertGreaterThan(0, $document->file_size);
        Storage::disk('public')->assertExists($document->file_path);
    }

    public function test_documents_reject_disallowed_file_types(): void
    {
        $this->actingAsEditor();

        Livewire::test(CreateDocument::class)
            ->fillForm([
                'title' => 'Script',
                'category' => DocumentCategory::Other->value,
                'file_path' => UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload'),
            ])
            ->call('create')
            ->assertHasFormErrors(['file_path']);

        $this->assertSame(0, Document::count());
    }

    public function test_editors_cannot_manage_users(): void
    {
        $this->actingAsEditor();

        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/users/create')->assertForbidden();
    }

    public function test_super_admin_can_create_an_admin_user(): void
    {
        $this->actingAsSuperAdmin();
        $this->get('/admin/users')->assertOk();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Comms Officer',
                'email' => 'comms@example.com',
                'password' => 'a-strong-password-123',
                'is_admin' => true,
                'is_super_admin' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('email', 'comms@example.com')->sole();
        $this->assertTrue($user->is_admin);
        $this->assertFalse($user->is_super_admin);
        $this->assertTrue(Hash::check('a-strong-password-123', $user->password));
    }

    public function test_short_passwords_are_rejected(): void
    {
        $this->actingAsSuperAdmin();

        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'X', 'email' => 'x@example.com', 'password' => 'short', 'is_admin' => true])
            ->call('create')
            ->assertHasFormErrors(['password' => 'min']);
    }

    public function test_blank_password_on_edit_keeps_the_current_one(): void
    {
        $this->actingAsSuperAdmin();
        $user = User::factory()->admin()->create(['password' => 'original-password-1']);

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->fillForm(['name' => 'Renamed', 'password' => ''])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertSame('Renamed', $user->name);
        $this->assertTrue(Hash::check('original-password-1', $user->password));
    }

    public function test_removing_admin_access_also_removes_super_admin(): void
    {
        $this->actingAsSuperAdmin();
        $other = User::factory()->superAdmin()->create();

        Livewire::test(EditUser::class, ['record' => $other->getRouteKey()])
            ->fillForm(['is_admin' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $other->refresh();
        $this->assertFalse($other->is_admin);
        $this->assertFalse($other->is_super_admin);
    }

    public function test_super_admin_cannot_delete_themselves(): void
    {
        $me = $this->actingAsSuperAdmin();

        Livewire::test(EditUser::class, ['record' => $me->getRouteKey()])
            ->assertActionHidden(DeleteAction::class);
    }
}
