<?php

namespace App\Providers;

use App\Database\PiiMySqlConnection;
use App\Database\PiiSqliteConnection;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Connection;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Enkripsi/dekripsi kolom PII transparan di lapisan koneksi DB.
        Connection::resolverFor('sqlite', fn ($conn, $database, $prefix, $config) => new PiiSqliteConnection($conn, $database, $prefix, $config));
        Connection::resolverFor('mysql', fn ($conn, $database, $prefix, $config) => new PiiMySqlConnection($conn, $database, $prefix, $config));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super admin (guard super_admin) selalu lolos semua pengecekan permission.
        \Illuminate\Support\Facades\Gate::before(function ($user, string $ability) {
            if ($user instanceof \App\Models\SuperAdmin) {
                return true;
            }

            return null;
        });

        $proxies = trim((string) config('app.trusted_proxies', ''));
        TrustProxies::at($proxies === '*' ? '*' : array_values(array_filter(array_map('trim', explode(',', $proxies)))));

        // Situs https (APP_URL https) -> cookie sesi selalu Secure.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            config(['session.secure' => true]);
        }

        RateLimiter::for('login', function (Request $request) {
            $pesan = 'Terlalu banyak percobaan login. Coba lagi dalam 1 menit.';
            $akun = Str::lower(trim((string) ($request->input('npsn') ?: $request->input('email'))));

            $balas = function (Request $request) use ($pesan) {
                $isSuper = $request->routeIs('super-admin.*');

                return redirect()
                    ->to($isSuper ? route('login', ['mode' => 'superadmin']) : route('login'))
                    ->withErrors([$isSuper ? 'email' : 'npsn' => $pesan])
                    ->withInput($request->only($isSuper ? 'email' : 'npsn'));
            };

            return [
                Limit::perMinute(10)->by('login-ip:'.$request->ip())->response($balas),
                Limit::perMinute(5)->by('login-akun:'.$akun.'|'.$request->ip())->response($balas),
            ];
        });
    }
}
