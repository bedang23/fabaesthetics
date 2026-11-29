<?php

namespace App\Models\Concerns;

use App\Support\Img;
use App\Support\Seo;
use Illuminate\Support\Str;

/** Shared accessors for services and blogs (image paths, summaries, FAQs, meta). */
trait HasSeoContent
{
    public function getImagePathAttribute(): ?string
    {
        return Img::normalize($this->featured_image);
    }

    public function getImageAltTextAttribute(): string
    {
        return $this->image_alt ?: $this->title . ' at Fab Aesthetics, Andheri West, Mumbai';
    }

    public function getSummaryAttribute(): string
    {
        if ($this->excerpt) return Seo::cleanDescription($this->excerpt, 220);
        // Skip the boilerplate author line many posts open with, so previews start with real content
        $text = preg_replace('/^\s*This article is written by[^.]*\.\s*/i', '', Seo::cleanDescription($this->bodyText(), 1000));
        return Seo::cleanDescription($text, 170);
    }

    /** Content without headings, so summaries start with the first real sentence. */
    protected function bodyText(): string
    {
        $text = preg_replace('#<h[1-6][^>]*>.*?</h[1-6]>#is', ' ', (string) $this->content);
        // Posts written mostly as headings would end up empty — fall back to the full content
        return mb_strlen(trim(strip_tags($text))) > 60 ? $text : (string) $this->content;
    }

    public function getMetaDescriptionAttribute(): string
    {
        return Seo::cleanDescription($this->seo_description ?: ($this->excerpt ?: $this->bodyText()), 160);
    }

    public function getFaqListAttribute(): array
    {
        $list = json_decode((string) $this->faqs, true);
        if (!is_array($list)) return [];
        return array_values(array_filter(array_map(fn ($f) => [
            'q' => trim((string) ($f['q'] ?? '')),
            'a' => trim((string) ($f['a'] ?? '')),
        ], $list), fn ($f) => $f['q'] !== '' && $f['a'] !== ''));
    }

    protected function seoTitleOr(string $fallback): string
    {
        $title = Seo::cleanTitle($this->seo_title);
        return $title !== '' ? $title : $fallback;
    }

    public function getShortTitleAttribute(): string
    {
        return Str::limit($this->title, 70);
    }
}
