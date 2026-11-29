<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEO + lead-attribution fields for the redesigned frontends (design1 / design2).
 *
 * Every column is nullable (or has a default) and every block is guarded, so the
 * migration is safe to run against the live MySQL database while the current site
 * is still using it — the old code simply ignores the new columns.
 */
return new class extends Migration
{
    public function up(): void
    {
        $contentSeo = function (Blueprint $table, string $tableName) {
            $add = fn (string $col) => !Schema::hasColumn($tableName, $col);

            if ($add('excerpt'))        $table->text('excerpt')->nullable();
            if ($add('focus_keyword'))  $table->string('focus_keyword')->nullable();
            if ($add('image_alt'))      $table->string('image_alt')->nullable();
            if ($add('canonical_url'))  $table->string('canonical_url')->nullable();
            if ($add('noindex'))        $table->boolean('noindex')->default(false);
            if ($add('faqs'))           $table->longText('faqs')->nullable(); // JSON [{q, a}]
        };

        Schema::table('services', function (Blueprint $table) use ($contentSeo) {
            $contentSeo($table, 'services');
            foreach (['price_from', 'duration', 'sessions', 'downtime'] as $col) {
                if (!Schema::hasColumn('services', $col)) $table->string($col)->nullable();
            }
        });

        Schema::table('blogs', function (Blueprint $table) use ($contentSeo) {
            $contentSeo($table, 'blogs');
            if (!Schema::hasColumn('blogs', 'author_name')) $table->string('author_name')->nullable();
            if (!Schema::hasColumn('blogs', 'reviewed_by')) $table->string('reviewed_by')->nullable();
        });

        // Lead attribution: which treatment / page / campaign produced the enquiry
        foreach (['contacts', 'forms'] as $leadTable) {
            Schema::table($leadTable, function (Blueprint $table) use ($leadTable) {
                foreach (['treatment', 'page_url', 'utm_source', 'utm_medium', 'utm_campaign'] as $col) {
                    if (!Schema::hasColumn($leadTable, $col)) $table->string($col, 500)->nullable();
                }
            });
        }

        // Editable meta for static pages (home, about, contact, services, blogs ...)
        if (!Schema::hasTable('seo_pages')) {
            Schema::create('seo_pages', function (Blueprint $table) {
                $table->id();
                $table->string('page_key', 60)->unique();
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->string('og_image')->nullable();
                $table->timestamps();
            });
        }

        // 301 redirects managed from the admin panel
        if (!Schema::hasTable('redirects')) {
            Schema::create('redirects', function (Blueprint $table) {
                $table->id();
                $table->string('from_path', 500)->unique();
                $table->string('to_path', 500);
                $table->unsignedSmallInteger('status_code')->default(301);
                $table->unsignedInteger('hits')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('seo_pages');

        foreach (['contacts', 'forms'] as $leadTable) {
            Schema::table($leadTable, function (Blueprint $table) {
                $table->dropColumn(['treatment', 'page_url', 'utm_source', 'utm_medium', 'utm_campaign']);
            });
        }
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn(['excerpt', 'focus_keyword', 'image_alt', 'canonical_url', 'noindex', 'faqs', 'author_name', 'reviewed_by']);
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['excerpt', 'focus_keyword', 'image_alt', 'canonical_url', 'noindex', 'faqs', 'price_from', 'duration', 'sessions', 'downtime']);
        });
    }
};
