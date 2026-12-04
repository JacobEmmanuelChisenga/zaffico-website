<?php

namespace App\Http\Middleware;

use App\Support\SiteConfig;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MergeSiteConfiguration
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        SiteConfig::boot();

        return $next($request);
    }
}
