<?php

namespace App\Http\Controllers;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DocumentController extends Controller
{
    /**
     * @return Collection<int, DocumentCategory>
     */
    private function allowedCategories(): Collection
    {
        return collect(config('zaffico.corporate_announcement_categories', []))
            ->map(fn (string $value) => DocumentCategory::from($value));
    }

    public function __invoke(): View
    {
        $allowed = $this->allowedCategories();

        $documents = Document::published()
            ->whereIn('category', $allowed->all())
            ->orderByDesc('published_at')
            ->orderByDesc('title')
            ->get();

        /** @var Collection<string, Collection<int, Document>> $grouped */
        $grouped = $documents->groupBy(fn (Document $document) => $document->category->value);

        $categories = $allowed->filter(fn (DocumentCategory $category) => $grouped->has($category->value));

        return view('pages.corporate-announcements', [
            'grouped' => $grouped,
            'categories' => $categories,
            'totalDocuments' => $documents->count(),
        ]);
    }
}
