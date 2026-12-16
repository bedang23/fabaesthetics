<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Enquiry (lead) sources, statuses and counts shared by the admin pages. */
class Leads
{
    /** table => [label, admin URL path] */
    public const SOURCES = [
        'contacts' => ['label' => 'Contact enquiries', 'short' => 'Contact', 'path' => 'admin/contact'],
        'forms'    => ['label' => 'Landing page enquiries', 'short' => 'Landing page', 'path' => 'admin/enquiryform'],
    ];

    /** status => [label, badge css class]. NULL status = enquiries from before statuses existed ("Not set"). */
    public const STATUSES = [
        'new'            => ['label' => 'New', 'class' => 'st-new'],
        'contacted'      => ['label' => 'Contacted', 'class' => 'st-contacted'],
        'booked'         => ['label' => 'Booked', 'class' => 'st-booked'],
        'not_interested' => ['label' => 'Not interested', 'class' => 'st-closed'],
        'spam'           => ['label' => 'Spam', 'class' => 'st-spam'],
    ];

    private static array $counts = [];

    /** Timestamps are stored in UTC; the clinic reads them in India time. */
    public static function tz(): string
    {
        return config('clinic.timezone', 'Asia/Kolkata');
    }

    /** A stored (UTC) timestamp as clinic-local time, or null when the enquiry has no date. */
    public static function at($value): ?\Carbon\Carbon
    {
        return empty($value) ? null : \Carbon\Carbon::parse($value, 'UTC')->setTimezone(self::tz());
    }

    /** Start of the current month in clinic time, as UTC (for comparing with stored timestamps). */
    public static function monthStartUtc(): \Carbon\Carbon
    {
        return now(self::tz())->startOfMonth()->utc();
    }

    public static function valid(string $source): bool
    {
        return isset(self::SOURCES[$source]);
    }

    public static function hasStatus(string $source): bool
    {
        return Schema::hasColumn($source, 'status');
    }

    public static function label(?string $status): string
    {
        return self::STATUSES[$status]['label'] ?? 'Not set';
    }

    public static function badgeClass(?string $status): string
    {
        return self::STATUSES[$status]['class'] ?? 'st-none';
    }

    /** ['inbox' => n, 'new' => n, ..., 'spam' => n, 'all' => n] for one source (cached per request). */
    public static function counts(string $source): array
    {
        if (isset(self::$counts[$source])) return self::$counts[$source];
        $c = ['all' => DB::table($source)->count()];
        if (self::hasStatus($source)) {
            $by = DB::table($source)->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');
            foreach (array_keys(self::STATUSES) as $s) $c[$s] = (int) ($by[$s] ?? 0);
            $c['inbox'] = $c['all'] - $c['spam'];
        } else {
            foreach (array_keys(self::STATUSES) as $s) $c[$s] = 0;
            $c['inbox'] = $c['all'];
        }
        return self::$counts[$source] = $c;
    }

    public static function newCount(string $source): int
    {
        try {
            return self::counts($source)['new'];
        } catch (\Throwable $e) {
            return 0; // never break the admin layout over a badge
        }
    }

    public static function flush(): void
    {
        self::$counts = [];
    }
}
