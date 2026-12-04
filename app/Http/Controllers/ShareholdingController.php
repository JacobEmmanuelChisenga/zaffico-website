<?php

namespace App\Http\Controllers;

use App\Support\SiteConfig;
use Illuminate\View\View;

class ShareholdingController extends Controller
{
    public function __invoke(): View
    {
        $structure = SiteConfig::shareholdingStructure();

        return view('pages.about.shareholding', [
            'structure' => $structure,
            'holdings' => $structure['holdings'],
        ]);
    }
}
