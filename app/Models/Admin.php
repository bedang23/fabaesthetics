<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Admin extends Model
{
    protected $table = 'admin';
    protected $fillable = [
        'id',
        'username',
        'password',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public static function isHashed(?string $value): bool
    {
        return (bool) preg_match('/^\$(2[aby]|argon2i|argon2id)\$/', (string) $value);
    }

    /**
     * Passwords are stored as bcrypt hashes. A legacy plain-text password (from the old site) still works once:
     * it is checked in constant time and immediately replaced by a hash.
     * Returns [admin attributes] on success, [] on failure (same shape the controller always used).
     */
    public static function doLogin($username, $password)
    {
        $password = (string) $password;
        $admin = self::where('username', (string) $username)->first();
        if (!$admin || $password === '') {
            Hash::check($password, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG'); // same timing as a real check
            return [];
        }

        $stored = (string) $admin->password;
        $ok = self::isHashed($stored) ? Hash::check($password, $stored) : hash_equals($stored, $password);
        if (!$ok) return [];

        if (!self::isHashed($stored) || Hash::needsRehash($stored)) {
            DB::table('admin')->where('id', $admin->id)->update(['password' => Hash::make($password)]);
        }
        return [$admin->toArray()];
    }
}
