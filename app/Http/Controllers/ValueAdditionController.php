<?php

namespace App\Http\Controllers;

use App\Models\ValueAdditionSection;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ValueAdditionController extends Controller
{
    /** @return Collection<int, array<string, mixed>> */
    private function facilities(): Collection
    {
        return collect(config('zaffico.value_addition_menu'));
    }

    /** @return array<string, mixed> */
    private function resolveFacility(string $slug): array
    {
        $facility = $this->facilities()->firstWhere('slug', $slug);

        if ($facility === null) {
            abort(404);
        }

        return $facility;
    }

    /**
     * @param  list<string>  $slugs
     * @return Collection<int, ValueAdditionSection>
     */
    private function sectionsForSlugs(array $slugs): Collection
    {
        if ($slugs === []) {
            return collect();
        }

        $order = array_flip($slugs);

        return ValueAdditionSection::published()
            ->whereIn('slug', $slugs)
            ->get()
            ->sortBy(fn (ValueAdditionSection $section) => $order[$section->slug] ?? 999)
            ->values();
    }

    public function index(): View
    {
        return view('pages.value-addition.index', [
            'facilities' => $this->facilities(),
        ]);
    }

    public function show(string $slug): View
    {
        $facilities = $this->facilities();
        $facility = $this->resolveFacility($slug);
        $sections = $this->sectionsForSlugs($facility['section_slugs'] ?? []);

        return view('pages.value-addition.show', [
            'facilities' => $facilities,
            'facility' => $facility,
            'sections' => $sections,
        ]);
    }
}