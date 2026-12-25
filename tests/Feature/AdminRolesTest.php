<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** The SEO person's login: SEO, landing pages, treatments & blogs only — never patient enquiries. */
class AdminRolesTest extends TestCase
{
    use DatabaseTransactions;

    private function seo(): self
    {
        return $this->withSession(['user' => 'seo-test', 'role' => 'seo']);
    }

    public function test_seo_login_lands_on_the_seo_dashboard(): void
    {
        DB::table('admin')->insert(['username' => 'seo-test', 'password' => Hash::make('Seo-Test-Pass-1'), 'role' => 'seo']);
        $this->post('/admin/login', ['username' => 'seo-test', 'password' => 'Seo-Test-Pass-1'])->assertRedirect('admin/seo');
        $this->assertSame('seo', session('role'));
    }

    public function test_seo_login_can_open_its_sections(): void
    {
        foreach (['/admin/seo', '/admin/seo/redirects', '/admin/landing-pages', '/admin/service/list', '/admin/blog/list', '/admin/account'] as $url) {
            $this->seo()->get($url)->assertOk();
        }
        $html = $this->seo()->get('/admin/seo')->getContent();
        $this->assertStringNotContainsString('Contact Enquiries', $html);
        $this->assertStringNotContainsString('admin/celebrities', $html);
    }

    public function test_seo_login_cannot_see_enquiries_or_delete_content(): void
    {
        foreach (['/admin/dashboard', '/admin/contact', '/admin/enquiryform', '/admin/leads/export?source=forms', '/admin/celebrities'] as $url) {
            $this->seo()->get($url)->assertRedirect('admin/seo');
        }
        $id = DB::table('forms')->insertGetId(['name' => 'Patient', 'email' => '', 'phone' => '9999999999', 'message' => 'm']);
        $this->seo()->post("/admin/leads/forms/$id/delete")->assertRedirect('admin/seo');
        $this->assertNotNull(DB::table('forms')->find($id));

        $svc = DB::table('services')->value('id');
        if ($svc) {
            $this->seo()->post("/admin/service/delete/$svc")->assertRedirect('admin/seo');
            $this->assertNotNull(DB::table('services')->find($svc));
            $this->seo()->get('/admin/service/list')->assertOk()->assertDontSee('title="Delete"', false);
            $this->withSession(['user' => 'test-admin', 'role' => 'admin'])->get('/admin/service/list')->assertSee('title="Delete"', false);
        }
    }

    public function test_full_admin_still_sees_everything(): void
    {
        foreach (['/admin/dashboard', '/admin/contact', '/admin/enquiryform', '/admin/celebrities', '/admin/seo'] as $url) {
            $this->withSession(['user' => 'test-admin', 'role' => 'admin'])->get($url)->assertOk();
        }
        // sessions from before roles existed (no 'role' key) keep full access
        $this->withSession(['user' => 'old-session'])->get('/admin/contact')->assertOk();
    }
}
