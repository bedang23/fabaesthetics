<?php

namespace App\Http\Controllers;

use App\Mail\LandingPageEnquiry;
use App\Models\Blog;
use App\Models\Contacts;
use App\Models\Forms;
use App\Models\Service;
use App\Support\Catalog;
use App\Support\ContentHtml;
use App\Support\Seo;
use App\Support\SeoPages;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    public function index()
    {
        $seo = Seo::page('home', url('/'));
        $seo->crumbs([['Home', url('/')]])
            ->webPage('WebPage')
            ->faqs(config('clinic.faqs'))
            ->videos(config('clinic.videos'));

        return view('site.home', [
            'seo'    => $seo,
            'groups' => Catalog::groups(),
            'blogs'  => Blog::latest()->take(3)->get(),
            'popular' => collect(['hydrafacial', 'anti-wrinkle-treatment', 'lip-filler', 'acne-scar-treatment', 'pigmentation-treatment', 'hair-regrowth-treatment', 'hifu', 'laser-hair-reduction'])
                ->map(fn ($s) => Catalog::findBySlug($s))->filter()->values(),
        ]);
    }

    public function about()
    {
        $seo = Seo::page('about', url('about'), config('clinic.doctor.image'));
        $seo->crumbs([['Home', url('/')], ['About']])
            ->webPage('AboutPage', ['mainEntity' => ['@id' => Seo::siteUrl() . '#doctor']])
            ->videos(array_slice(config('clinic.videos'), 0, 1));

        return view('site.about', ['seo' => $seo, 'groups' => Catalog::groups()]);
    }

    public function contact()
    {
        $seo = Seo::page('contact', url('contact-us'));
        $seo->crumbs([['Home', url('/')], ['Contact Us']])->webPage('ContactPage');

        return view('site.contact', ['seo' => $seo]);
    }

    public function services()
    {
        $groups = Catalog::groups();
        $seo = Seo::page('services', url('services'));
        $seo->crumbs([['Home', url('/')], ['Treatments']])
            ->webPage('CollectionPage')
            ->add($this->itemList(Catalog::services()->map(fn ($s) => ['name' => $s->title, 'url' => $s->url])->all(), 'All treatments'));

        return view('site.services', compact('seo', 'groups'));
    }

    public function serviceGroup(string $group)
    {
        // Legacy category URLs (/services/skin-treatment) → treatments hub
        if (isset(Catalog::CATEGORY_LABELS[$group])) {
            return redirect('services', 301);
        }
        $data = Catalog::groups()->firstWhere('key', $group);
        abort_unless($data, 404);

        $seo = Seo::page('group-' . $group, $data['url'], $data['image']);
        $seo->crumbs([['Home', url('/')], ['Treatments', url('services')], [$data['name']]])
            ->webPage('CollectionPage')
            ->add($this->itemList($data['services']->map(fn ($s) => ['name' => $s->title, 'url' => $s->url])->all(), $data['name']));

        $blogs = Blog::whereIn('category', Catalog::categoriesForGroup($group))->latest()->take(3)->get();
        $results = collect(config('clinic.before_after'))
            ->filter(fn ($r) => $data['services']->pluck('slug')->contains($r['service']))->values();

        return view('site.group', ['seo' => $seo, 'group' => $data, 'blogs' => $blogs, 'results' => $results, 'groups' => Catalog::groups()]);
    }

    public function show(string $category, string $slug)
    {
        $service = Service::where('category', $category)->where('slug', $slug)->first();
        if (!$service) {
            $service = Service::where('slug', $slug)->first() ?? Service::where('slug', Str::slug($slug))->first();
            if (!$service && ($r = $this->adminRedirect('/services/' . $category . '/' . $slug))) return $r;
            abort_unless($service, 404);
            return redirect($service->url, 301);
        }

        $content = ContentHtml::prepare($service->content);
        $faqs = $service->faq_list ?: $content['faqs'];
        $group = $service->group;

        $seo = Seo::record($service);
        $seo->crumbs([['Home', url('/')], ['Treatments', url('services')], [$group['name'], $group['url']], [$service->title]])
            ->webPage('MedicalWebPage', ['lastReviewed' => optional($service->updated_at)->toDateString(), 'reviewedBy' => ['@id' => Seo::siteUrl() . '#doctor']])
            ->service($service, $content)
            ->faqs($faqs);

        $video = collect(config('clinic.videos'))->firstWhere('service', $service->slug);
        if ($video) $seo->videos([$video]);

        return view('site.service', [
            'seo'      => $seo,
            'service'  => $service,
            'content'  => $content,
            'h1'       => $content['h1'] ?: $service->title . ' in Andheri West, Mumbai',
            'faqs'     => $faqs,
            'faqsInBody' => !$service->faq_list && $content['faqs'],
            'group'    => $group,
            'related'  => Catalog::related($service),
            'blogs'    => $this->relatedBlogs($service->title, Catalog::categoriesForGroup($group['key'])),
            'video'    => $video,
            'result'   => collect(config('clinic.before_after'))->firstWhere('service', $service->slug),
        ]);
    }

    public function blogList(Request $request, ?string $category = null)
    {
        $categories = Blog::select('category', DB::raw('count(*) as total'))->groupBy('category')->pluck('total', 'category');
        if ($category !== null) abort_unless($categories->has($category), 404);

        $blogs = Blog::when($category, fn ($q) => $q->where('category', $category))
            ->latest()->paginate(9)->withQueryString();
        abort_if($blogs->isEmpty() && $blogs->currentPage() > 1, 404);

        $label = $category ? Catalog::categoryLabel($category) : null;
        $base = $category ? route('blog.category', $category) : route('blog.list');
        $canonical = $blogs->currentPage() > 1 ? $base . '?page=' . $blogs->currentPage() : $base;

        $seo = $category
            ? Seo::page('blog-' . $category, $canonical, null, $blogs->currentPage() > 1)
            : Seo::page('blogs', $canonical, null, $blogs->currentPage() > 1);
        if ($blogs->currentPage() > 1) $seo->title .= ' – Page ' . $blogs->currentPage();

        $crumbs = [['Home', url('/')], ['Blog', $category ? route('blog.list') : null]];
        if ($category) $crumbs[] = [$label];
        $seo->crumbs(array_map(fn ($c) => array_filter($c), $crumbs))
            ->webPage('CollectionPage')
            ->add($this->itemList($blogs->map(fn ($b) => ['name' => $b->title, 'url' => $b->url])->all(), 'Articles'));

        return view('site.blogs', compact('seo', 'blogs', 'categories', 'category', 'label'));
    }

    public function showblog(string $category, string $slug)
    {
        $wanted = Str::slug(html_entity_decode(urldecode($slug), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $blog = Blog::where('category', $category)->get()->first(fn ($b) => $b->clean_slug === $wanted)
            ?? Blog::all()->first(fn ($b) => $b->clean_slug === $wanted);
        if (!$blog && ($r = $this->adminRedirect('/blogs/' . $category . '/' . $wanted))) return $r;
        abort_unless($blog, 404);

        // One canonical URL per post: legacy title-style slugs / moved categories → 301
        if ($blog->category !== $category || $slug !== $blog->clean_slug) {
            return redirect($blog->url, 301);
        }

        $content = ContentHtml::prepare($blog->content);
        $faqs = $blog->faq_list ?: $content['faqs'];

        $seo = Seo::record($blog);
        $seo->crumbs([['Home', url('/')], ['Blog', route('blog.list')], [$blog->category_label, $blog->category_url], [Str::limit($blog->title, 60)]])
            ->webPage('WebPage')
            ->article($blog)
            ->faqs($faqs);

        $related = Blog::where('id', '!=', $blog->id)->where('category', $blog->category)->latest()->take(3)->get();
        if ($related->count() < 3) {
            $related = $related->concat(Blog::where('id', '!=', $blog->id)->whereNotIn('id', $related->pluck('id'))->latest()->take(3 - $related->count())->get());
        }

        return view('site.blog', [
            'seo'      => $seo,
            'blog'     => $blog,
            'content'  => $content,
            'faqs'     => $faqs,
            'faqsInBody' => !$blog->faq_list && $content['faqs'],
            'related'  => $related,
            'services' => $this->servicesMentioned($blog),
        ]);
    }

    public function landingpage()
    {
        $seo = new Seo('Fab Aesthetics Clinic – Mumbai’s Best Skin & Hair Care Destination',
            'Experience premium skincare and hair treatments at Fab Aesthetics Clinic, Mumbai’s trusted destination for personalized, advanced solutions. Achieve flawless skin and luscious hair—book your consultation now!',
            url('landing-page'));
        // Paid-traffic page: keep it out of the index so it doesn't compete with the home page
        $seo->noindex()->webPage();

        return view('site.landing', ['seo' => $seo, 'groups' => Catalog::groups()]);
    }

    public function formSuccess()
    {
        $seo = (new Seo('Thank You | Fab Aesthetics', 'Thank you for contacting Fab Aesthetics. Our team will call you shortly to confirm your consultation.', url('form-success')))->noindex();
        return view('site.thanks', ['seo' => $seo, 'lead' => session('lead')]);
    }

    /**
     * Lightweight bot/spam detection: honeypot, submit-timing and link flooding.
     * Returns true when the submission looks automated.
     */
    private function isSpam(Request $request): bool
    {
        if (filled($request->input('hp_field'))) {
            return true;
        }
        try {
            $rendered = (int) decrypt($request->input('_ft'));
            if ($rendered > 0 && (time() - $rendered) < 3) {
                return true;
            }
        } catch (\Throwable $e) {
            // Missing/forged token — don't punish legitimate users, just skip this check
        }
        if (substr_count(strtolower((string) $request->input('message')), 'http') >= 4) {
            return true;
        }
        return false;
    }

    private function validatedLead(Request $request): array
    {
        $data = $request->validate([
            'name'      => 'required|string|max:120',
            'phone'     => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'email'     => 'nullable|email|max:150',
            'message'   => 'nullable|string|max:3000',
            'treatment' => 'nullable|string|max:150',
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $attribution = [
            'page_url'     => Str::limit((string) ($request->input('page_url') ?: $request->headers->get('referer')), 490, ''),
            'utm_source'   => Str::limit((string) $request->input('utm_source'), 190, ''),
            'utm_medium'   => Str::limit((string) $request->input('utm_medium'), 190, ''),
            'utm_campaign' => Str::limit((string) $request->input('utm_campaign'), 190, ''),
        ];

        $lead = [
            'name'    => $data['name'],
            'email'   => $data['email'] ?? '',
            'phone'   => $data['phone'],
            'message' => trim(($data['message'] ?? '') ?: (($data['treatment'] ?? '') ? 'Interested in: ' . $data['treatment'] : 'Consultation request')),
        ];
        // Only write attribution columns once the migration has run (keeps old DBs working)
        if (Schema::hasColumn('contacts', 'treatment')) {
            $lead += ['treatment' => $data['treatment'] ?? null] + array_map(fn ($v) => $v !== '' ? $v : null, $attribution);
        }
        if (Schema::hasColumn('contacts', 'status')) {
            $lead['status'] = 'new'; // shows in the admin inbox as New
        }
        return $lead;
    }

    public function contactsubmit(Request $request)
    {
        $lead = $this->validatedLead($request);
        if (!$this->isSpam($request)) {
            Contacts::create($lead);
        }
        return redirect()->route('form.success')->with('lead', 'contact');
    }

    public function landingpageformsubmit(Request $request)
    {
        $lead = $this->validatedLead($request);
        if ($this->isSpam($request)) {
            return redirect()->route('form.success');
        }

        DB::table('forms')->insert($lead + ['created_at' => now(), 'updated_at' => now()]);

        // A mail failure (e.g. expired SMTP password) must never cost us the lead or show an error page
        try {
            Mail::to('drsamreen8@gmail.com')
                ->bcc(['bedangbanerjee@gmail.com', 'tejalloke17@gmail.com'])
                ->send(new LandingPageEnquiry($lead));
        } catch (\Throwable $e) {
            Log::warning('Landing page enquiry email failed: ' . $e->getMessage());
        }

        return redirect()->route('form.success')->with('lead', 'landing');
    }

    public function sitemap()
    {
        // Only pages Google is allowed to index; nothing at all while the site-wide switch is on
        $urls = [];
        if (!SiteSettings::siteNoindex()) {
            $static = ['home' => ['1.0', 'weekly'], 'services' => ['0.9', 'weekly'], 'about' => ['0.7', null], 'contact' => ['0.7', null], 'blogs' => ['0.7', 'weekly']];
            foreach ($static as $key => [$priority, $freq]) {
                if (!SeoPages::indexable($key)) continue;
                $row = SeoPages::row($key);
                $urls[] = array_filter(['loc' => $row->canonical_url ?? url(SeoPages::all()[$key]['path']), 'priority' => $priority, 'changefreq' => $freq]);
            }
            foreach (\App\Support\LandingPages::all() as $key => $p) {
                if (!\App\Support\LandingPages::isLive($key) || !SeoPages::indexable($key)) continue;
                $urls[] = ['loc' => SeoPages::row($key)->canonical_url ?? url($p['slug']), 'priority' => '0.8'];
            }
            foreach (Catalog::groups() as $g) {
                if (!SeoPages::indexable('group-' . $g['key'])) continue;
                $urls[] = ['loc' => SeoPages::row('group-' . $g['key'])->canonical_url ?? $g['url'], 'priority' => '0.8', 'image' => asset($g['image']),
                    'lastmod' => optional($g['services']->max('updated_at'))->toAtomString()];
            }
            foreach (Catalog::services()->where('noindex', false) as $s) {
                $urls[] = ['loc' => $s->canonical_url ?: $s->url, 'priority' => '0.8', 'lastmod' => optional($s->updated_at)->toAtomString(),
                    'image' => $s->image_path ? asset($s->image_path) : null];
            }
            foreach (Blog::select('category')->distinct()->pluck('category') as $cat) {
                if (!SeoPages::indexable('blog-' . $cat)) continue;
                $urls[] = ['loc' => SeoPages::row('blog-' . $cat)->canonical_url ?? route('blog.category', $cat), 'priority' => '0.5'];
            }
            foreach (Blog::latest()->get() as $b) {
                if ($b->noindex) continue;
                $urls[] = ['loc' => $b->canonical_url ?: $b->url, 'priority' => '0.6', 'lastmod' => optional($b->updated_at ?? $b->created_at)->toAtomString(),
                    'image' => $b->image_path ? asset($b->image_path) : null];
            }
        }

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $live = app()->environment('production') || str_contains(config('app.url'), 'fabaesthetics.in');
        if (!$live) {
            $lines = ['User-agent: *', 'Disallow: /']; // staging / local copies must never be crawled
        } else {
            // Crawling stays allowed even when pages are hidden: Google must be able to fetch a page to see its noindex
            $lines = ['User-agent: *', 'Allow: /', 'Disallow: /admin', 'Disallow: /form-success'];
            if (!SiteSettings::siteNoindex()) array_push($lines, '', 'Sitemap: ' . url('sitemap.xml'));
        }
        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain']);
    }

    /** Admin-managed 301s, then a real 404 page. */
    public function fallback(Request $request)
    {
        return $this->adminRedirect('/' . ltrim(rawurldecode($request->path()), '/')) ?? abort(404);
    }

    /** Redirect managed in Admin → SEO: Redirects (also used when a treatment / blog slug was renamed). */
    private function adminRedirect(string $path)
    {
        if (!Schema::hasTable('redirects')) return null;
        $hit = DB::table('redirects')->whereIn('from_path', [$path, rtrim($path, '/'), $path . '/'])->first();
        if (!$hit) return null;
        DB::table('redirects')->where('id', $hit->id)->increment('hits');
        return redirect($hit->to_path, in_array((int) $hit->status_code, [301, 302, 307, 308]) ? (int) $hit->status_code : 301);
    }

    private function itemList(array $items, string $name): array
    {
        return [
            '@type' => 'ItemList',
            'name'  => $name,
            'itemListElement' => array_map(fn ($it, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $it['name'], 'url' => $it['url']], $items, array_keys($items)),
        ];
    }

    private function relatedBlogs(string $title, array $categories)
    {
        $words = collect(preg_split('/\s+/', Str::lower($title)))->reject(fn ($w) => in_array($w, ['treatment', 'and', 'the', 'facial', 'filler'], true) || strlen($w) < 3);
        $blogs = Blog::latest()->get();
        $scored = $blogs->map(function ($b) use ($words, $categories) {
            $hay = Str::lower($b->title);
            $score = $words->filter(fn ($w) => str_contains($hay, $w))->count() * 3 + (in_array($b->category, $categories, true) ? 1 : 0);
            return ['b' => $b, 's' => $score];
        })->filter(fn ($x) => $x['s'] > 0)->sortByDesc('s');
        return $scored->take(3)->pluck('b')->values();
    }

    private function servicesMentioned(Blog $blog)
    {
        $hay = Str::lower($blog->title . ' ' . strip_tags((string) $blog->content));
        return Catalog::services()
            ->map(fn ($s) => ['s' => $s, 'n' => substr_count($hay, Str::lower($s->title))])
            ->filter(fn ($x) => $x['n'] > 0 && strlen($x['s']->title) > 4)
            ->sortByDesc('n')->take(4)->pluck('s')->values();
    }
}
