<?php

namespace Tests\Feature;

use App\Support\LandingPages;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** Pillar landing pages (off by default, admin switch) and the celebrities admin. Rolled back after each test. */
class LandingPagesTest extends TestCase
{
    use DatabaseTransactions;

    private const SLUG = 'hair-restoration-regrowth-mumbai';
    private const KEY  = 'lp-hair-restoration-regrowth-mumbai';

    protected function setUp(): void
    {
        parent::setUp();
        DB::table('site_settings')->where('key', 'like', 'landing_live.%')->delete();
        SiteSettings::flush();
    }

    private function admin(): self
    {
        return $this->withSession(['user' => 'test-admin']);
    }

    public function test_all_five_pages_are_configured_and_off_by_default(): void
    {
        $this->assertCount(5, LandingPages::all());
        foreach (LandingPages::all() as $key => $p) {
            $this->assertFalse(LandingPages::isLive($key));
            $this->get('/' . $p['slug'])->assertNotFound();
        }
        $this->assertStringNotContainsString(self::SLUG, $this->get('/sitemap.xml')->getContent());
    }

    public function test_admin_can_preview_an_off_page_and_it_is_noindex(): void
    {
        $this->admin()->get('/' . self::SLUG)->assertOk()
            ->assertSee('Preview — this page is OFF', false)
            ->assertSee('noindex', false);
    }

    public function test_switching_on_makes_it_public_indexed_and_in_the_sitemap(): void
    {
        $this->post('/admin/landing-pages/' . self::KEY, ['live' => '1'])->assertRedirect('/admin'); // needs login
        $this->assertFalse(LandingPages::isLive(self::KEY));

        $this->admin()->post('/admin/landing-pages/' . self::KEY, ['live' => '1'])->assertRedirect('/admin/landing-pages');
        SiteSettings::flush();
        $this->assertTrue(LandingPages::isLive(self::KEY));
        $this->flushSession(); // visitor from here on

        $html = $this->get('/' . self::SLUG)->assertOk()->assertDontSee('Preview — this page is OFF', false)->getContent();
        $this->assertStringNotContainsString('noindex', $html);
        $this->assertStringContainsString(url(self::SLUG), $this->get('/sitemap.xml')->getContent());

        $this->admin()->post('/admin/landing-pages/' . self::KEY, ['live' => '0']);
        SiteSettings::flush();
        $this->flushSession();
        $this->get('/' . self::SLUG)->assertNotFound();
    }

    public function test_page_shows_the_seo_content_verbatim(): void
    {
        LandingPages::setLive(self::KEY, true);
        SiteSettings::flush();
        $page = LandingPages::find(self::KEY);
        $html = $this->get('/' . self::SLUG)->assertOk()->getContent();

        $this->assertStringContainsString('<title>' . e($page['meta_title']) . '</title>', $html);
        $this->assertStringContainsString(e($page['meta_description']), $html);
        $this->assertStringContainsString(e($page['h1']), $html);
        $this->assertStringContainsString('FAQPage', $html);
        foreach ($page['sections'] as $s) {
            $this->assertStringContainsString(e($s['heading']), $html);
        }
        // the SEO team's **bold** keywords become <strong>
        $this->assertMatchesRegularExpression('/<strong>[^<]+<\/strong>/', $html);
        $this->assertStringNotContainsString('**', strip_tags($html));
        // enquiries go to the landing-page enquiries list
        $this->assertStringContainsString(route('landingpageform.submit'), $html);
    }

    public function test_landing_admin_page_lists_all_pages(): void
    {
        $this->get('/admin/landing-pages')->assertRedirect('/admin');
        $r = $this->admin()->get('/admin/landing-pages')->assertOk();
        foreach (LandingPages::all() as $p) $r->assertSee($p['slug']);
    }

    public function test_celebrity_can_be_added_hidden_and_deleted_from_admin(): void
    {
        if (!function_exists('imagecreatetruecolor')) $this->markTestSkipped('GD not available');
        $this->get('/admin/celebrities')->assertRedirect('/admin');

        $file = UploadedFile::fake()->image('star.jpg', 600, 800);
        $this->admin()->post('/admin/celebrities', ['name' => 'Test Star', 'image' => $file, 'sort_order' => 5, 'is_visible' => '1'])
            ->assertRedirect('/admin/celebrities');
        $row = DB::table('celebrities')->where('name', 'Test Star')->first();
        $this->assertNotNull($row);
        try {
            $this->assertFileExists(public_path($row->image));
            [$w, $h] = getimagesize(public_path($row->image));
            $this->assertSame([600, 800], [$w, $h]);
            $this->get('/')->assertSee('Test Star');

            $this->admin()->post("/admin/celebrities/{$row->id}/toggle");
            $this->get('/')->assertDontSee('Test Star');

            $this->admin()->post("/admin/celebrities/{$row->id}/delete");
            $this->assertNull(DB::table('celebrities')->find($row->id));
        } finally {
            @unlink(public_path($row->image));
        }
    }
}
