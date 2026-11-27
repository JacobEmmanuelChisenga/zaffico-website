<?php

namespace App\Http\Controllers;

use App\Models\CsrInitiative;
use Illuminate\View\View;

class CsrController extends Controller
{
    public function index(): View
    {
        return view('pages.csr.index', [
            'initiatives' => CsrInitiative::published()->ordered()->with('newsPost')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $initiatives = CsrInitiative::published()->ordered()->with('newsPost')->get();
        $initiative = $initiatives->firstWhere('slug', $slug) ?? abort(404);

        abort_unless($initiative->hasDetailPage(), 404);

        return view('pages.csr.show', [
            'initiative' => $initiative,
            'initiatives' => $initiatives,
        ]);
    }
}
