<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['npsn' => 'Akun dinonaktifkan.']);
        }

        // Pastikan akun operator punya role dasar (untuk akun baru yang belum di-assign).
        if ($user && method_exists($user, 'hasRole') && ! $user->roles()->exists()) {
            try {
                $user->assignRole('operator_sekolah');
            } catch (\Throwable) {
                // role belum di-seed; biarkan lewat agar halaman tetap bisa dibuka
            }
        }

        return $next($request);
    }
}
