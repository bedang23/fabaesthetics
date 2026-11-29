<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Service;
use App\Support\Compliance;
use App\Support\Img;
use App\Support\Seo;
use App\Support\SeoPages;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Admin → SEO: dashboard of every page (index status, meta checks, "SEO done"),
 * per-page editor for fixed pages, quick index toggles, the site-wide switch and the 301 manager.
 */
class SeoAdminController extends Controller
{
    private function guest(): bool
    {
        return !session()->has('user');
    }

    /** Length checks shown on the dashboard. */
    private static function check(string $title, string $desc, string $body = ''): array
    {
        $issues = [];
        foreach (Compliance::find($title . ' ' . $desc . ' ' . $body) as $t) $issues[] = 'Banned word: ' . $t;
        $tl = mb_strlen($title);
        $dl = mb_strlen($desc);
        if ($tl > 60) $issues[] = 'Title too long (' . $tl . ')';
        elseif ($tl < 30) $issues[] = 'Title too short (' . $tl . ')';
        if ($dl === 0) $issues[] = 'No description';
        elseif ($dl > 160) $issues[] = 'Description too long (' . $dl . ')';
        elseif ($dl < 70) $issues[] = 'Description too short (' . $dl . ')';
        return $issues;
    }

    private function rows(): array
    {
        $rows = [];
        foreach (SeoPages::all() as $key => $p) {
            $row = SeoPages::row($key);
            [$dt, $dd] = SeoPages::defaults($key);
            $title = Seo::cleanTitle($row->title ?? $dt);
            $desc = Seo::cleanDescription($row->description ?? $dd, 300);
            $rows[] = [
                'type' => 'page', 'id' => $key, 'section' => $p['section'], 'label' => $p['label'], 'url' => url($p['path']),
                'indexed' => SeoPages::indexable($key), 'custom' => !empty($row->title) || !empty($row->description),
                'title' => $title, 'keyword' => $row->focus_keyword ?? null, 'done' => $row->seo_reviewed_at ?? null,
                'issues' => self::check($title, $desc),
                'edit' => url('admin/seo/pages/' . $key),
            ];
        }
        foreach ([[Service::class, 'Treatments', 'service'], [Blog::class, 'Blogs', 'blog']] as [$model, $section, $type]) {
            foreach ($model::orderBy('title')->get() as $r) {
                $rows[] = [
                    'type' => $type, 'id' => $r->id, 'section' => $section, 'label' => $r->title, 'url' => $r->url,
                    'indexed' => !$r->noindex, 'custom' => (bool) trim((string) $r->seo_title),
                    'title' => $r->meta_title, 'keyword' => $r->focus_keyword, 'done' => $r->seo_reviewed_at ?? null,
                    'issues' => self::check($r->meta_title, $r->meta_description, $r->title . ' ' . $r->slug . ' ' . $r->content . ' ' . $r->faqs),
                    'edit' => url('admin/' . $type . '/edit/' . $r->id),
                ];
            }
        }
        return $rows;
    }

    public function dashboard()
    {
        if ($this->guest()) return view('admin/login');
        $rows = $this->rows();
        $c = collect($rows);
        return view('admin.seo.dashboard', [
            'rows' => $rows,
            'sections' => $c->pluck('section')->unique()->values(),
            'stats' => [
                'total' => $c->count(),
                'indexed' => $c->where('indexed', true)->count(),
                'hidden' => $c->where('indexed', false)->count(),
                'done' => $c->filter(fn ($r) => $r['done'])->count(),
                'issues' => $c->filter(fn ($r) => $r['issues'])->count(),
            ],
            'siteHidden' => SiteSettings::siteNoindex(),
            'siteChanged' => SiteSettings::get('site_noindex_changed'),
        ]);
    }

    /** Quick "Show in Google" switch from the dashboard (JSON for fetch, redirect otherwise). */
    public function toggle(Request $request)
    {
        if ($this->guest()) return $request->expectsJson() ? response()->json(['ok' => false], 401) : view('admin/login');
        $data = $request->validate(['type' => 'required|in:page,service,blog', 'id' => 'required|max:120', 'indexed' => 'required|boolean']);
        $noindex = !$data['indexed'];

        if ($data['type'] === 'page') {
            $data['id'] = (string) $data['id'];
            abort_unless(SeoPages::has($data['id']), 404);
            if (DB::table('seo_pages')->where('page_key', $data['id'])->exists()) {
                DB::table('seo_pages')->where('page_key', $data['id'])->update(['noindex' => $noindex, 'updated_at' => now()]);
            } else {
                DB::table('seo_pages')->insert(['page_key' => $data['id'], 'noindex' => $noindex, 'created_at' => now(), 'updated_at' => now()]);
            }
        } else {
            $model = $data['type'] === 'service' ? Service::class : Blog::class;
            $record = $model::findOrFail((int) $data['id']);
            $record->noindex = $noindex;
            $record->timestamps = false; // an index switch is not a content update (keeps sitemap lastmod honest)
            $record->save();
        }
        SeoPages::flush();
        return $request->expectsJson() ? response()->json(['ok' => true, 'indexed' => !$noindex]) : back()->with('mesg', 'Saved.');
    }

