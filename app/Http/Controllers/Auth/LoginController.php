<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'npsn' => 'required|string|size:8',
            'password' => 'required|string',
        ]);

        if (! Turnstile::verify($request)) {
            return back()->withErrors(['npsn' => 'Verifikasi captcha gagal. Coba lagi.'])->onlyInput('npsn');
        }

        if (Auth::attempt([
            'npsn' => $request->npsn,
            'password' => $request->password,
            'is_active' => true,
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            Auth::user()->update(['last_login_at' => now()]);

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'npsn' => 'NPSN atau password salah.',
        ])->onlyInput('npsn');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
