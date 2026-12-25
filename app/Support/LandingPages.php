<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Schema;

/**
 * Pillar landing pages (config/landing.php). Each page is OFF until an admin switches it on in
 * Admin → Landing pages; while off, visitors get "page not found" and logged-in admins see a preview.
 */
class LandingPages
{
    /** @return array<string, array> keyed by page key ('lp-…') */
    public static function all(): array
    {
        return config('landing.pages', []);
    }

    public static function slugs(): array
    {
        return array_values(array_map(fn ($p) => $p['slug'], self::all()));
    }

    public static function find(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function bySlug(string $slug): ?array
    {
        foreach (self::all() as $p) {
            if ($p['slug'] === $slug) return $p;
        }
        return null;
    }

    public static function isLive(string $key): bool
    {
        return (string) SiteSettings::get('landing_live.' . $key, '0') === '1';
    }

    public static function setLive(string $key, bool $live): void
    {
        SiteSettings::set('landing_live.' . $key, $live ? '1' : '0');
    }

    /** When the page was last switched on / off (null if never). */
    public static function changedAt(string $key): ?string
    {
        if (!Schema::hasTable('site_settings')) return null;
        return DB::table('site_settings')->where('key', 'landing_live.' . $key)->value('updated_at');
    }

    /** Enquiries sent from this page (forms.page_url holds the page the form was on). */
    public static function enquiries(string $slug): int
    {
        try {
            return DB::table('forms')->where('page_url', 'like', '%/' . $slug . '%')->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /** The SEO team's **bold keywords** → <strong>, everything else escaped. */
    public static function md(?string $text): HtmlString
    {
        $html = e((string) $text);
        return new HtmlString(preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html));
    }

    public static function plain(?string $text): string
    {
        return trim(str_replace('**', '', (string) $text));
    }
}
