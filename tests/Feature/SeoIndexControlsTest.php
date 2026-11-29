<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Service;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** SEO index controls: per-page switches, site-wide switch, sitemap, admin screens. Runs inside a rolled-back transaction. */
class SeoIndexControlsTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): self
    {
        return $this->withSession(['user' => 'test-admin']);
    }

    private function robots(string $url): string
    {
        preg_match('/<meta name="robots" content="([^"]*)"/', $this->get($url)->getContent(), $m);
        return $m[1] ?? '';
    }

    public function test_defaults_keep_existing_pages_indexed_and_new_pages_hidden(): void
    {
        $this->assertStringStartsWith('index', $this->robots('/'));
        $this->assertStringStartsWith('index', $this->robots('/about'));
        $this->get('/services/anti-ageing-injectables')->assertHeader('X-Robots-Tag', 'noindex, follow');
        $this->get('/')->assertHeaderMissing('X-Robots-Tag');
        $this->get('/admin')->assertHeader('X-Robots-Tag', 'noindex, follow');

        $sitemap = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('/about</loc>', $sitemap);
        $this->assertStringNotContainsString('/services/anti-ageing-injectables</loc>', $sitemap);
    }

    public function test_admin_can_edit_a_static_page_and_flip_its_index_switch(): void
    {
        $this->admin()->post('/admin/seo/pages/group-anti-ageing-injectables', [
            'title' => 'Anti-Wrinkle & Fillers in Andheri West | Fab Aesthetics',
            'description' => 'Custom description for the anti-ageing hub.',
            'focus_keyword' => 'anti-wrinkle injections andheri',
            'canonical_url' => '',
            'indexed' => '1',
            'seo_done' => '1',
        ])->assertRedirect('/admin/seo/pages/group-anti-ageing-injectables');

        $html = $this->get('/services/anti-ageing-injectables')->assertHeaderMissing('X-Robots-Tag')->getContent();
        $this->assertStringContainsString('<title>Anti-Wrinkle &amp; Fillers in Andheri West | Fab Aesthetics</title>', $html);
        $this->assertStringContainsString('Custom description for the anti-ageing hub.', $html);
        $this->assertStringContainsString('/services/anti-ageing-injectables</loc>', $this->get('/sitemap.xml')->getContent());

        // Hide the home page from the dashboard switch
        $this->admin()->postJson('/admin/seo/toggle', ['type' => 'page', 'id' => 'home', 'indexed' => 0])->assertJson(['ok' => true, 'indexed' => false]);
        $this->assertSame('noindex, follow', $this->robots('/'));
        $this->assertStringNotContainsString('<loc>' . url('/') . '</loc>', $this->get('/sitemap.xml')->getContent());
    }

    public function test_service_and_blog_toggles(): void
    {
        $service = Service::first();
        $blog = Blog::first();
        $this->admin()->postJson('/admin/seo/toggle', ['type' => 'service', 'id' => $service->id, 'indexed' => 0])->assertOk();
        $this->admin()->postJson('/admin/seo/toggle', ['type' => 'blog', 'id' => $blog->id, 'indexed' => 0])->assertOk();
        $this->assertTrue($service->fresh()->noindex);
        $this->assertSame('noindex, follow', $this->robots(parse_url($service->url, PHP_URL_PATH)));
        $this->assertSame('noindex, follow', $this->robots(parse_url($blog->fresh()->url, PHP_URL_PATH)));
        $this->assertStringNotContainsString('<loc>' . $service->url . '</loc>', $this->get('/sitemap.xml')->getContent());
    }

    public function test_site_wide_switch_needs_confirmation_and_hides_everything(): void
    {
        $this->admin()->post('/admin/seo/site-index', ['hide' => 1, 'confirm' => 'nope'])->assertSessionHas('error');
        $this->assertFalse(SiteSettings::siteNoindex());

        $this->admin()->post('/admin/seo/site-index', ['hide' => 1, 'confirm' => 'hide']);
        $this->assertTrue(SiteSettings::siteNoindex());
        $this->assertSame('noindex, follow', $this->robots('/'));
        $this->get('/about')->assertHeader('X-Robots-Tag', 'noindex, follow');
        $this->assertStringNotContainsString('<loc>', $this->get('/sitemap.xml')->getContent());
        $this->admin()->get('/admin/seo')->assertSee('The whole website is hidden from Google');

        $this->admin()->post('/admin/seo/site-index', ['hide' => 0]);
        $this->assertFalse(SiteSettings::siteNoindex());
        $this->assertStringStartsWith('index', $this->robots('/'));
    }

    public function test_admin_screens_render_and_require_login(): void
    {
        $this->get('/admin/seo')->assertSee('login', false);
        $this->admin()->get('/admin/seo')->assertOk()->assertSee('SEO Dashboard')->assertSee('Treatment groups');
        $this->admin()->get('/admin/seo/pages/home')->assertOk()->assertSee('Show in Google');
        $this->admin()->get('/admin/seo/pages/nope')->assertNotFound();
        $this->admin()->get('/admin/seo/pages')->assertRedirect('/admin/seo');
        $this->admin()->get('/admin/service/edit/' . Service::first()->id)->assertOk()->assertSee('Social Share Image');
        $this->admin()->get('/admin/blog/create')->assertOk()->assertSee('New pages start hidden');
    }
}
