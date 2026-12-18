<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $guard = Auth::guard('super_admin');

        if (! $guard->check()) {
            return redirect()->route('super-admin.login');
        }

        if (! $guard->user()->is_active) {
            $guard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('super-admin.login')->withErrors(['email' => 'Akun dinonaktifkan.']);
        }

        return $next($request);
    }
}
