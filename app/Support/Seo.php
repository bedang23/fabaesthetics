<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Per-page SEO state: title, description, canonical, robots, social image,
 * breadcrumbs and a JSON-LD @graph. Controllers build one and pass it to the view
 * as $seo; the layout renders it via partials/seo.
 */
class Seo
{
    public string $title;
    public string $description;
    public string $canonical;
    public string $image;
    public string $type = 'website';
    public string $robots = 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    public ?string $imageAlt = null;
    /** True once any Seo object in this request was marked noindex (read by the AddRobotsHeader middleware). */
    public static bool $requestNoindex = false;
    public array $breadcrumbs = [];
    public array $graph = [];
    public ?string $published = null;
    public ?string $modified = null;

    public function __construct(string $title, string $description = '', ?string $canonical = null, ?string $image = null)
    {
        $this->title = self::cleanTitle($title);
        // Hand-written descriptions are kept whole (Google trims at ~160 chars itself); generated ones are cut by the models
        $this->description = self::cleanDescription($description, 300);
        $this->canonical = $canonical ?: url()->current();
        $this->image = $image ? Img::url($image, 1200) : asset(config('clinic.default_og'));
    }

    /**
     * Static pages: admin-editable overrides from the seo_pages table win over the defaults,
     * including the per-page index switch (see SeoPages for each page's default).
     */
    public static function page(string $key, ?string $canonical = null, ?string $image = null, bool $paginated = false): self
    {
        $row = SeoPages::row($key);
        [$title, $description] = SeoPages::defaults($key);
        $seo = new self(
            $row->title ?? $title,
            $row->description ?? $description,
            // A custom canonical only applies to page 1 of a listing; later pages keep their own URL
            (!$paginated && !empty($row->canonical_url)) ? $row->canonical_url : $canonical,
            $row->og_image ?? $image,
        );
        if (!empty($row->og_image_alt)) $seo->imageAlt = $row->og_image_alt;
        if (!SeoPages::indexable($key)) $seo->noindex();
        return $seo;
    }

    /** Services / blogs: share image falls back to the featured image; per-record index switch. */
    public static function record(Service|Blog $r): self
    {
        $seo = new self($r->meta_title, $r->meta_description, $r->canonical_url ?: $r->url, Img::normalize($r->og_image ?? null) ?: $r->image_path);
        $seo->imageAlt = $r->image_alt_text;
        if ($r->noindex) $seo->noindex();
        return $seo;
    }

