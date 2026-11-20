<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;
use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/about/background', 'pages.about.background')->name('about.background');
Route::get('/team', TeamController::class)->name('team');

// Placeholders: each page is built properly as content is confirmed.
Route::view('/about', 'pages.placeholder', ['title' => 'About us'])->name('about');
Route::view('/news', 'pages.placeholder', ['title' => 'News'])->name('news.index');
Route::view('/gallery', 'pages.placeholder', ['title' => 'Gallery'])->name('gallery.index');
Route::view('/downloads', 'pages.placeholder', ['title' => 'Downloads'])->name('downloads');
Route::view('/contact', 'pages.placeholder', ['title' => 'Contact us'])->name('contact');

Route::get('/news/{slug}', fn (string $slug) => view('pages.placeholder', [
    'title' => NewsPost::published()->where('slug', $slug)->firstOrFail()->title,
    'breadcrumbs' => ['News' => route('news.index')],
]))->name('news.show');

Route::get('/gallery/{slug}', fn (string $slug) => view('pages.placeholder', [
    'title' => GalleryAlbum::published()->where('slug', $slug)->firstOrFail()->title,
    'breadcrumbs' => ['Gallery' => route('gallery.index')],
]))->name('gallery.show');
