<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Every admin page and action requires a logged-in admin (session 'user', set by AdminController::doLogin).
 * Controllers also check this themselves; the middleware makes sure a new route can't be left open by mistake.
 */
class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('user')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your session has expired. Please log in again.'], 401);
            }
            return redirect('/admin');
        }
        // limited logins (e.g. the SEO person) only reach their own sections
        if (!\App\Support\AdminRole::allows($request->path())) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your login does not have access to this.'], 403);
            }
            return redirect(\App\Support\AdminRole::home())->with('error', 'Your login does not have access to that page.');
        }
        return $next($request);
    }
}
