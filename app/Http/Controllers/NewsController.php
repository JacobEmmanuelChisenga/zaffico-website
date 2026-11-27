<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $posts = NewsPost::published()
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.news.index', [
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): View
    {
        $post = NewsPost::published()->where('slug', $slug)->firstOrFail();

        $moreNews = NewsPost::published()
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.news.show', [
            'post' => $post,
            'moreNews' => $moreNews,
        ]);
    }
}