    public static function cleanTitle(?string $title): string
    {
        $t = trim(html_entity_decode((string) $title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $t = preg_replace('/^\s*(seo\s*title|meta\s*title)\s*:\s*/i', '', $t);
        $t = trim($t, " \t\n\r\0\x0B\"“”'");
        return preg_replace('/\s+/u', ' ', $t);
    }

    public static function cleanDescription(?string $text, int $limit = 160): string
    {
        $t = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $t = preg_replace('/^\s*(seo\s*description|meta\s*description)\s*:\s*/i', '', $t);
        $t = trim($t, " \"“”'");
        return Str::limit($t, $limit, '…');
    }

    public function noindex(): self
    {
        $this->robots = 'noindex, follow';
        self::$requestNoindex = true;
        return $this;
    }

    public function isNoindex(): bool
    {
        return str_starts_with($this->robots, 'noindex') || SiteSettings::siteNoindex();
    }

    /** Robots meta value actually rendered: the site-wide switch overrides everything. */
    public function robotsContent(): string
    {
        return SiteSettings::siteNoindex() ? 'noindex, follow' : $this->robots;
    }

    public function crumbs(array $crumbs): self
    {
        // [['Home', url('/')], ['Treatments', url('services')], ['Hydrafacial']]
        $this->breadcrumbs = $crumbs;
        $items = [];
        foreach ($crumbs as $i => $c) {
            $items[] = array_filter([
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $c[0],
                'item'     => $c[1] ?? $this->canonical,
            ]);
        }
        return $this->add(['@type' => 'BreadcrumbList', '@id' => $this->canonical . '#breadcrumb', 'itemListElement' => $items]);
    }

    public function add(array $node): self
    {
        $this->graph[] = $node;
        return $this;
    }

    public function faqs(array $faqs): self
    {
        $faqs = array_values(array_filter($faqs, fn ($f) => !empty($f['q']) && !empty($f['a'])));
        if (!$faqs) return $this;
        return $this->add([
            '@type' => 'FAQPage',
            '@id'   => $this->canonical . '#faq',
            'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question',
                'name'  => strip_tags($f['q']),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f['a'])],
            ], $faqs),
        ]);
    }

    public function webPage(string $type = 'WebPage', array $extra = []): self
    {
        return $this->add(array_filter([
            '@type'       => $type,
            '@id'         => $this->canonical . '#webpage',
            'url'         => $this->canonical,
            'name'        => $this->title,
            'description' => $this->description,
            'isPartOf'    => ['@id' => self::siteUrl() . '#website'],
            'about'       => ['@id' => self::siteUrl() . '#clinic'],
            'inLanguage'  => 'en-IN',
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $this->image],
            'breadcrumb'  => $this->breadcrumbs ? ['@id' => $this->canonical . '#breadcrumb'] : null,
        ]) + $extra);
    }

    public function videos(array $videos): self
    {
        foreach ($videos as $v) {
            $this->add([
                '@type'        => 'VideoObject',
                '@id'          => 'https://www.youtube.com/watch?v=' . $v['id'],
                'name'         => $v['title'],
                'description'  => $v['description'],
                'thumbnailUrl' => asset('assets/images/videos/' . $v['id'] . '.jpg'),
                'uploadDate'   => $v['date'] . 'T00:00:00+05:30',
                'duration'     => 'PT' . intdiv($v['duration'], 60) . 'M' . ($v['duration'] % 60) . 'S',
                'embedUrl'     => 'https://www.youtube-nocookie.com/embed/' . $v['id'],
                'contentUrl'   => 'https://www.youtube.com/watch?v=' . $v['id'],
                'publisher'    => ['@id' => self::siteUrl() . '#clinic'],
            ]);
        }
        return $this;
    }

    public function service(Service $service, array $content): self
    {
        $this->add(array_filter([
            '@type'       => 'MedicalProcedure',
            '@id'         => $this->canonical . '#procedure',
            'name'        => $service->title,
            'alternateName' => $content['h1'] ?? null,
            'description' => $this->description,
            'url'         => $this->canonical,
            'image'       => $this->image,
            'howPerformed'  => $service->duration ? 'Session duration: ' . $service->duration : null,
            'followup'      => $service->downtime ? 'Downtime: ' . $service->downtime : null,
            'performer'   => ['@id' => self::siteUrl() . '#doctor'],
        ]));
        return $this->add(array_filter([
            '@type'    => 'Service',
            '@id'      => $this->canonical . '#service',
            'name'     => $service->title . ' in Andheri West, Mumbai',
            'serviceType' => $service->title,
            'provider' => ['@id' => self::siteUrl() . '#clinic'],
            'areaServed' => array_map(fn ($a) => ['@type' => 'Place', 'name' => $a . ', Mumbai'], config('clinic.area_served')),
            'url'      => $this->canonical,
            'offers'   => $service->price_from && preg_match('/\d/', $service->price_from) ? [
                '@type' => 'Offer', 'priceCurrency' => 'INR',
                'price' => preg_replace('/[^\d.]/', '', $service->price_from),
                'availability' => 'https://schema.org/InStock',
            ] : null,
        ]));
    }

    public function article(Blog $blog): self
    {
        $this->type = 'article';
        $this->published = optional($blog->created_at)->toAtomString();
        $this->modified = optional($blog->updated_at ?? $blog->created_at)->toAtomString();
        return $this->add(array_filter([
            '@type'         => 'BlogPosting',
            '@id'           => $this->canonical . '#article',
            'headline'      => Str::limit($blog->title, 110, ''),
            'description'   => $this->description,
            'image'         => [$this->image],
            'datePublished' => $this->published,
            'dateModified'  => $this->modified,
            'author'        => ['@type' => 'Person', 'name' => $blog->author, 'url' => url('about'), '@id' => $blog->author === config('clinic.doctor.name') ? self::siteUrl() . '#doctor' : null],
            'reviewedBy'    => $blog->reviewed_by ? ['@type' => 'Person', 'name' => $blog->reviewed_by] : null,
            'publisher'     => ['@id' => self::siteUrl() . '#clinic'],
            'mainEntityOfPage' => ['@id' => $this->canonical . '#webpage'],
            'articleSection'   => Catalog::categoryLabel($blog->category),
            'keywords'      => $blog->focus_keyword,
            'inLanguage'    => 'en-IN',
        ]));
    }

    /** Organisation-level graph present on every page (clinic, doctor, website). */
    public static function baseGraph(): array
    {
        $c = config('clinic');
        $site = self::siteUrl();
        $address = [
            '@type' => 'PostalAddress',
            'streetAddress'   => $c['address']['line1'] . ', ' . $c['address']['line2'],
            'addressLocality' => $c['address']['locality'] . ', ' . $c['address']['city'],
            'addressRegion'   => $c['address']['region'],
            'postalCode'      => $c['address']['postcode'],
            'addressCountry'  => $c['address']['country'],
        ];

        $clinic = array_filter([
            '@type'       => ['MedicalClinic', 'MedicalBusiness'],
            '@id'         => $site . '#clinic',
            'name'        => $c['legal_name'],
            'alternateName' => $c['name'],
            'url'         => $site . '/',
            'logo'        => asset($c['logo']),
            'image'       => [asset($c['doctor']['image']), asset($c['clinic_photos'][0]['image'])],
            'description' => 'Skin, hair and aesthetic clinic in Andheri West, Mumbai led by Dr. Samreen Khan — acne & pigmentation, anti-wrinkle injections & fillers, thread lifts, HIFU, medi-facials, laser hair reduction and hair regrowth treatments.',
            'telephone'   => $c['phone'],
            'email'       => $c['email'],
            'address'     => $address,
            'hasMap'      => $c['map_link'],
            'priceRange'  => '₹₹',
            'currenciesAccepted' => 'INR',
            'medicalSpecialty' => 'Dermatology',
            'areaServed'  => array_map(fn ($a) => ['@type' => 'Place', 'name' => $a], $c['area_served']),
            'founder'     => ['@id' => $site . '#doctor'],
            'employee'    => ['@id' => $site . '#doctor'],
            'sameAs'      => array_values($c['social']),
            'geo'         => $c['geo'] ? ['@type' => 'GeoCoordinates', 'latitude' => $c['geo']['lat'], 'longitude' => $c['geo']['lng']] : null,
            'openingHoursSpecification' => $c['hours'] ? array_map(fn ($h) => [
                '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h['days'], 'opens' => $h['opens'], 'closes' => $h['closes'],
            ], $c['hours']) : null,
            'contactPoint' => ['@type' => 'ContactPoint', 'telephone' => $c['phone'], 'contactType' => 'appointments', 'availableLanguage' => ['English', 'Hindi', 'Marathi']],
        ]);

        return [
            [
                '@type' => 'WebSite',
                '@id'   => $site . '#website',
                'url'   => $site . '/',
                'name'  => $c['name'],
                'alternateName' => $c['legal_name'],
                'publisher' => ['@id' => $site . '#clinic'],
                'inLanguage' => 'en-IN',
            ],
            $clinic,
            [
                '@type' => ['Person', 'Physician'],
                '@id'   => $site . '#doctor',
                'name'  => $c['doctor']['name'],
                'jobTitle' => $c['doctor']['role'],
                'image' => asset($c['doctor']['image']),
                'url'   => url('about'),
                'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => $c['doctor']['alma_mater']],
                'award' => 'Gold Medalist, MUHS',
                'knowsAbout' => $c['doctor']['expertise'],
                'worksFor' => ['@id' => $site . '#clinic'],
                'address'  => $address,
                'telephone' => $c['phone'],
                'medicalSpecialty' => 'Dermatology',
                'sameAs' => array_values($c['social']),
            ],
        ];
    }

    public function jsonLd(): HtmlString
    {
        $graph = ['@context' => 'https://schema.org', '@graph' => array_merge(self::baseGraph(), $this->graph)];
        return new HtmlString('<script type="application/ld+json">' . json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>');
    }

    public static function siteUrl(): string
    {
        return rtrim(url('/'), '/');
    }
}
