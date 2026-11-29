<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Models\Service;
use App\Support\Catalog;
use App\Support\Compliance;
use App\Support\SeoPages;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Medical-advertising compliance (config/compliance.php).
 *
 *   php artisan content:compliance         scan the database and every rendered page, change nothing
 *   php artisan content:compliance --fix   rewrite services/blogs/page meta, rename slugs (+301), then scan
 *
 * Run it on the server after deploying (the live database holds the content).
 */
class ContentCompliance extends Command
{
    protected $signature = 'content:compliance {--fix : Rewrite the content instead of only reporting}';
    protected $description = 'Find (and optionally fix) banned drug brand names in content and rendered pages';

    private const HTML_FIELDS = ['content'];
    private const TEXT_FIELDS = ['title', 'seo_title', 'seo_description', 'excerpt', 'focus_keyword', 'image_alt', 'faqs'];

    public function handle(): int
    {
        $this->info('Banned terms: ' . implode(', ', config('compliance.banned_terms')));
        if ($this->option('fix')) $this->fix();

        $dbHits = $this->scanDatabase();
        $pageHits = $this->scanPages();

        if ($dbHits || $pageHits) {
            $this->error("Found banned terms: {$dbHits} database field(s), {$pageHits} page(s).");
            return self::FAILURE;
        }
        $this->info('Clean: no banned terms in the database or on any rendered page.');
        return self::SUCCESS;
    }

    private function fix(): void
    {
        foreach ([Service::class, Blog::class] as $model) {
            foreach ($model::all() as $r) {
                $before = $r->only(array_merge(self::HTML_FIELDS, self::TEXT_FIELDS, ['slug']));
                if (!Compliance::find(implode(' ', array_map('strval', $before)))) continue;

                $oldUrl = $r->url;
                foreach (self::HTML_FIELDS as $f) $r->{$f} = Compliance::rewriteHtml($r->{$f});
                foreach (self::TEXT_FIELDS as $f) $r->{$f} = Compliance::rewriteText($r->{$f});
                $r->title = Compliance::titleCase($r->title);
                $r->seo_title = Compliance::titleCase($r->seo_title);

                if (Compliance::find($r->slug)) {
                    $slug = Str::slug(Compliance::rewriteSlug($r instanceof Blog ? $r->clean_slug : $r->slug));
                    if ($model::where('slug', $slug)->where('id', '!=', $r->id)->exists()) $slug .= '-' . $r->id;
                    $r->slug = $slug;
                }
                $r->timestamps = false;
                $r->save();

                if ($r->url !== $oldUrl) $this->addRedirect($oldUrl, $r->url);
                $this->line(sprintf('<comment>Fixed</comment> %s #%d %s', class_basename($model), $r->id, $r->title));
                foreach ($before as $f => $old) {
                    if ((string) $old !== (string) $r->{$f}) $this->showChange($f, (string) $old, (string) $r->{$f});
                }
            }
        }

        foreach (DB::table('seo_pages')->get() as $row) {
            $vals = [];
            foreach (['title', 'description', 'focus_keyword', 'og_image_alt'] as $f) {
                if (Compliance::find($row->{$f} ?? '')) $vals[$f] = Compliance::titleCase(Compliance::rewriteText($row->{$f}));
            }
            if ($vals) {
                DB::table('seo_pages')->where('id', $row->id)->update($vals);
                $this->line('<comment>Fixed</comment> page meta ' . $row->page_key);
            }
        }
    }

    /** Old URL → new URL, picked up by the 301 handler (and shown in Admin → SEO: Redirects). */
    private function addRedirect(string $from, string $to): void
    {
        $from = '/' . trim(rawurldecode(parse_url($from, PHP_URL_PATH)), '/');
        $to = '/' . trim(parse_url($to, PHP_URL_PATH), '/');
        DB::table('redirects')->updateOrInsert(['from_path' => $from], ['to_path' => $to, 'status_code' => 301, 'updated_at' => now(), 'created_at' => now()]);
        $this->line("  301 {$from} → {$to}");
    }

    /** Print each changed sentence (before → after) so the rewrite can be reviewed. */
    private function showChange(string $field, string $old, string $new): void
    {
        $plain = fn ($s) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(preg_replace('~<(br|/p|/h\d|/li)[^>]*>~i', "\n", $s)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $a = preg_split('/(?<=[.!?])\s+|\n/u', $plain(str_replace(["\n"], ' ', preg_replace('~</(p|h\d|li)>~i', "\n", $old))));
        $b = preg_split('/(?<=[.!?])\s+|\n/u', $plain(str_replace(["\n"], ' ', preg_replace('~</(p|h\d|li)>~i', "\n", $new))));
        $removed = array_values(array_diff($a, $b));
        $added = array_values(array_diff($b, $a));
        $this->line("  [{$field}]");
        foreach ($removed as $i => $line) {
            $this->line('    - ' . Str::limit($line, 200));
            if (isset($added[$i])) $this->line('    + ' . Str::limit($added[$i], 200));
        }
        foreach (array_slice($added, count($removed)) as $line) $this->line('    + ' . Str::limit($line, 200));
    }

    private function scanDatabase(): int
    {
        $hits = 0;
        foreach (['services' => Service::class, 'blogs' => Blog::class] as $table => $model) {
            foreach ($model::all() as $r) {
                foreach (array_merge(self::HTML_FIELDS, self::TEXT_FIELDS, ['slug', 'featured_image', 'og_image']) as $f) {
                    if ($terms = Compliance::find($r->{$f} ?? '')) {
                        $hits++;
                        $this->warn("  DB {$table} #{$r->id} {$f}: " . implode(', ', $terms));
                    }
                }
            }
        }
        foreach (DB::table('seo_pages')->get() as $row) {
            if ($terms = Compliance::find(json_encode($row))) {
                $hits++;
                $this->warn("  DB seo_pages {$row->page_key}: " . implode(', ', $terms));
            }
        }
        return $hits;
    }

    /** Render every public page (including hidden ones) and search the full HTML. */
    private function scanPages(): int
    {
        $paths = ['/', '/about', '/contact-us', '/services', '/blogs', '/landing-page', '/form-success', '/sitemap.xml', '/no-such-page-404'];
        foreach (SeoPages::all() as $p) $paths[] = $p['path'];
        foreach (Catalog::services() as $s) $paths[] = parse_url($s->url, PHP_URL_PATH);
        foreach (Blog::all() as $b) $paths[] = parse_url($b->url, PHP_URL_PATH);
        $paths = array_values(array_unique($paths));

        $kernel = app(HttpKernel::class);
        $hits = 0;
        $bar = $this->output->createProgressBar(count($paths));
        foreach ($paths as $path) {
            $request = Request::create($path, 'GET');
            $response = $kernel->handle($request);
            $kernel->terminate($request, $response);
            $html = (string) $response->getContent();
            if ($terms = Compliance::find($html)) {
                $hits++;
                $this->newLine();
                $this->warn("  PAGE {$path} [{$response->getStatusCode()}]: " . implode(', ', $terms));
                preg_match_all('~.{0,70}(' . implode('|', array_map('preg_quote', $terms)) . ').{0,70}~is', $html, $m);
                foreach (array_slice(array_unique($m[0]), 0, 4) as $snip) $this->line('      …' . trim(preg_replace('/\s+/', ' ', $snip)) . '…');
            }
            $bar->advance();
        }
        $bar->finish();
        $this->newLine();
        $this->line('Scanned ' . count($paths) . ' pages.');
        return $hits;
    }
}
