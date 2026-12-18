<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Support\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        // Satu pintu login: tab "Super admin" di /login.
        return redirect()->route('login', ['mode' => 'superadmin']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Kembali ke halaman asal form (bisa /super-admin/login atau /login?mode=superadmin)
        $tujuan = str_contains((string) url()->previous(), 'mode=superadmin')
            ? route('login', ['mode' => 'superadmin'])
            : route('super-admin.login');

        if (! Turnstile::verify($request)) {
            return redirect()->to($tujuan)->withErrors(['email' => 'Verifikasi captcha gagal. Coba lagi.'])->onlyInput('email');
        }

        if (Auth::guard('super_admin')->attempt([
            'email' => $request->email,
            'password' => $request->password,
            'is_active' => true,
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            Auth::guard('super_admin')->user()->update(['last_login_at' => now()]);

            // Jangan pakai intended(): url.intended bisa milik guard sekolah (mis. /dashboard).
            $request->session()->forget('url.intended');

            return redirect()->route('super-admin.dashboard');
        }

        return redirect()->to($tujuan)->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('super_admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login', ['mode' => 'superadmin']);
    }
}
