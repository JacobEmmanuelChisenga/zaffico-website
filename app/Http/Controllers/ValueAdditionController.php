<?php

namespace App\Http\Controllers;

use App\Models\ValueAdditionSection;
use Illuminate\View\View;

class ValueAdditionController extends Controller
{
    public function __invoke(): View
    {
        $sections = ValueAdditionSection::published()->ordered()->get();

        return view('pages.value-addition.index', [
            'sections' => $sections,
        ]);
    }
}
