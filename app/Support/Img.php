<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Responsive, optimised images.
 *
 * Uploaded images are often multi-megabyte JPEG/PNGs. This helper serves resized
 * WebP variants from public/cache/img/{width}/... (generated on first request
 * with GD, or ahead of time via `php artisan images:optimize`) and always emits
 * width/height so the browser reserves space (no layout shift). If GD is missing
 * or a file can't be processed, the original image is used.
 */
class Img
{
    public const WIDTHS = [480, 800, 1200, 1600];
    private const MAX_PIXELS = 60_000_000; // skip absurdly large sources to protect memory

    private const REQUEST_BUDGET = 6;

    private static array $dims = [];
    private static int $generated = 0;

    public static function normalize(?string $path): ?string
    {
        if (!$path) return null;
        return ltrim(str_replace('\\', '/', trim($path)), '/');
    }

    public static function dimensions(?string $path): array
    {
        $path = self::normalize($path);
        if (!$path || preg_match('#^https?://#', $path)) return [null, null];
        if (!array_key_exists($path, self::$dims)) {
            $info = @getimagesize(public_path($path));
            self::$dims[$path] = $info ? [$info[0], $info[1]] : [null, null];
        }
        return self::$dims[$path];
    }

    /** URL of a WebP variant no wider than $width (falls back to the original). */
    public static function url(?string $path, int $width = 1200): string
    {
        $path = self::normalize($path);
        if (!$path) return asset(config('clinic.default_og'));
        if (preg_match('#^https?://#', $path)) return $path;

        $variant = self::variant($path, $width);
        return asset($variant ?? $path);
    }

    public static function srcset(string $path, ?int $max = null): string
    {
        [$w] = self::dimensions($path);
        $set = [];
        foreach (self::WIDTHS as $width) {
            if ($max && $width > $max) break;
            if ($w && $width > $w) {
                $set[] = self::url($path, $w) . " {$w}w";
                break;
            }
            $set[] = self::url($path, $width) . " {$width}w";
        }
        return implode(', ', array_unique($set));
    }

    /**
     * <img> tag with srcset/sizes, intrinsic size and lazy loading.
     * Pass ['priority' => true] for the LCP image (eager + fetchpriority=high).
     */
    public static function tag(?string $path, string $alt, string $sizes = '100vw', array $attrs = []): HtmlString
    {
        $path = self::normalize($path) ?: config('clinic.default_og');
        $priority = (bool) ($attrs['priority'] ?? false);
        $max = $attrs['max'] ?? null;
        unset($attrs['priority'], $attrs['max']);

        [$w, $h] = self::dimensions($path);
        $html = '<img src="' . e(self::url($path, $max ?: 1200)) . '"';
        if (!preg_match('#^https?://#', $path)) {
            $html .= ' srcset="' . e(self::srcset($path, $max)) . '" sizes="' . e($sizes) . '"';
        }
        if ($w && $h) $html .= ' width="' . $w . '" height="' . $h . '"';
        $html .= ' alt="' . e($alt) . '"';
        $html .= $priority ? ' fetchpriority="high" decoding="async"' : ' loading="lazy" decoding="async"';
        foreach ($attrs as $k => $v) {
            $html .= ' ' . $k . '="' . e($v) . '"';
        }
        return new HtmlString($html . '>');
    }

    /** Relative path of the variant, generating it if needed; null when unavailable. */
    public static function variant(string $path, int $width, bool $generate = true): ?string
    {
        $source = public_path($path);
        if (!is_file($source)) return null;

        $target = 'cache/img/' . $width . '/' . preg_replace('/\.(jpe?g|png|gif|webp|avif)$/i', '', $path) . '.webp';
        $targetAbs = public_path($target);
        if (is_file($targetAbs) && filemtime($targetAbs) >= filemtime($source)) return $target;
        // Cap on-the-fly work per page request so a cold cache never times out a visitor;
        // the rest are produced on later requests (or all at once by images:optimize).
        if (!$generate || (!app()->runningInConsole() && self::$generated >= self::REQUEST_BUDGET)) return null;

        self::$generated++;
        return self::generate($source, $targetAbs, $width) ? $target : null;
    }

    public static function generate(string $source, string $targetAbs, int $width): bool
    {
        if (!function_exists('imagewebp')) return false;
        $info = @getimagesize($source);
        if (!$info || $info[0] * $info[1] > self::MAX_PIXELS) return false;

        @ini_set('memory_limit', '1024M');
        $img = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
            IMAGETYPE_PNG  => @imagecreatefrompng($source),
            IMAGETYPE_GIF  => @imagecreatefromgif($source),
            IMAGETYPE_WEBP => @imagecreatefromwebp($source),
            default        => false,
        };
        if (!$img) return false;

        // Respect camera orientation on JPEGs
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $o = @exif_read_data($source)['Orientation'] ?? 1;
            $img = match ($o) { 3 => imagerotate($img, 180, 0), 6 => imagerotate($img, -90, 0), 8 => imagerotate($img, 90, 0), default => $img };
        }

        $srcW = imagesx($img);
        $srcH = imagesy($img);
        $newW = min($width, $srcW);
        $newH = (int) round($srcH * $newW / $srcW);

        $out = imagecreatetruecolor($newW, $newH);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagecopyresampled($out, $img, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);

        if (!is_dir(dirname($targetAbs))) @mkdir(dirname($targetAbs), 0755, true);
        $ok = @imagewebp($out, $targetAbs, 80);

        imagedestroy($img);
        imagedestroy($out);
        return $ok;
    }

    /** Pre-generate every width for one image (used after admin uploads). */
    public static function warm(?string $path): void
    {
        $path = self::normalize($path);
        if (!$path) return;
        foreach (self::WIDTHS as $w) {
            self::variant($path, $w);
        }
    }
}
