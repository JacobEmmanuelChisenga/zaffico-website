<?php

namespace Tests\Feature;

use Database\Seeders\NewsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function forcePublicUrl(string $rootUrl): void
    {
        config(['app.url' => $rootUrl]);
        URL::forceRootUrl($rootUrl);
        URL::forceScheme(parse_url($rootUrl, PHP_URL_SCHEME) ?: 'https');
    }

    public function test_robots_txt_allows_public_and_points_to_sitemap(): void
    {
        $this->forcePublicUrl('https://www.example.test');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('User-agent: *')
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: https://www.example.test/sitemap.xml');
    }

    public function test_sitemap_xml_lists_core_urls(): void
    {
        $this->forcePublicUrl('https://www.example.test');

        $this->seed(NewsSeeder::class);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>https://www.example.test</loc>', false)
            ->assertSee('<loc>https://www.example.test/investors</loc>', false)
            ->assertSee('<loc>https://www.example.test/corporate-announcements</loc>', false)
            ->assertSee('<loc>https://www.example.test/news/zaffico-marathon</loc>', false);
    }

    public function test_google_site_verification_meta_appears_when_configured(): void
    {
        config(['zaffico.google_site_verification' => 'abc123token']);

        $this->get('/')
            ->assertOk()
            ->assertSee('name="google-site-verification" content="abc123token"', false);
    }
}
