<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $albums = GalleryAlbum::published()
            ->withCount('items')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.gallery.index', [
            'albums' => $albums,
        ]);
    }

    public function show(string $slug): View
    {
        $album = GalleryAlbum::published()
            ->where('slug', $slug)
            ->with('items')
            ->firstOrFail();

        return view('pages.gallery.show', [
            'album' => $album,
        ]);
    }
}
