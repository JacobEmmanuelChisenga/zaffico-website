<?php

namespace App\Http\Controllers;

use App\Models\CareerOpening;
use App\Models\CsrInitiative;
use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use App\Models\Plantation;
use Carbon\CarbonInterface;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    /**
     * @return list<array{loc: string, lastmod: ?CarbonInterface, changefreq: string, priority: string}>
     */
    private function entries(): array
    {
        $urls = [];

        $push = function (
            string $routeName,
            array $parameters = [],
            ?CarbonInterface $lastmod = null,
            string $changefreq = 'monthly',
            string $priority = '0.5',
        ) use (&$urls): void {
            if (! Route::has($routeName)) {
                return;
            }

            $urls[] = [
                'loc' => route($routeName, $parameters, absolute: true),
                'lastmod' => $lastmod,
                'changefreq' => $changefreq,
                'priority' => $priority,
            ];
        };

        $push('home', [], null, 'weekly', '1.0');
        $push('about', [], null, 'monthly', '0.9');
        $push('about.background', [], null, 'yearly', '0.7');
        $push('about.shareholding', [], null, 'yearly', '0.7');
        $push('governance.index', [], null, 'monthly', '0.8');
        $push('plantations.index', [], null, 'weekly', '0.8');
        $push('investors.index', [], null, 'weekly', '0.8');
        $push('value-addition.index', [], null, 'monthly', '0.7');

        foreach (config('zaffico.value_addition_menu', []) as $facility) {
            if (! empty($facility['slug'])) {
                $push('value-addition.show', ['slug' => $facility['slug']], null, 'monthly', '0.6');
            }
        }
        $push('csr.index', [], null, 'monthly', '0.7');
        $push('careers.index', [], null, 'weekly', '0.7');
        $push('news.index', [], null, 'daily', '0.8');
        $push('gallery.index', [], null, 'weekly', '0.7');
        $push('corporate-announcements', [], null, 'weekly', '0.8');
        $push('contact', [], null, 'yearly', '0.6');

        foreach (NewsPost::query()->published()->orderByDesc('updated_at')->get() as $post) {
            $push('news.show', ['slug' => $post->slug], $post->updated_at, 'monthly', '0.6');
        }

        foreach (GalleryAlbum::query()->published()->orderByDesc('updated_at')->get() as $album) {
            $push('gallery.show', ['slug' => $album->slug], $album->updated_at, 'monthly', '0.5');
        }

        foreach (Plantation::query()->published()->ordered()->get() as $plantation) {
            $push('plantations.show', ['slug' => $plantation->slug], $plantation->updated_at, 'monthly', '0.6');
        }

        foreach (CsrInitiative::query()->published()->ordered()->get() as $initiative) {
            $push('csr.show', ['slug' => $initiative->slug], $initiative->updated_at, 'monthly', '0.5');
        }

        foreach (CareerOpening::query()->published()->ordered()->get() as $opening) {
            $push('careers.show', ['slug' => $opening->slug], $opening->updated_at, 'weekly', '0.5');
        }

        return $urls;
    }

    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', ['urls' => $this->entries()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
