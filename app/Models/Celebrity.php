<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class Celebrity extends Model
{
    protected $fillable = ['name', 'image', 'sort_order', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean', 'sort_order' => 'integer'];

    /** Visible celebrities in display order; falls back to config/clinic.php until the migration has run. */
    public static function forHomePage(): Collection
    {
        try {
            if (Schema::hasTable('celebrities')) {
                return static::where('is_visible', true)->orderBy('sort_order')->orderBy('id')->get(['name', 'image']);
            }
        } catch (\Throwable $e) {
            // fall through to the config list
        }
        return collect(config('clinic.celebrities', []))->map(fn ($c) => (object) $c);
    }
}
