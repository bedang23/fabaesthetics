<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Registry of the fixed (non-database) pages whose SEO is edited in Admin → SEO.
 *
 * `index` is the default when nobody has flipped the page's switch yet:
 *  - pages that already exist on the old live site (and may rank) default to indexed, so launch doesn't drop them;
 *  - pages that are new with the redesign (treatment groups, blog categories) default to hidden until SEO is done.
 */
class SeoPages
{
    private static $rows = null;

    /** Forget the per-request cache after saving. */
    public static function flush(): void
    {
        self::$rows = null;
    }

    /** @return array<string, array{label:string, path:string, section:string, index:bool}> */
    public static function all(): array
    {
        $pages = [
            'home'     => ['label' => 'Home page',      'path' => '/',           'section' => 'Main pages', 'index' => true],
            'about'    => ['label' => 'About',          'path' => '/about',      'section' => 'Main pages', 'index' => true],
            'contact'  => ['label' => 'Contact Us',     'path' => '/contact-us', 'section' => 'Main pages', 'index' => true],
            // New URL, but the old /service 301s here, so it inherits that page's signals
            'services' => ['label' => 'All treatments', 'path' => '/services',   'section' => 'Main pages', 'index' => true],
            'blogs'    => ['label' => 'Blog',           'path' => '/blogs',      'section' => 'Main pages', 'index' => true],
        ];
        foreach (Catalog::GROUPS as $key => $g) {
            $pages['group-' . $key] = ['label' => $g['name'], 'path' => '/services/' . $key, 'section' => 'Treatment groups', 'index' => false];
        }
        // Pillar landing pages: indexed by default once switched on (they are off — 404 — until then)
        foreach (LandingPages::all() as $key => $p) {
            $pages[$key] = ['label' => LandingPages::plain($p['name']) . (LandingPages::isLive($key) ? '' : ' (page is OFF)'),
                'path' => '/' . $p['slug'], 'section' => 'Landing pages', 'index' => true];
        }
        try {
            $cats = Schema::hasTable('blogs') ? DB::table('blogs')->select('category')->distinct()->orderBy('category')->pluck('category') : [];
        } catch (\Throwable $e) {
            $cats = [];
        }
        foreach ($cats as $cat) {
            $pages['blog-' . $cat] = ['label' => Catalog::categoryLabel($cat), 'path' => '/blogs/' . $cat, 'section' => 'Blog categories', 'index' => false];
        }
        return $pages;
    }

    /**
     * Built-in title/description used when the admin fields are empty.
     * @return array{0:string, 1:string}
     */
    public static function defaults(string $key): array
    {
        switch ($key) {
            case 'home':
                return ['Fab Aesthetics Clinic | Advanced Skin & Hair Solutions in Andheri West, Mumbai',
                    'Best skin and hair treatment clinic in Mumbai. Rejuvenate your look with our expert dermatologists and advanced aesthetic treatments. Book your consultation today!'];
            case 'about':
                return ['About Dr. Samreen Khan | Fab Aesthetics Skin & Hair Clinic, Andheri West',
                    'Meet Dr. Samreen Khan — Gold Medalist (MUHS) and internationally trained aesthetic cosmetologist leading Fab Aesthetics, a skin, hair and anti-ageing clinic in Andheri West, Mumbai.'];
            case 'contact':
                return ['Contact the Experts | Reach Out to Fabaesthetics for Skin & Hair Solutions',
                    'Connect with Fabaesthetics for expert skin & hair solutions. Contact us for personalized treatments in Mumbai! Call +91 84339 66645 or visit us at Vicino Mega Mall, Oshiwara, Andheri West.'];
            case 'services':
                return ['Skin, Hair & Aesthetic Treatments in Andheri West, Mumbai | Fab Aesthetics',
                    'Explore ' . Catalog::services()->count() . '+ doctor-led treatments at Fab Aesthetics — acne & pigmentation, anti-wrinkle injections & fillers, thread lifts, HIFU, Hydrafacial, laser hair reduction and hair regrowth in Andheri West, Mumbai.'];
            case 'blogs':
                return ['Fab Aesthetic Blog | Expert Skincare Tips, Trends & Solutions',
                    'Stay updated with Fab Aesthetic’s blog. Explore skincare tips, trends, treatment guides, and expert advice to keep your skin glowing and healthy year-round.'];
        }
        if ($p = LandingPages::find($key)) {
            return [$p['meta_title'], $p['meta_description']];
        }
        if (str_starts_with($key, 'group-') && ($g = Catalog::GROUPS[substr($key, 6)] ?? null)) {
            return [$g['name'] . ' in Andheri West, Mumbai | Fab Aesthetics', $g['blurb'] . ' Led by Dr. Samreen Khan at Fab Aesthetics, Oshiwara.'];
        }
        if (str_starts_with($key, 'blog-')) {
            $label = Catalog::categoryLabel(substr($key, 5));
            return [$label . ' Articles & Expert Advice | Fab Aesthetics Blog',
                'Dermatologist-written guides on ' . strtolower($label) . ' — treatment options, results, costs and aftercare from Dr. Samreen Khan, Fab Aesthetics Mumbai.'];
        }
        return ['Fab Aesthetics', ''];
    }

    public static function has(string $key): bool
    {
        return isset(self::all()[$key]);
    }

    /** Saved admin values for one page (empty values removed), or null. */
    public static function row(string $key): ?object
    {
        if (self::$rows === null) {
            try {
                self::$rows = Schema::hasTable('seo_pages') ? DB::table('seo_pages')->get()->keyBy('page_key') : collect();
            } catch (\Throwable $e) {
                self::$rows = collect();
            }
        }
        $row = self::$rows[$key] ?? null;
        if (!$row) return null;
        return (object) array_filter((array) $row, fn ($v) => $v !== null && $v !== '');
    }

    /** Is this page allowed in Google (ignoring the site-wide switch)? */
    public static function indexable(string $key): bool
    {
        $row = self::row($key);
        if ($row && property_exists($row, 'noindex')) return !$row->noindex;
        return self::all()[$key]['index'] ?? true;
    }
}
