<?php

namespace Tests\Feature;

use App\Enums\TeamGroup;
use App\Models\CareerOpening;
use App\Models\CareerPage;
use App\Models\CsrInitiative;
use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use App\Models\Plantation;
use App\Models\ShareholdingEntry;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\ValueAdditionSection;
use Database\Seeders\DocumentsSeeder;
use Database\Seeders\GallerySeeder;
use Database\Seeders\NewsSeeder;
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
            ->assertDontSee('Explore plantations')
            ->assertSee('images/headimages/plantingseedlings.webp', false)
            ->assertSee('images/headimages/intheplantation.webp', false)
            ->assertSee('images/headimages/treatedpoles1.webp', false)
            ->assertSee('images/headimages/producingpluncks1.webp', false)
            ->assertSee('Growing Tomorrow\'s Forests.')
            ->assertSee('We raise quality seedlings to support sustainable forestry and future plantations.')
            ->assertDontSee('images/headimages/image.png', false)
            ->assertSee('ZAFFICO workers planting seedlings in the nursery')
            ->assertSee('About '.config('zaffico.name'), false)
            ->assertDontSee('Forestry and Forest Industries')
            ->assertSee('Zaffico Plc')
            ->assertSee('Buy Online')
            ->assertSee(config('zaffico.buy_online_url'), false)
            ->assertSee('committed to sustainable forest management', false)
            ->assertSee('Our Company Profile')
            ->assertSee('Our stats')
            ->assertSee('62,000+', false)
            ->assertSee('Hectares under management')
            ->assertSee('Project delivery')
            ->assertSee('2,000+', false)
            ->assertSee('200+', false)
            ->assertSee('images/background/acreage.jpg', false)
            ->assertSee('Kalulushi industrial hub')
            ->assertSee('Pole treatment plant')
            ->assertSee('Industrial wet mill')
            ->assertSee('Particleboard factory')
            ->assertSee('images/projects/construction.png', false)
            ->assertSee('Under Construction')
            ->assertSee('value-addition/pole-treatment-plant', false)
            ->assertSee('From seedling to finished product')
            ->assertSee('Plantation forestry')
            ->assertSee('images/whatwedo/DSC04029(1).JPG.jpeg', false)
            ->assertSee('Corporate Governance')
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
        Plantation::factory()->create(['title' => 'Mushindamo', 'slug' => 'mushindamo']);

        $this->get('/')
            ->assertOk()
            ->assertSee(config('zaffico.vision'))
            ->assertSee(config('zaffico.mission'))
            ->assertSee('Mushindamo')
            ->assertSee('href="'.route('plantations.show', 'mushindamo').'"', false)
            ->assertSee(config('zaffico.contact.email'))
            ->assertSee(config('zaffico.name').' on Facebook', false);
    }

    public function test_resources_dropdown_links_to_each_section(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aria-controls="resources-menu"', false)
            ->assertSee('href="'.route('careers.index').'"', false)
            ->assertSee('href="'.route('news.index').'"', false)
            ->assertSee('href="'.route('gallery.index').'"', false)
            ->assertSee('Corporate announcements', false)
            ->assertSee('href="'.route('corporate-announcements').'"', false);
    }

    public function test_investors_dropdown_links_to_hub_and_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aria-controls="investors-menu"', false)
            ->assertSee('Investors', false)
            ->assertSee('href="'.route('investors.index').'"', false)
            ->assertSee('Downloads and reports', false)
            ->assertSee('href="'.route('investors.index').'#downloads-and-reports"', false)
            ->assertDontSee('href="'.route('investors.index').'#annual-reports"', false)
            ->assertDontSee('href="'.route('investors.index').'#financial-statements"', false)
            ->assertDontSee('Shareholder notices', false)
            ->assertDontSee('LuSE filings', false);
    }

    public function test_investors_page_lists_shareholder_documents_by_section(): void
    {
        $this->seed(DocumentsSeeder::class);

        $this->get(route('investors.index'))
            ->assertOk()
            ->assertSee('<title>Investor relations | '.config('zaffico.name').'</title>', false)
            ->assertSee('id="downloads-and-reports"', false)
            ->assertSee('id="annual-reports"', false)
            ->assertSee('id="financial-statements"', false)
            ->assertSee('Downloads and reports', false)
            ->assertSee('Annual General Meeting 2025 — Abridged Statement')
            ->assertSee('Annual General Meeting 2025 — Trading Statement')
            ->assertDontSee('Notice of Extraordinary General Meeting')
            ->assertDontSee('Strategic Plan 2024 to 2028');
    }

    public function test_about_dropdown_links_to_each_section(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aria-controls="about-menu"', false)
            ->assertSee('href="'.route('about.shareholding').'"', false)
            ->assertSee('href="'.route('about').'#directors-message"', false)
            ->assertSee('href="'.route('governance.index').'#board"', false)
            ->assertSee('href="'.route('governance.index').'#management"', false)
            ->assertSee('href="'.route('governance.index').'"', false);
    }

    public function test_plantations_dropdown_lists_published_pages(): void
    {
        Plantation::factory()->create(['title' => 'Ndola Plantations', 'slug' => 'ndola-plantations']);
        Plantation::factory()->create(['title' => 'Mushindamo', 'slug' => 'mushindamo']);
        Plantation::factory()->draft()->create(['title' => 'Draft group', 'slug' => 'draft-group']);

        $this->get('/')
            ->assertOk()
            ->assertSee('aria-controls="plantations-menu"', false)
            ->assertSee('href="'.route('plantations.index').'"', false)
            ->assertSee('href="'.route('plantations.show', 'ndola-plantations').'"', false)
            ->assertSee('href="'.route('plantations.show', 'mushindamo').'"', false)
            ->assertDontSee('Draft group');
    }

    public function test_about_page_shows_all_sections(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('<title>About us | '.config('zaffico.name').'</title>', false)
            ->assertSee('id="overview"', false)
            ->assertSee('id="philosophy"', false)
            ->assertSee('id="directors-message"', false)
            ->assertSee('href="'.route('governance.index').'"', false)
            ->assertSee('id="csr"', false)
            ->assertSee('View all CSR programmes')
            ->assertSee('href="'.route('csr.index').'"', false)
            ->assertSee('id="environment"', false)
            ->assertSee('id="health-and-safety"', false)
            ->assertSee(config('zaffico.vision'))
            ->assertSee('Team work')
            ->assertSee('Mundia Mundia')
            ->assertSee('Read our full background')
            ->assertDontSee('This page is being built');
    }

    public function test_csr_page_lists_published_initiatives(): void
    {
        CsrInitiative::factory()->create([
            'title' => 'Forest Rangers Football Club',
            'slug' => 'forest-rangers-football-club',
            'summary' => 'Founded in 1975, Forest Rangers is fully sponsored by ZAFFICO PLC. Nickname: Fole Malembe. Home: Dola Hill Stadium, Ndola.',
            'subtitle' => 'Fole Malembe',
            'body' => '<p>Dola Hill Stadium, Ndola. Nickname: Fole Malembe.</p>',
        ]);
        CsrInitiative::factory()->draft()->create(['title' => 'Hidden programme']);

        $this->get(route('csr.index'))
            ->assertOk()
            ->assertSee('Forest Rangers Football Club')
            ->assertSee('Fole Malembe')
            ->assertSee('href="'.route('csr.show', 'forest-rangers-football-club').'"', false)
            ->assertDontSee('Hidden programme');

        $this->get(route('csr.show', 'forest-rangers-football-club'))
            ->assertOk()
            ->assertSee('Dola Hill Stadium')
            ->assertSee('1975');

        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('csr.index').'"', false);
    }

    public function test_background_page_shows_the_company_history(): void
    {
        $this->get(route('about.background'))
            ->assertOk()
            ->assertSee('<title>Our Background | '.config('zaffico.name').'</title>', false)
            ->assertSeeInOrder([
                'New name and logo',
                'Kalulushi industrial wet mill',
                'Listed on the Lusaka Securities Exchange',
                'Diversification',
                'Establishing New Plantations',
                'Acreage',
                'Incorporated',
            ])
            ->assertSee('images/background/rebranding.png', false)
            ->assertSee('images/background/sawmill.png', false)
            ->assertSee('19 October 2026')
            ->assertSee('Rooted in Zambia, Growing Lasting Value')
            ->assertSee('industrial wet mill in Kalulushi')
            ->assertSee('Companies Act Cap 388')
            ->assertSee('International Labour Organisation')
            ->assertSee('images/background/luse-listing.jpg')
            ->assertSee('images/background/zafficoworkers.png', false);

        foreach (['rebranding.png', 'sawmill.png', 'luse-listing.jpg', 'diversification.jpg', 'new-plantations.jpg', 'acreage.jpg', 'zafficoworkers.png'] as $image) {
            $this->assertFileExists(public_path('images/background/'.$image));
        }
    }

    public function test_menus_link_to_the_background_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('about.background').'"', false);
    }

    public function test_site_settings_override_public_config(): void
    {
        SiteSetting::content()->update(['vision' => 'CMS vision statement for testing.']);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('CMS vision statement for testing.', false);
    }

    public function test_cms_shareholding_entries_appear_on_public_page(): void
    {
        ShareholdingEntry::query()->delete();

        ShareholdingEntry::factory()->create([
            'short_name' => 'TEST',
            'name' => 'Test Holder (CMS)',
            'percent' => 100,
            'sort_order' => 0,
        ]);

        $this->get(route('about.shareholding'))
            ->assertOk()
            ->assertSee('Test Holder (CMS)', false)
            ->assertSee('100%', false);
    }

    public function test_shareholding_page_shows_ownership_breakdown(): void
    {
        $this->get(route('about.shareholding'))
            ->assertOk()
            ->assertSee('<title>Shareholding structure | '.config('zaffico.name').'</title>', false)
            ->assertSee('Industrial Development Corporation (IDC)', false)
            ->assertSee('National Pension Scheme Authority (NAPSA)', false)
            ->assertSee('Workers’ Compensation Fund Control Board', false)
            ->assertSee('Employees, retail and institutional investors', false)
            ->assertSee('data-shareholding-chart', false)
            ->assertSee('images/shareholders/idc.png', false)
            ->assertSee('images/shareholders/napsa.png', false)
            ->assertSee('conic-gradient', false)
            ->assertSee('65%', false)
            ->assertSee('25%', false)
            ->assertSee('7%', false)
            ->assertSee('5%', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Shareholding structure', false)
            ->assertSee('href="'.route('about.shareholding').'"', false);
    }

    public function test_legacy_team_url_redirects_to_governance(): void
    {
        $this->get('/team')->assertRedirect('/corporate-governance');
    }

    public function test_governance_page_shows_active_board_and_management_members(): void
    {
        $chair = TeamMember::factory()->board()->create([
            'name' => 'Ada Board',
            'position' => 'Board Chairperson',
            'sort_order' => 1,
            'bio' => "Ada leads the board.\n\nShe joined in 2018.",
        ]);
        $director = TeamMember::factory()->create([
            'name' => 'Bwalya Manager',
            'position' => 'Managing Director',
            'group' => TeamGroup::Management,
            'sort_order' => 1,
        ]);
        TeamMember::factory()->board()->create([
            'name' => 'Hidden Director',
            'is_active' => false,
        ]);
        TeamMember::factory()->board()->create([
            'name' => 'Later Director',
            'sort_order' => 2,
        ]);

        $this->get(route('governance.index'))
            ->assertOk()
            ->assertSee('<title>Corporate governance | '.config('zaffico.name').'</title>', false)
            ->assertSee('How we are governed', false)
            ->assertSee('id="overview"', false)
            ->assertSee('id="board"', false)
            ->assertSee('id="management"', false)
            ->assertSeeInOrder(['Ada Board', 'Later Director'])
            ->assertSee($director->name)
            ->assertSee('Board Chairperson')
            ->assertSee('Read biography')
            ->assertSee('Ada leads the board.')
            ->assertDontSee('Hidden Director');
    }

    public function test_governance_page_handles_an_empty_roster(): void
    {
        $this->get(route('governance.index'))
            ->assertOk()
            ->assertSee('Board profiles will be published here soon.')
            ->assertSee('id="board"', false)
            ->assertSee('The Board provides strategic direction')
            ->assertSee('Board structure and committees')
            ->assertSee('Disclosure and shareholder communication');
    }

    public function test_configured_social_links_are_shown(): void
    {
        config([
            'zaffico.social.facebook' => 'https://www.facebook.com/zaffico',
            'zaffico.social.linkedin' => '',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="https://www.facebook.com/zaffico"', false)
            ->assertSee(config('zaffico.name').' on Facebook')
            ->assertDontSee(config('zaffico.name').' on LinkedIn');
    }

    public function test_contact_page_shows_office_details_and_map(): void
    {
        $contact = config('zaffico.contact');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('<title>Contact us | '.config('zaffico.name').'</title>', false)
            ->assertSee('Visit us', false)
            ->assertSee('Call us', false)
            ->assertSee('Email us', false)
            ->assertSee($contact['phone'])
            ->assertSee($contact['email'])
            ->assertSee($contact['hours'])
            ->assertSee('Dola Hill, Ndola')
            ->assertSee('maps?q=-12.959342176862302,28.594387393293776&amp;z=16&amp;output=embed', false)
            ->assertSee('Buy online')
            ->assertDontSee('This page is being built');
    }

    public function test_not_found_page_uses_site_layout(): void
    {
        $this->get('/no-such-page-on-this-site')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('Error 404')
            ->assertSee('name="robots" content="noindex, nofollow"', false)
            ->assertSee(config('zaffico.name'))
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('href="'.route('news.index').'"', false);
    }

    #[DataProvider('errorPageViews')]
    public function test_error_page_views_render_site_chrome(string $view, string $heading, string $code): void
    {
        $html = view($view)->render();

        $this->assertStringContainsString($heading, $html);
        $this->assertStringContainsString('Error '.$code, $html);
        $this->assertStringContainsString('name="robots" content="noindex, nofollow"', $html);
        $this->assertStringContainsString(e(route('home')), $html);
        $this->assertStringContainsString(e(route('news.index')), $html);
    }

    public static function errorPageViews(): array
    {
        return [
            ['errors.404', 'Page not found', '404'],
            ['errors.500', 'Something went wrong', '500'],
            ['errors.503', 'Service unavailable', '503'],
        ];
    }

    public function test_legacy_downloads_url_redirects_to_corporate_announcements(): void
    {
        $this->get('/downloads')
            ->assertStatus(301)
            ->assertRedirect('/corporate-announcements');
    }

    public function test_corporate_announcements_page_lists_published_documents(): void
    {
        $this->seed(DocumentsSeeder::class);

        $this->get(route('corporate-announcements'))
            ->assertOk()
            ->assertSee('<title>'.config('zaffico.corporate_announcements_title').' | '.config('zaffico.name').'</title>', false)
            ->assertSee('Investor relations')
            ->assertSee('Strategic Plan 2024 to 2028')
            ->assertSee('Notice of Extraordinary General Meeting')
            ->assertSee('documents/strategic-plan-2024-2028.pdf', false)
            ->assertDontSee('id="annual_report"', false)
            ->assertDontSee('Annual General Meeting 2025 — Trading Statement')
            ->assertDontSee('This page is being built');
    }

    public function test_gallery_index_lists_published_albums(): void
    {
        $this->seed(GallerySeeder::class);

        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('<title>Gallery | '.config('zaffico.name').'</title>', false)
            ->assertSee('Treated poles and timber products')
            ->assertSee('Partnerships and corporate events')
            ->assertDontSee('This page is being built');
    }

    public function test_gallery_album_page_renders_lightbox_data(): void
    {
        $this->seed(GallerySeeder::class);

        $this->get(route('gallery.show', 'treated-poles-and-timber'))
            ->assertOk()
            ->assertSee('Pole treatment plant, Kalulushi–Sabina Road')
            ->assertSee('id="gallery-lightbox"', false)
            ->assertSee('images/projects/poletreatement.png', false);
    }

    public function test_news_seed_shows_real_zaffico_announcements(): void
    {
        $this->seed(NewsSeeder::class);

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('ZAFFICO, AFD, and TEREA sign landmark MoU', false)
            ->assertSee('ZAFFICO Marathon')
            ->assertDontSee('This page is being built');
    }

    public function test_news_index_lists_published_articles_newest_first(): void
    {
        NewsPost::factory()->create([
            'title' => 'Older story',
            'published_at' => now()->subDays(5),
        ]);
        NewsPost::factory()->create([
            'title' => 'Newer story',
            'published_at' => now()->subDay(),
        ]);
        NewsPost::factory()->draft()->create(['title' => 'Draft story']);

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('<title>News | '.config('zaffico.name').'</title>', false)
            ->assertSeeInOrder(['Newer story', 'Older story'])
            ->assertDontSee('Draft story')
            ->assertDontSee('This page is being built');
    }

    public function test_news_index_shows_empty_state_without_articles(): void
    {
        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('News articles will appear here soon.');
    }

    public function test_news_index_paginates_nine_articles_per_page(): void
    {
        NewsPost::factory(10)->create();

        $pageOne = $this->get(route('news.index'))->assertOk()->getContent();
        $this->assertSame(9, substr_count($pageOne, 'class="card group relative flex h-full flex-col"'));

        $pageTwo = $this->get(route('news.index', ['page' => 2]))->assertOk()->getContent();
        $this->assertSame(1, substr_count($pageTwo, 'class="card group relative flex h-full flex-col"'));
    }

    public function test_news_article_page_renders_body_and_more_news(): void
    {
        $post = NewsPost::factory()->create([
            'title' => 'Kalulushi mill update',
            'slug' => 'kalulushi-mill-update',
            'body' => '<p>The wet mill is now operational.</p>',
            'excerpt' => 'A milestone for value addition.',
        ]);
        NewsPost::factory()->create(['title' => 'Forest planting week']);
        NewsPost::factory()->draft()->create(['title' => 'Hidden draft']);

        $this->get(route('news.show', $post->slug))
            ->assertOk()
            ->assertSee('<title>Kalulushi mill update | '.config('zaffico.name').'</title>', false)
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('The wet mill is now operational.')
            ->assertSee('Back to news')
            ->assertSee('Forest planting week')
            ->assertDontSee('Hidden draft');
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

    public function test_plantations_index_lists_published_pages(): void
    {
        Plantation::factory()->create([
            'title' => 'Ndola Plantations',
            'slug' => 'ndola-plantations',
            'location' => 'Ndola and Luanshya, Copperbelt',
            'sort_order' => 1,
        ]);
        Plantation::factory()->create([
            'title' => 'Later Plantation',
            'slug' => 'later-plantation',
            'sort_order' => 2,
        ]);
        Plantation::factory()->draft()->create(['title' => 'Hidden Plantation']);

        $this->get(route('plantations.index'))
            ->assertOk()
            ->assertSee('<title>Our plantations | '.config('zaffico.name').'</title>', false)
            ->assertSeeInOrder(['Ndola Plantations', 'Later Plantation'])
            ->assertSee('Ndola and Luanshya, Copperbelt')
            ->assertDontSee('Hidden Plantation');
    }

    public function test_plantation_page_shows_body_content(): void
    {
        $plantation = Plantation::factory()->create([
            'title' => 'Ndola Plantations',
            'slug' => 'ndola-plantations',
            'location' => 'Ndola and Luanshya, Copperbelt',
            'excerpt' => 'ZAFFICO PLC’s largest plantation group.',
            'body' => '<p>Total net area of <strong>17,577.82 hectares</strong>.</p><h2>Current operations</h2><p>Weeding and fire control.</p>',
        ]);
        Plantation::factory()->create(['title' => 'Ichimpe', 'slug' => 'ichimpe']);

        $this->get(route('plantations.show', $plantation->slug))
            ->assertOk()
            ->assertSee('<title>Ndola Plantations | '.config('zaffico.name').'</title>', false)
            ->assertSee('17,577.82 hectares')
            ->assertSee('Current operations')
            ->assertSee('Plantation groups')
            ->assertSee('aria-current="page"', false)
            ->assertSee('Ichimpe')
            ->assertSee('href="'.route('plantations.show', 'ichimpe').'"', false);
    }

    public function test_value_addition_index_lists_facilities(): void
    {
        $this->get(route('value-addition.index'))
            ->assertOk()
            ->assertSee('<title>Value addition | '.config('zaffico.name').'</title>', false)
            ->assertSee('Value addition</h1>', false)
            ->assertSee('Pole treatment plant')
            ->assertSee('Sawmill')
            ->assertSee('Particleboard factory')
            ->assertSee('value-addition/pole-treatment-plant', false)
            ->assertSee('value-addition/sawmill', false)
            ->assertSee('value-addition/particleboard-factory', false);
    }

    public function test_value_addition_facility_page_lists_cms_sections(): void
    {
        ValueAdditionSection::factory()->create([
            'title' => 'Pole treatment',
            'slug' => 'pole-treatment',
            'body' => '<p>Tanalith and Creosote preservatives.</p>',
            'sort_order' => 1,
        ]);
        ValueAdditionSection::factory()->draft()->create(['title' => 'Hidden section']);

        $this->get(route('value-addition.show', 'pole-treatment-plant'))
            ->assertOk()
            ->assertSee('<title>Pole treatment plant | '.config('zaffico.name').'</title>', false)
            ->assertSee('id="pole-treatment"', false)
            ->assertSee('Tanalith and Creosote', false)
            ->assertSee('Facilities')
            ->assertSee('aria-current="page"', false)
            ->assertSee('value-addition/sawmill', false)
            ->assertDontSee('Hidden section');
    }

    public function test_careers_page_lists_published_openings(): void
    {
        CareerPage::content();

        CareerOpening::factory()->create([
            'title' => 'Accounts Officer',
            'slug' => 'accounts-officer',
            'summary' => 'Support financial reporting at head office.',
        ]);
        CareerOpening::factory()->draft()->create(['title' => 'Draft role']);
        CareerOpening::factory()->closed()->create([
            'title' => 'Expired role',
            'slug' => 'expired-role',
        ]);

        $this->get(route('careers.index'))
            ->assertOk()
            ->assertSee('<title>Careers | '.config('zaffico.name').'</title>', false)
            ->assertSee('Accounts Officer')
            ->assertSee('Current openings')
            ->assertSee('How to apply')
            ->assertDontSee('Draft role')
            ->assertDontSee('Expired role');

        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('careers.index').'"', false);

        $this->get(route('careers.show', 'accounts-officer'))
            ->assertOk()
            ->assertSee('Apply by email')
            ->assertSee('mailto:', false);
    }

    public function test_draft_and_scheduled_plantations_are_not_found(): void
    {
        $draft = Plantation::factory()->draft()->create(['slug' => 'draft-plantation']);
        $scheduled = Plantation::factory()->scheduled()->create(['slug' => 'scheduled-plantation']);

        $this->get(route('plantations.show', $draft->slug))->assertNotFound();
        $this->get(route('plantations.show', $scheduled->slug))->assertNotFound();
    }
}
