<?php

namespace App\Support;

use App\Models\Service;
use Illuminate\Support\Collection;

/**
 * Groups treatments by patient concern (how people search) rather than by the
 * legacy `category` column, which is inconsistent in the database (e.g. hair
 * treatments filed under "skin-treatment"). Service URLs keep using `category`
 * so existing rankings are untouched; groups only drive navigation and hub pages.
 */
class Catalog
{
    public const GROUPS = [
        'acne-scars-pigmentation' => [
            'name'  => 'Acne, Scars & Pigmentation',
            'short' => 'Acne & Pigmentation',
            'blurb' => 'Clear stubborn acne, smooth acne scars and even out pigmentation, dark spots and dark circles with doctor-led peels and targeted treatments.',
            'image' => 'assets/images/treatments/skin-treatments.jpg',
            'slugs' => ['acne-treatment', 'acne-scar-treatment', 'pigmentation-treatment', 'skin-lightening-treatment', 'dark-circle-treatment', 'chemical-peel', 'advanced-whitening-peel', 'glow-peel'],
        ],
        'anti-ageing-injectables' => [
            'name'  => 'Anti-Ageing, Anti-Wrinkle & Fillers',
            'short' => 'Anti-Wrinkle & Fillers',
            'blurb' => 'Soften wrinkles and restore lost volume with anti-wrinkle injections, dermal fillers and skin boosters — natural-looking results that keep you looking like yourself.',
            'image' => 'assets/images/treatments/cosmetic-treatments.jpg',
            'slugs' => ['anti-ageing-treatment', 'anti-wrinkle-treatment', 'dermal-filler', 'lip-filler', 'cheek-filler', 'chin-filler', 'jawline-filler', 'nose-filler', 'neck-filler', 'hand-filler', 'body-filler', 'skin-booster'],
        ],
        'thread-lift-skin-tightening' => [
            'name'  => 'Thread Lifts & Skin Tightening',
            'short' => 'Lifting & Tightening',
            'blurb' => 'Lift, contour and tighten sagging skin without surgery using thread lifts, HIFU, radio frequency and microneedling RF.',
            'image' => 'assets/images/home/treatment-one.jpg',
            'slugs' => ['thread-lift-face', 'nose-thread-lift', 'lip-threads', 'eye-brow-thread-lift', 'body-threads', 'hifu', 'radio-frequency', 'microneedling-rf', 'ultrasonic-treatment'],
        ],
        'medi-facials' => [
            'name'  => 'Medi-Facials & Glow Treatments',
            'short' => 'Medi-Facials',
            'blurb' => 'From Hydrafacial and Korean glass-skin facials to carbon laser and vampire facials — clinical facials for instant, lasting glow.',
            'image' => 'assets/images/treatments/makeover-treatments.jpg',
            'slugs' => ['hydrafacial', 'medi-facials', 'korean-glass-skin-facial', 'carbon-facial', 'vampire-facial', 'photo-facial', 'oxygeneo-facial', 'carboxy-facial', 'pink-shot-facial', 'bb-glow-facial', 'skin-polishing', 'oxyjet-treatment'],
        ],
        'skin-rejuvenation' => [
            'name'  => 'Skin Rejuvenation & Microneedling',
            'short' => 'Skin Rejuvenation',
            'blurb' => 'Boost collagen, refine texture and fade fine lines with microneedling, Dermapen 4, hydraneedling and dermaroller treatments.',
            'image' => 'assets/images/treatments/skin-rejuvenation.jpg',
            'slugs' => ['microneedling', 'dermapen', 'hydraneedling', 'dermaroller'],
        ],
        'hair-scalp' => [
            'name'  => 'Hair Fall & Scalp Treatments',
            'short' => 'Hair & Scalp',
            'blurb' => 'Stop hair fall and regrow thicker hair with GFC, PRP-based regrowth therapy, dandruff treatment, scalp micropigmentation and hair transplant.',
            'image' => 'assets/images/treatments/hair-treatments.jpg',
            'slugs' => ['hair-fall-treatment', 'hair-regrowth-treatment', 'gfc-hair-treatment', 'dandruff-treatment', 'hair-transplant', 'scalp-micropigmentation'],
        ],
        'laser-treatments' => [
            'name'  => 'Laser Hair Reduction',
            'short' => 'Laser',
            'blurb' => 'Smooth, hair-free skin with advanced laser hair reduction — fewer sessions, minimal discomfort, suitable for Indian skin types.',
            'image' => 'assets/images/treatments/lazer-treatments.jpg',
            'slugs' => ['laser-hair-reduction', 'laser-hair-removal'],
        ],
        'brows-lips' => [
            'name'  => 'Brows & Lips Micropigmentation',
            'short' => 'Brows & Lips',
            'blurb' => 'Perfectly shaped brows and naturally tinted lips with microblading and micropigmentation by trained hands.',
            'image' => 'assets/images/home/treatment-three.jpg',
            'slugs' => ['eyebrow-microblading', 'eyebrow-micropigmentation', 'lip-micropigmentation'],
        ],
    ];

