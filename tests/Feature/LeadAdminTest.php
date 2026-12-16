<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Admin enquiry management: dates, statuses, notes, bulk actions, login protection. Rolled back after each test. */
class LeadAdminTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): self
    {
        return $this->withSession(['user' => 'test-admin']);
    }

    public function test_every_admin_page_and_action_requires_login(): void
    {
        foreach (['/admin/dashboard', '/admin/contact', '/admin/enquiryform', '/admin/account', '/admin/service/list', '/admin/blog/list', '/admin/seo', '/admin/leads/export?source=forms'] as $url) {
            $this->get($url)->assertRedirect('/admin');
        }
        $id = DB::table('forms')->insertGetId(['name' => 'X', 'email' => '', 'phone' => '9999999999', 'message' => 'm']);
        $this->post("/admin/leads/forms/$id/delete")->assertRedirect('/admin');
        $this->assertNotNull(DB::table('forms')->find($id));
        // delete is no longer possible through a plain link
        $svc = DB::table('services')->value('id');
        if ($svc) {
            $this->assertContains($this->admin()->get("/admin/service/delete/$svc")->status(), [404, 405]);
            $this->assertNotNull(DB::table('services')->find($svc));
        }
    }

    public function test_new_enquiries_always_get_a_date_and_new_status(): void
    {
        // even a raw insert without timestamps (what the old site did) now gets a date
        $id = DB::table('forms')->insertGetId(['name' => 'Raw', 'email' => '', 'phone' => '9999999999', 'message' => 'm']);
        $row = DB::table('forms')->find($id);
        $this->assertNotNull($row->created_at);
        $this->assertSame('new', $row->status);
    }

    public function test_late_evening_enquiry_shows_on_the_right_indian_date(): void
    {
        DB::table('contacts')->insert(['name' => 'Night Owl', 'email' => '', 'phone' => '9876543299', 'message' => 'x', 'created_at' => '2026-12-10 20:00:00']);
        $this->admin()->get('/admin/contact')->assertOk()->assertSee('11 Dec 2026')->assertSee('1:30 AM');
    }

    public function test_list_shows_date_status_tabs_and_filters(): void
    {
        $a = DB::table('forms')->insertGetId(['name' => 'Alpha Lead', 'email' => '', 'phone' => '9876543210', 'message' => 'hi', 'created_at' => '2026-12-10 10:30:00']);
        $b = DB::table('forms')->insertGetId(['name' => 'Spammy Lead', 'email' => '', 'phone' => '9876543211', 'message' => 'buy', 'status' => 'spam']);

        $this->admin()->get('/admin/enquiryform')->assertOk()
            ->assertSee('10 Dec 2026')->assertSee('4:00 PM') // stored 10:30 UTC = 4:00 PM India time
            ->assertSee('Alpha Lead')->assertDontSee('Spammy Lead')
            ->assertSee('Inbox')->assertSee('Booked');
        $this->admin()->get('/admin/enquiryform?status=spam')->assertOk()->assertSee('Spammy Lead')->assertDontSee('Alpha Lead');
        $this->admin()->get('/admin/contact')->assertOk()->assertSee('Contact enquiries');
    }

    public function test_status_notes_bulk_and_delete(): void
    {
        $id = DB::table('contacts')->insertGetId(['name' => 'Beta', 'email' => 'b@example.com', 'phone' => '9876543212', 'message' => 'hello']);

        $this->admin()->postJson("/admin/leads/contacts/$id", ['status' => 'booked', 'notes' => 'Booked for Sat'])
            ->assertOk()->assertJson(['status' => 'booked', 'label' => 'Booked']);
        $row = DB::table('contacts')->find($id);
        $this->assertSame('booked', $row->status);
        $this->assertSame('Booked for Sat', $row->notes);
        $this->assertNotNull($row->status_changed_at);

        $this->admin()->postJson("/admin/leads/contacts/$id", ['status' => 'bogus'])->assertStatus(422);

        $this->admin()->post('/admin/leads/contacts/bulk', ['ids' => [$id], 'action' => 'spam'])->assertRedirect();
        $this->assertSame('spam', DB::table('contacts')->find($id)->status);

        $this->admin()->postJson("/admin/leads/contacts/$id/delete")->assertOk();
        $this->assertNull(DB::table('contacts')->find($id));
    }

    public function test_dashboard_and_export(): void
    {
        DB::table('forms')->insert(['name' => 'Gamma', 'email' => '', 'phone' => '9876543213', 'message' => 'x']);
        $this->admin()->get('/admin/dashboard')->assertOk()->assertSee('New, awaiting reply')->assertSee('Gamma');
        $this->admin()->get('/admin/leads/export?source=forms&month=all')->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_admin_can_change_password(): void
    {
        DB::table('admin')->insert(['username' => 'pw-test', 'password' => Hash::make('old-password-123'), 'created_at' => now(), 'updated_at' => now()]);
        $s = $this->withSession(['user' => 'pw-test']);

        $s->post('/admin/account', ['current_password' => 'wrong', 'password' => 'new-password-456', 'password_confirmation' => 'new-password-456'])
            ->assertSessionHasErrors('current_password');
        $s->post('/admin/account', ['current_password' => 'old-password-123', 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertSessionHasErrors('password');
        $s->post('/admin/account', ['current_password' => 'old-password-123', 'password' => 'new-password-456', 'password_confirmation' => 'new-password-456'])
            ->assertRedirect('/admin/account');
        $this->assertTrue(Hash::check('new-password-456', DB::table('admin')->where('username', 'pw-test')->value('password')));
    }
}
