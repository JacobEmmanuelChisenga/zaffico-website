<?php

namespace App\Http\Controllers;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class InvestorController extends Controller
{
    /**
     * @param  list<string>  $categoryValues
     * @param  Collection<string, Collection<int, Document>>  $grouped
     * @return Collection<int, Document>
     */
    private function documentsForCategories(array $categoryValues, Collection $grouped): Collection
    {
        return collect($categoryValues)
            ->flatMap(fn (string $category) => $grouped->get($category, collect()))
            ->unique('id')
            ->sortByDesc('published_at')
            ->values();
    }

    /**
     * @param  Collection<string, Collection<int, Document>>  $grouped
     * @return array<string, mixed>
     */
    private function enrichSubsection(array $subsection, Collection $grouped): array
    {
        return array_merge($subsection, [
            'documents' => $this->documentsForCategories($subsection['categories'], $grouped),
        ]);
    }

    /**
     * @param  Collection<string, Collection<int, Document>>  $grouped
     * @return array<string, mixed>
     */
    private function enrichSection(array $section, Collection $grouped): array
    {
        if (! empty($section['subsections'])) {
            $subsections = collect($section['subsections'])
                ->map(fn (array $subsection) => $this->enrichSubsection($subsection, $grouped))
                ->values();

            $categoryValues = collect($section['subsections'])
                ->flatMap(fn (array $subsection) => $subsection['categories'])
                ->unique()
                ->values()
                ->all();

            return array_merge($section, [
                'subsections' => $subsections->all(),
                'documents' => $this->documentsForCategories($categoryValues, $grouped),
            ]);
        }

        return array_merge($section, [
            'documents' => $this->documentsForCategories($section['categories'], $grouped),
        ]);
    }

    /**
     * @return list<string>
     */
    private function allCategoryValues(Collection $sectionConfig): array
    {
        return $sectionConfig
            ->flatMap(function (array $section) {
                if (! empty($section['subsections'])) {
                    return collect($section['subsections'])->flatMap(fn (array $sub) => $sub['categories']);
                }

                return $section['categories'];
            })
            ->unique()
            ->values()
            ->all();
    }

    public function __invoke(): View
    {
        /** @var Collection<int, array<string, mixed>> $sectionConfig */
        $sectionConfig = collect(config('zaffico.investor_sections'));

        $categoryValues = $this->allCategoryValues($sectionConfig);

        $categories = collect($categoryValues)
            ->map(fn (string $value) => DocumentCategory::from($value));

        $documents = Document::published()
            ->whereIn('category', $categories->all())
            ->orderByDesc('published_at')
            ->orderByDesc('title')
            ->get();

        $grouped = $documents->groupBy(fn (Document $document) => $document->category->value);

        $sections = $sectionConfig
            ->map(fn (array $section) => $this->enrichSection($section, $grouped))
            ->values();

        $populatedSections = $sections->filter(fn (array $section) => $section['documents']->isNotEmpty());

        return view('pages.investors.index', [
            'sections' => $sections,
            'populatedSections' => $populatedSections,
            'totalDocuments' => $documents->count(),
            'investor' => config('zaffico.investor'),
        ]);
    }
}