    // Where services that aren't listed above (e.g. newly added in admin) land, by legacy category
    private const CATEGORY_FALLBACK = [
        'skin-treatment'              => 'acne-scars-pigmentation',
        'cosmetic-treatment'          => 'anti-ageing-injectables',
        'make-over'                   => 'anti-ageing-injectables',
        'hair-treatment'              => 'hair-scalp',
        'laser-treatment'             => 'laser-treatments',
        'skin-rejuvenation-treatment' => 'skin-rejuvenation',
    ];

    // Labels for the legacy category column (used in blog URLs / filters)
    public const CATEGORY_LABELS = [
        'skin-treatment'              => 'Skin Treatment',
        'cosmetic-treatment'          => 'Cosmetic Treatment',
        'hair-treatment'              => 'Hair Treatment',
        'laser-treatment'             => 'Laser Treatment',
        'skin-rejuvenation-treatment' => 'Skin Rejuvenation',
        'make-over'                   => 'Make Over',
    ];

    private static ?Collection $services = null;

    public static function flush(): void
    {
        self::$services = null;
    }

    public static function services(): Collection
    {
        return self::$services ??= Service::query()->orderBy('title')->get();
    }

    public static function groupKeyFor(Service $service): string
    {
        foreach (self::GROUPS as $key => $group) {
            if (in_array($service->slug, $group['slugs'], true)) {
                return $key;
            }
        }
        return self::CATEGORY_FALLBACK[$service->category] ?? 'acne-scars-pigmentation';
    }

    public static function group(string $key): ?array
    {
        return isset(self::GROUPS[$key]) ? ['key' => $key, 'url' => url('services/' . $key)] + self::GROUPS[$key] : null;
    }

    /** All groups with their services, ordered as listed in GROUPS (unlisted services appended). */
    public static function groups(): Collection
    {
        $byGroup = self::services()->groupBy(fn (Service $s) => self::groupKeyFor($s));

        return collect(self::GROUPS)->keys()->map(function (string $key) use ($byGroup) {
            $order = array_flip(self::GROUPS[$key]['slugs']);
            $items = ($byGroup[$key] ?? collect())
                ->sortBy(fn (Service $s) => $order[$s->slug] ?? 999)
                ->values();
            return self::group($key) + ['services' => $items];
        })->filter(fn ($g) => $g['services']->isNotEmpty())->values();
    }

    public static function related(Service $service, int $limit = 6): Collection
    {
        $key = self::groupKeyFor($service);
        return self::services()
            ->filter(fn (Service $s) => $s->id !== $service->id && self::groupKeyFor($s) === $key)
            ->sortBy(fn (Service $s) => array_flip(self::GROUPS[$key]['slugs'])[$s->slug] ?? 999)
            ->take($limit)
            ->values();
    }

    public static function findBySlug(string $slug): ?Service
    {
        return self::services()->firstWhere('slug', $slug);
    }

    public static function categoryLabel(?string $category): string
    {
        return self::CATEGORY_LABELS[$category] ?? ucwords(str_replace('-', ' ', (string) $category));
    }

    /** Legacy categories a group's services usually belong to (for picking related blogs). */
    public static function categoriesForGroup(string $key): array
    {
        $cats = array_keys(array_filter(self::CATEGORY_FALLBACK, fn ($g) => $g === $key));
        return $cats ?: ['skin-treatment'];
    }
}
