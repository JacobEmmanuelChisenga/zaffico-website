<?php

use App\Http\Controllers\BackgroundController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\CsrController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GovernanceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvestorController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PlantationController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ShareholdingController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ValueAdditionController;
use App\Models\CsrInitiative;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', RobotsController::class);
Route::get('/sitemap.xml', SitemapController::class);

Route::get('/', HomeController::class)->name('home');

Route::get('/about/background', BackgroundController::class)->name('about.background');
Route::get('/about/shareholding', ShareholdingController::class)->name('about.shareholding');
Route::get('/corporate-governance', GovernanceController::class)->name('governance.index');

Route::redirect('/team', '/corporate-governance')->name('team');

Route::get('/plantations', [PlantationController::class, 'index'])->name('plantations.index');
Route::get('/plantations/{slug}', [PlantationController::class, 'show'])->name('plantations.show');

Route::get('/value-addition', [ValueAdditionController::class, 'index'])->name('value-addition.index');
Route::get('/value-addition/{slug}', [ValueAdditionController::class, 'show'])->name('value-addition.show');

Route::get('/csr', [CsrController::class, 'index'])->name('csr.index');
Route::get('/csr/{slug}', [CsrController::class, 'show'])->name('csr.show');

Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
Route::get('/careers/{slug}', [CareerController::class, 'show'])->name('careers.show');

Route::get('/about', function () {
    return view('pages.about', [
        'csrPreview' => CsrInitiative::query()->published()->ordered()->with('newsPost')->limit(2)->get(),
    ]);
})->name('about');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/investors', InvestorController::class)->name('investors.index');

Route::get('/corporate-announcements', DocumentController::class)->name('corporate-announcements');
Route::permanentRedirect('/downloads', '/corporate-announcements');
Route::view('/contact', 'pages.contact')->name('contact');

Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/gallery/{slug}', [GalleryController::class, 'show'])->name('gallery.show');

$googleVerificationFile = config('zaffico.google_site_verification_html_file');
if (filled($googleVerificationFile) && preg_match('/^google[a-z0-9_-]+\.html$/i', (string) $googleVerificationFile)) {
    Route::get($googleVerificationFile, function () use ($googleVerificationFile) {
        return response(
            'google-site-verification: '.$googleVerificationFile."\n",
            200,
            ['Content-Type' => 'text/html; charset=UTF-8'],
        );
    });
}
