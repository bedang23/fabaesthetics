<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPasswordTest extends TestCase
{
    use DatabaseTransactions;

    private function makeAdmin(string $password): int
    {
        return DB::table('admin')->insertGetId(['username' => 'pw-test-' . uniqid(), 'password' => $password, 'created_at' => now(), 'updated_at' => now()]);
    }

    public function test_legacy_plain_text_password_logs_in_once_and_is_upgraded_to_a_hash(): void
    {
        $id = $this->makeAdmin('Secret#123');
        $user = DB::table('admin')->find($id)->username;

        $this->assertSame([], Admin::doLogin($user, 'wrong'));
        $this->assertNotEmpty(Admin::doLogin($user, 'Secret#123'));
        $stored = DB::table('admin')->find($id)->password;
        $this->assertTrue(Admin::isHashed($stored));
        $this->assertTrue(Hash::check('Secret#123', $stored));
        $this->assertNotEmpty(Admin::doLogin($user, 'Secret#123'));   // still works with the hash
        $this->assertSame([], Admin::doLogin($user, $stored));         // the hash itself is not a password
    }

    public function test_command_hashes_all_plain_passwords_and_login_still_works(): void
    {
        $id = $this->makeAdmin('Another#456');
        $this->artisan('admin:hash-passwords')->assertSuccessful();
        $this->assertSame(0, DB::table('admin')->get()->filter(fn ($r) => !Admin::isHashed($r->password))->count());

        $user = DB::table('admin')->find($id)->username;
        $this->post('/admin/login', ['username' => $user, 'password' => 'Another#456'])->assertRedirect('/admin/dashboard');
        $this->assertSame([], Admin::doLogin('nobody-' . uniqid(), 'x'));
    }
}
