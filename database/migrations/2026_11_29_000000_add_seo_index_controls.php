<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Index controls for the SEO rollout:
 *  - seo_pages: per-page index switch (null = page default), canonical, focus keyword, share-image alt, "SEO done" date
 *  - services / blogs: separate social share image + "SEO done" date
 *  - site_settings: key/value store, used for the site-wide "hide from Google" switch
 *
 * Additive and guarded, like the earlier SEO migration, so it is safe on the live MySQL database.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seo_pages', function (Blueprint $table) {
            $add = fn (string $col) => !Schema::hasColumn('seo_pages', $col);
            if ($add('noindex'))         $table->boolean('noindex')->nullable(); // null → use the page's default
            if ($add('canonical_url'))   $table->string('canonical_url')->nullable();
            if ($add('focus_keyword'))   $table->string('focus_keyword')->nullable();
            if ($add('og_image_alt'))    $table->string('og_image_alt')->nullable();
            if ($add('seo_reviewed_at')) $table->timestamp('seo_reviewed_at')->nullable();
        });

        foreach (['services', 'blogs'] as $t) {
            Schema::table($t, function (Blueprint $table) use ($t) {
                if (!Schema::hasColumn($t, 'og_image'))        $table->string('og_image')->nullable();
                if (!Schema::hasColumn($t, 'seo_reviewed_at')) $table->timestamp('seo_reviewed_at')->nullable();
            });
        }

        if (!Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->string('key', 80)->primary();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        foreach (['services', 'blogs'] as $t) {
            Schema::table($t, fn (Blueprint $table) => $table->dropColumn(['og_image', 'seo_reviewed_at']));
        }
        Schema::table('seo_pages', fn (Blueprint $table) => $table->dropColumn(['noindex', 'canonical_url', 'focus_keyword', 'og_image_alt', 'seo_reviewed_at']));
    }
};
