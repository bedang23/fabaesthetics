<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Models\Service;
use App\Support\Img;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pre-generates the responsive WebP variants used by the frontend, so the first
 * visitor after a deploy never waits on image resizing. Safe to re-run; only new
 * or changed images are processed. Run after deploying: php artisan images:optimize
 */
class OptimizeImages extends Command
{
    protected $signature = 'images:optimize';
    protected $description = 'Generate responsive WebP versions of site and uploaded images';

    public function handle(): int
    {
        if (!function_exists('imagewebp')) {
            $this->error('GD with WebP support is not available — originals will be served.');
            return self::FAILURE;
        }

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(public_path('assets/images'), \FilesystemIterator::SKIP_DOTS));
        $paths = collect(iterator_to_array($files, false))
            ->filter(fn ($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f->getFilename()))
            ->map(fn ($f) => str_replace(DIRECTORY_SEPARATOR, '/', substr($f->getPathname(), strlen(public_path()) + 1)))
            ->merge(Service::pluck('featured_image'))
            ->merge(Blog::pluck('featured_image'));
        if (Schema::hasTable('seo_pages')) $paths = $paths->merge(DB::table('seo_pages')->pluck('og_image'));

        $paths = $paths->filter()->map(fn ($p) => Img::normalize($p))->unique()->values();
        $bar = $this->output->createProgressBar($paths->count());
        foreach ($paths as $path) {
            Img::warm($path);
            $bar->advance();
        }
        $bar->finish();
        $this->newLine();
        $this->info($paths->count() . ' images processed.');
        return self::SUCCESS;
    }
}
