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
        return $next($request);
    }
}
