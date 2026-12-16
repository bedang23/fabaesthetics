<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/** Logged-in admin changes their own password. */
class AccountController extends Controller
{
    public function show()
    {
        return view('admin.account', ['username' => session('user')]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:10', 'max:200', 'confirmed', 'different:current_password'],
        ], [
            'password.min'       => 'The new password must be at least 10 characters.',
            'password.confirmed' => 'The two new passwords do not match.',
            'password.different' => 'The new password must be different from the current one.',
        ]);

        $username = (string) session('user');
        if (empty(Admin::doLogin($username, $request->input('current_password')))) {
            return back()->withErrors(['current_password' => 'The current password is not correct.']);
        }
        DB::table('admin')->where('username', $username)->update([
            'password'   => Hash::make($request->input('password')),
            'updated_at' => now(),
        ]);
        $request->session()->regenerate();

        return redirect('admin/account')->with('msg', 'Password changed. Use the new password next time you log in.');
    }
}
