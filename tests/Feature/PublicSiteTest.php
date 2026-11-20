<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_home_page_renders_without_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('zaffico.tagline'))
            ->assertSee('News articles will appear here soon.')
            ->assertDontSee('Our work in pictures');
    }

    public function test_home_page_shows_only_the_three_latest_published_posts(): void
    {
        $oldest = NewsPost::factory()->create(['title' => 'Oldest post', 'published_at' => now()->subDays(10)]);
        NewsPost::factory()->create(['title' => 'Recent post one', 'published_at' => now()->subDays(3)]);
        NewsPost::factory()->create(['title' => 'Recent post two', 'published_at' => now()->subDays(2)]);
        NewsPost::factory()->create(['title' => 'Recent post three', 'published_at' => now()->subDay()]);
        NewsPost::factory()->draft()->create(['title' => 'Draft post']);
        NewsPost::factory()->scheduled()->create(['title' => 'Scheduled post']);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Recent post three', 'Recent post two', 'Recent post one'])
            ->assertDontSee($oldest->title)
            ->assertDontSee('Draft post')
            ->assertDontSee('Scheduled post');
    }

    public function test_home_page_shows_published_albums_with_a_cover(): void
    {
        GalleryAlbum::factory()->create(['title' => 'Visible album', 'cover_image' => 'gallery/covers/a.jpg']);
        GalleryAlbum::factory()->create(['title' => 'Album without cover', 'cover_image' => null]);
        GalleryAlbum::factory()->unpublished()->create(['title' => 'Hidden album', 'cover_image' => 'gallery/covers/b.jpg']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Our work in pictures')
            ->assertSee('Visible album')
            ->assertDontSee('Album without cover')
            ->assertDontSee('Hidden album');
    }

    public function test_footer_shows_company_information(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('zaffico.vision'))
            ->assertSee(config('zaffico.mission'))
            ->assertSee('Mushindamo')
            ->assertSee(config('zaffico.contact.email'))
            ->assertDontSee('ZAFFICO on Facebook');
    }

    public function test_about_dropdown_links_to_each_section(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aria-controls="about-menu"', false)
            ->assertSee('href="'.route('about').'#directors-message"', false)
            ->assertSee('href="'.route('team').'#board"', false)
            ->assertSee('href="'.route('team').'#management"', false);
    }

    public function test_background_page_shows_the_company_history(): void
    {
        $this->get(route('about.background'))
            ->assertOk()
            ->assertSee('<title>Our Background | ZAFFICO</title>', false)
            ->assertSeeInOrder(['Listed on the Lusaka Securities Exchange', 'Diversification', 'Establishing New Plantations', 'Acreage', 'Incorporated'])
            ->assertSee('Companies Act Cap 388')
            ->assertSee('images/background/luse-listing.jpg');

        foreach (['luse-listing.jpg', 'diversification.jpg', 'new-plantations.jpg', 'acreage.jpg', 'zaffico-original-logo.png'] as $image) {
            $this->assertFileExists(public_path('images/background/'.$image));
        }
    }

    public function test_menus_link_to_the_background_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('about.background').'"', false);
    }

    public function test_configured_social_links_are_shown(): void
    {
        config(['zaffico.social.facebook' => 'https://www.facebook.com/zaffico']);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="https://www.facebook.com/zaffico"', false)
            ->assertSee('ZAFFICO on Facebook')
            ->assertDontSee('ZAFFICO on LinkedIn');
    }

    #[DataProvider('placeholderPages')]
    public function test_placeholder_pages_render(string $uri, string $title): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee("<title>{$title} | ZAFFICO</title>", false);
    }

    public static function placeholderPages(): array
    {
        return [
            ['/about', 'About us'],
            ['/news', 'News'],
            ['/gallery', 'Gallery'],
            ['/team', 'Our team'],
            ['/downloads', 'Downloads'],
            ['/contact', 'Contact us'],
        ];
    }

    public function test_unpublished_news_and_albums_are_not_found(): void
    {
        $published = NewsPost::factory()->create();
        $draft = NewsPost::factory()->draft()->create();
        $hiddenAlbum = GalleryAlbum::factory()->unpublished()->create();

        $this->get(route('news.show', $published->slug))->assertOk();
        $this->get(route('news.show', $draft->slug))->assertNotFound();
        $this->get(route('gallery.show', $hiddenAlbum->slug))->assertNotFound();
    }
}
