<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Tiny key/value store (site_settings table), loaded once per request. */
class SiteSettings
{
    private static ?array $cache = null;

    public static function get(string $key, $default = null)
    {
        if (self::$cache === null) {
            try {
                self::$cache = Schema::hasTable('site_settings')
                    ? DB::table('site_settings')->pluck('value', 'key')->all()
                    : [];
            } catch (\Throwable $e) {
                self::$cache = [];
            }
        }
        return array_key_exists($key, self::$cache) ? self::$cache[$key] : $default;
    }

    public static function flush(): void
    {
        self::$cache = null;
    }

    public static function set(string $key, $value): void
    {
        DB::table('site_settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now(), 'created_at' => now()]);
        self::$cache = null;
    }

    /** Site-wide "hide from Google" switch. */
    public static function siteNoindex(): bool
    {
        return (string) self::get('site_noindex', '0') === '1';
    }
}
