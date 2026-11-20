<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'latestNews' => NewsPost::published()->latest('published_at')->take(3)->get(),
            'albums' => GalleryAlbum::published()
                ->whereNotNull('cover_image')
                ->withCount('items')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}
