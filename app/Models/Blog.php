<?php

namespace App\Models;

use App\Models\Concerns\HasSeoContent;
use App\Support\Catalog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasSeoContent;

    protected $table = 'blogs';
    protected $fillable = [
        'title', 'content', 'slug', 'category', 'seo_title', 'seo_description', 'featured_image',
        'excerpt', 'focus_keyword', 'image_alt', 'canonical_url', 'noindex', 'faqs', 'og_image', 'seo_reviewed_at',
        'author_name', 'reviewed_by', 'created_at',
    ];
    protected $casts = ['noindex' => 'boolean', 'seo_reviewed_at' => 'datetime'];

    /**
     * Older posts were saved with titles as slugs ("Acne and Its Aesthetic …").
     * URLs always use the normalised form; the controller 301s the legacy form to it.
     */
    public function getCleanSlugAttribute(): string
    {
        return Str::slug(html_entity_decode((string) $this->slug, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public function getUrlAttribute(): string
    {
        return route('blog.show', ['category' => $this->category, 'slug' => $this->clean_slug]);
    }

    public function getCategoryLabelAttribute(): string
    {
        return Catalog::categoryLabel($this->category);
    }

    public function getCategoryUrlAttribute(): string
    {
        return route('blog.category', ['category' => $this->category]);
    }

    public function getMetaTitleAttribute(): string
    {
        return $this->seoTitleOr($this->title . ' | Fab Aesthetics Blog');
    }

    public function getAuthorAttribute(): string
    {
        return $this->author_name ?: config('clinic.doctor.name');
    }

    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 220));
    }
}
