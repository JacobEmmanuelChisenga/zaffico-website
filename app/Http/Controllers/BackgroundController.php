<?php

namespace App\Http\Controllers;

use App\Support\SiteConfig;
use Illuminate\View\View;

class BackgroundController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.about.background', SiteConfig::backgroundContent());
    }
}
