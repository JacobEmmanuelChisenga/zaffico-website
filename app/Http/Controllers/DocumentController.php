<?php

namespace App\Http\Controllers;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function __invoke(): View
    {
        /** @var Collection<string, Collection<int, Document>> $grouped */
        $grouped = Document::published()
            ->orderByDesc('published_at')
            ->orderByDesc('title')
            ->get()
            ->groupBy(fn (Document $document) => $document->category->value);

        $categories = collect(DocumentCategory::cases())
            ->filter(fn (DocumentCategory $category) => $grouped->has($category->value));

        return view('pages.corporate-announcements', [
            'grouped' => $grouped,
            'categories' => $categories,
            'totalDocuments' => $grouped->flatten()->count(),
        ]);
    }
}
