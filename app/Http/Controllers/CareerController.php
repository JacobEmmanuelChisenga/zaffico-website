<?php

namespace App\Http\Controllers;

use App\Models\CareerOpening;
use App\Models\CareerPage;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(): View
    {
        return view('pages.careers.index', [
            'page' => CareerPage::content(),
            'openings' => CareerOpening::query()
                ->published()
                ->acceptingApplications()
                ->ordered()
                ->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $opening = CareerOpening::query()
            ->published()
            ->acceptingApplications()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.careers.show', [
            'page' => CareerPage::content(),
            'opening' => $opening,
            'openings' => CareerOpening::query()
                ->published()
                ->acceptingApplications()
                ->ordered()
                ->get(),
        ]);
    }
}
