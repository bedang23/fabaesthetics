<?php

namespace App\Support;

/**
 * Admin roles (column `admin.role`, copied into the session at login).
 *  - admin / editor: everything.
 *  - seo: the SEO person's login — SEO dashboard & redirects, landing pages on/off, editing (not deleting)
 *    treatments and blogs, own password. No access to enquiries (patient names/phones), exports or celebrities.
 */
class AdminRole
{
    /** What a 'seo' login may open (path prefixes, without the leading slash). */
    private const SEO_ALLOWED = ['admin/seo', 'admin/landing-pages', 'admin/service', 'admin/blog', 'admin/account', 'admin/logout'];
    private const SEO_BLOCKED = ['admin/service/delete', 'admin/blog/delete'];

    public static function current(): string
    {
        return (string) session('role', 'admin');
    }

    public static function home(?string $role = null): string
    {
        return ($role ?? self::current()) === 'seo' ? 'admin/seo' : 'admin/dashboard';
    }

    /** May the current login open this path? ('admin/contact', '/admin/seo/pages/home', …) */
    public static function allows(string $path): bool
    {
        if (self::current() !== 'seo') return true;
        $path = trim(parse_url($path, PHP_URL_PATH) ?? $path, '/');
        foreach (self::SEO_BLOCKED as $p) {
            if ($path === $p || str_starts_with($path, $p . '/')) return false;
        }
        foreach (self::SEO_ALLOWED as $p) {
            if ($path === $p || str_starts_with($path, $p . '/')) return true;
        }
        return false;
    }
}
