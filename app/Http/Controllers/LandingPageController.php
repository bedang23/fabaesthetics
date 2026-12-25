<?php

namespace App\Http\Controllers;

use App\Support\LandingPages;
use App\Support\Seo;

/** Public pillar landing pages (/hair-restoration-regrowth-mumbai etc.). */
class LandingPageController extends Controller
{
    public function show(string $slug)
    {
        $page = LandingPages::bySlug($slug);
        abort_unless($page, 404);

        $live = LandingPages::isLive($page['key']);
        $preview = !$live && session()->has('user');
        // Off: visitors (and Google) get a normal "page not found"
        abort_unless($live || $preview, 404);

        $seo = Seo::page($page['key'], url($page['slug']), config('clinic.default_og'));
        if ($preview) $seo->noindex();

        $faqs = [];
        foreach ($page['sections'] as $s) {
            if ($s['type'] === 'faq') {
                foreach ($s['items'] as $f) $faqs[] = ['q' => LandingPages::plain($f['q']), 'a' => LandingPages::plain($f['a'])];
            }
        }
        $seo->crumbs([['Home', url('/')], [LandingPages::plain($page['name'])]])
            ->webPage('MedicalWebPage', ['specialty' => 'Dermatology'])
            ->faqs($faqs);

        return view('site.pillar', ['seo' => $seo, 'page' => $page, 'preview' => $preview]);
    }
}