    /** Site-wide "hide from Google" switch. Hiding requires typing HIDE. */
    public function siteIndex(Request $request)
    {
        if ($this->guest()) return view('admin/login');
        $hide = $request->boolean('hide');
        if ($hide && strtoupper(trim((string) $request->input('confirm'))) !== 'HIDE') {
            return back()->with('error', 'Type HIDE to confirm hiding the whole website from Google.');
        }
        SiteSettings::set('site_noindex', $hide ? '1' : '0');
        SiteSettings::set('site_noindex_changed', now()->format('d M Y, g:i A') . ' by ' . session('user'));
        return back()->with('mesg', $hide
            ? 'The whole website is now hidden from Google (noindex on every page).'
            : 'The website is visible to Google again. Each page now follows its own switch.');
    }

    public function editPage(string $key)
    {
        if ($this->guest()) return view('admin/login');
        abort_unless(SeoPages::has($key), 404);
        return view('admin.seo.page', [
            'key' => $key,
            'page' => SeoPages::all()[$key],
            'row' => DB::table('seo_pages')->where('page_key', $key)->first(),
            'defaults' => SeoPages::defaults($key),
            'indexed' => SeoPages::indexable($key),
        ]);
    }

    public function savePage(Request $request, string $key)
    {
        if ($this->guest()) return view('admin/login');
        abort_unless(SeoPages::has($key), 404);
        $request->validate([
            'title' => 'nullable|string|max:120',
            'description' => 'nullable|string|max:320',
            'focus_keyword' => 'nullable|string|max:190',
            'canonical_url' => 'nullable|url|max:250',
            'og_image_alt' => 'nullable|string|max:190',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        if ($e = Compliance::error(['SEO title' => $request->input('title'), 'meta description' => $request->input('description'),
            'focus keyword' => $request->input('focus_keyword'), 'canonical URL' => $request->input('canonical_url'), 'image alt text' => $request->input('og_image_alt')])) {
            return back()->withInput()->withErrors(['compliance' => $e]);
        }
        $existing = DB::table('seo_pages')->where('page_key', $key)->first();
        $clean = fn ($f) => trim((string) $request->input($f)) ?: null;
        $values = [
            'title' => $clean('title'),
            'description' => $clean('description'),
            'focus_keyword' => $clean('focus_keyword'),
            'canonical_url' => $clean('canonical_url'),
            'og_image_alt' => $clean('og_image_alt'),
            'noindex' => !$request->boolean('indexed'),
            'seo_reviewed_at' => $request->boolean('seo_done') ? ($existing->seo_reviewed_at ?? now()) : null,
            'updated_at' => now(),
        ];
        if ($request->hasFile('og_image')) {
            $file = $request->file('og_image');
            $values['og_image'] = str_replace('\\', '/', $file->move('images', 'og-' . $key . '-' . time() . '.' . $file->extension()));
            Img::warm($values['og_image']);
        } elseif ($request->boolean('og_image_remove')) {
            $values['og_image'] = null;
        }

        if ($existing) {
            DB::table('seo_pages')->where('page_key', $key)->update($values);
        } else {
            DB::table('seo_pages')->insert($values + ['page_key' => $key, 'created_at' => now()]);
        }
        SeoPages::flush();
        return redirect('admin/seo/pages/' . $key)->with('mesg', 'SEO settings saved.');
    }

    public function redirects()
    {
        if ($this->guest()) return view('admin/login');
        return view('admin.seo.redirects', ['redirects' => DB::table('redirects')->orderByDesc('id')->get()]);
    }

    public function saveRedirect(Request $request)
    {
        if ($this->guest()) return view('admin/login');
        $data = $request->validate([
            'from_path'   => 'required|string|max:490',
            'to_path'     => 'required|string|max:490',
            'status_code' => 'nullable|in:301,302',
        ]);
        // Store "from" as a site-relative path, e.g. https://fabaesthetics.in/old-page/ → /old-page
        $from = parse_url(trim($data['from_path']), PHP_URL_PATH) ?: '/';
        $from = '/' . trim(rawurldecode($from), '/');
        $to = trim($data['to_path']);
        if (!preg_match('#^https?://#', $to)) $to = '/' . ltrim($to, '/');

        if ($from === '/' || $from === $to) {
            return back()->withInput()->with('mesg', 'That redirect would loop — choose a different source path.');
        }

        DB::table('redirects')->updateOrInsert(
            ['from_path' => $from],
            ['to_path' => $to, 'status_code' => (int) ($data['status_code'] ?? 301), 'updated_at' => now(), 'created_at' => now()]
        );
        return back()->with('mesg', 'Redirect saved.');
    }

    public function deleteRedirect($id)
    {
        if ($this->guest()) return view('admin/login');
        DB::table('redirects')->where('id', $id)->delete();
        return back()->with('mesg', 'Redirect removed.');
    }
}
