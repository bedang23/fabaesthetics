<?php

namespace App\Http\Middleware;

use App\Support\Catalog;
use App\Support\Seo;
use App\Support\SeoPages;
use App\Support\SiteSettings;
use Closure;
use Illuminate\Http\Request;

/**
 * Sends `X-Robots-Tag: noindex, follow` alongside the robots meta tag:
 *  - on every page while the site-wide "hide from Google" switch is on,
 *  - on pages marked noindex (Seo::noindex() was called during the request),
 *  - always on the admin panel.
 * robots.txt keeps crawling allowed, so Google can actually see these signals.
 */
class AddRobotsHeader
{
    public function handle(Request $request, Closure $next)
    {
        // Fresh per-request state (matters for long-running workers and tests)
        Seo::$requestNoindex = false;
        SeoPages::flush();
        SiteSettings::flush();
        Catalog::flush();
        $response = $next($request);

        $path = ltrim($request->path(), '/');
        $isAdmin = $path === 'admin' || str_starts_with($path, 'admin/');
        $isPlumbing = in_array($path, ['robots.txt', 'sitemap.xml'], true);

        if (!$isPlumbing && ($isAdmin || Seo::$requestNoindex || SiteSettings::siteNoindex())) {
            $response->headers->set('X-Robots-Tag', 'noindex, follow');
        }
        return $response;
    }
}
