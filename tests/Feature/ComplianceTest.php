<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Support\Compliance;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** Banned drug brand names (config/compliance.php): rewrite rules and the admin save guard. */
class ComplianceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_rewrite_rules_read_naturally(): void
    {
        $this->assertSame('<p>Anti-wrinkle treatment is safe.</p>', Compliance::rewriteHtml('<p>Botox is safe.</p>'));
        $this->assertSame('<p>We use <strong>anti-wrinkle injections</strong> here.</p>', Compliance::rewriteHtml('<p>We use <strong>Botox&nbsp;injections</strong> here.</p>'));
        $this->assertSame('<h2>Your 24-Hour Anti-Wrinkle Care Guide</h2>', Compliance::rewriteHtml('<h2>Your 24-Hour Botox Care Guide</h2>'));
        $this->assertSame('<p>See <a href="/services/skin-treatment/anti-wrinkle-treatment">this</a> and fine lines.</p>',
            Compliance::rewriteHtml('<p>See <a href="/services/skin-treatment/botox-treatment">this</a> and <a href="https://example.com/botox-guide">fine lines</a>.</p>'));
        $this->assertSame([], Compliance::find(Compliance::rewriteText('Botox, BOTOX, Meso-Botox, Dysport and Xeomin')));
    }

    public function test_admin_cannot_save_banned_words(): void
    {
        $service = Service::first();
        $this->withSession(['user' => 'test-admin'])
            ->post('/admin/service/update/' . $service->id, [
                'id' => $service->id, 'title' => $service->title, 'slug' => $service->slug, 'category' => $service->category,
                'content' => '<p>Try our botox offer</p>', 'indexed' => '1',
            ])->assertSessionHasErrors('compliance');
        $this->assertStringNotContainsStringIgnoringCase('botox', $service->fresh()->content);

        $this->withSession(['user' => 'test-admin'])
            ->post('/admin/seo/pages/home', ['title' => 'Botox clinic in Mumbai', 'indexed' => '1'])
            ->assertSessionHasErrors('compliance');
    }

    public function test_no_page_mentions_banned_terms(): void
    {
        $this->artisan('content:compliance')->assertSuccessful();
    }
}
