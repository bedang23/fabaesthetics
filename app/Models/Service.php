<?php

namespace App\Models;

use App\Models\Concerns\HasSeoContent;
use App\Support\Catalog;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasSeoContent;

    protected $table = 'services';
    protected $fillable = [
        'title', 'content', 'slug', 'category', 'seo_title', 'seo_description', 'featured_image',
        'excerpt', 'focus_keyword', 'image_alt', 'canonical_url', 'noindex', 'faqs', 'og_image', 'seo_reviewed_at',
        'price_from', 'duration', 'sessions', 'downtime',
    ];
    protected $casts = ['noindex' => 'boolean', 'seo_reviewed_at' => 'datetime'];

    public function getUrlAttribute(): string
    {
        return route('service.show', ['category' => $this->category, 'slug' => $this->slug]);
    }

    public function getGroupAttribute(): ?array
    {
        return Catalog::group(Catalog::groupKeyFor($this));
    }

    public function getMetaTitleAttribute(): string
    {
        return $this->seoTitleOr($this->title . ' in Andheri West, Mumbai | Fab Aesthetics');
    }

    public function getGlanceAttribute(): array
    {
        return array_filter([
            'Starting from' => $this->price_from,
            'Session time'  => $this->duration,
            'Sessions'      => $this->sessions,
            'Downtime'      => $this->downtime,
        ]);
    }
}
