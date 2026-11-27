<?php

namespace App\Http\Controllers;

use App\Models\Plantation;
use Illuminate\View\View;

class PlantationController extends Controller
{
    public function index(): View
    {
        $plantations = Plantation::published()->ordered()->get();

        return view('pages.plantations.index', [
            'plantations' => $plantations,
        ]);
    }

    public function show(string $slug): View
    {
        $plantations = Plantation::published()->ordered()->get();
        $plantation = $plantations->firstWhere('slug', $slug) ?? abort(404);

        return view('pages.plantations.show', [
            'plantation' => $plantation,
            'plantations' => $plantations,
        ]);
    }
}
