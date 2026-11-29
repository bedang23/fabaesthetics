<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/** One-off: replace plain-text admin passwords with bcrypt hashes (the login keeps working with the same password). */
class HashAdminPasswords extends Command
{
    protected $signature = 'admin:hash-passwords';
    protected $description = 'Hash any admin passwords still stored as plain text';

    public function handle(): int
    {
        $done = 0;
        foreach (DB::table('admin')->get(['id', 'username', 'password']) as $row) {
            if (Admin::isHashed($row->password)) continue;
            DB::table('admin')->where('id', $row->id)->update(['password' => Hash::make((string) $row->password)]);
            $done++;
            $this->line("Hashed password for admin #{$row->id}");
        }
        $this->info($done ? "{$done} password(s) hashed." : 'All admin passwords were already hashed.');
        return self::SUCCESS;
    }
}
