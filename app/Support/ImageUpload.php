<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Saves an uploaded photo for the website: fixes phone-camera rotation, scales it down to $max px on the
 * longest side and re-encodes it as JPEG (or PNG when it has transparency). Returns the public path.
 */
class ImageUpload
{
    public static function store(UploadedFile $file, string $dir, string $name, int $max = 1600): string
    {
        $dir = trim($dir, '/');
        @mkdir(public_path($dir), 0755, true);
        $base = Str::slug($name) ?: 'image';
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());

        $info = @getimagesize($file->getRealPath());
        $src = null;
        if ($info && function_exists('imagecreatefromstring')) {
            $src = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        }
        if (!$src) {
            // GD can't read it (unusual format): keep the original file as-is
            $rel = $dir . '/' . $base . '-' . time() . '.' . $ext;
            $file->move(public_path($dir), basename($rel));
            return $rel;
        }

        // phone photos store rotation in EXIF instead of rotating the pixels
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($file->getRealPath());
            $rot = ['3' => 180, '6' => -90, '8' => 90][(string) ($exif['Orientation'] ?? '')] ?? 0;
            if ($rot) $src = imagerotate($src, $rot, 0);
        }

        $w = imagesx($src); $h = imagesy($src);
        $scale = min(1, $max / max($w, $h));
        $nw = (int) round($w * $scale); $nh = (int) round($h * $scale);
        $png = $info[2] === IMAGETYPE_PNG;
        $dst = imagecreatetruecolor($nw, $nh);
        if ($png) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $rel = $dir . '/' . $base . '-' . time() . ($png ? '.png' : '.jpg');
        $png ? imagepng($dst, public_path($rel), 8) : imagejpeg($dst, public_path($rel), 88);
        imagedestroy($src); imagedestroy($dst);
        return $rel;
    }
}
