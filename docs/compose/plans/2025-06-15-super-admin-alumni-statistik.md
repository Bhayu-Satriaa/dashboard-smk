# Super Admin - Statistik Alumni Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use compose:subagent (recommended) or compose:execute to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a Super Admin role above school accounts with a dashboard to view alumni employment statistics per city/school using Chart.js pie charts.

**Architecture:** New `super_admins` table with separate auth guard (`super_admin`). Super admin login at `/super-admin/login`. Dashboard shows cities → schools → alumni statistics with pie chart. All existing school routes remain untouched.

**Tech Stack:** Laravel 12, Tailwind CSS 4, Alpine.js, Chart.js 4 (CDN)

---

## Task 1: Create SuperAdmin Model & Migration

**Files:**
- Create: `app/Models/SuperAdmin.php`
- Create: `database/migrations/2025_06_15_000001_create_super_admins_table.php`

- [ ] **Step 1: Create migration**

```bash
php artisan make:migration create_super_admins_table
```

- [ ] **Step 2: Write migration content**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('super_admins', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('super_admins');
    }
};
```

- [ ] **Step 3: Create SuperAdmin model**

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class SuperAdmin extends Authenticatable
{
    protected $table = 'super_admins';

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
}
```

- [ ] **Step 4: Run migration**

```bash
php artisan migrate
```

- [ ] **Step 5: Commit**

```bash
git add app/Models/SuperAdmin.php database/migrations/*_create_super_admins_table.php
git commit -m "feat: add SuperAdmin model and migration"
```

---

## Task 2: Configure Auth Guard for Super Admin

**Files:**
- Modify: `config/auth.php`

- [ ] **Step 1: Add super_admin guard and provider**

Add to `guards` array:
```php
'super_admin' => [
    'driver' => 'session',
    'provider' => 'super_admins',
],
```

Add to `providers` array:
```php
'super_admins' => [
    'driver' => 'eloquent',
    'model' => App\Models\SuperAdmin::class,
],
```

- [ ] **Step 2: Commit**

```bash
git add config/auth.php
git commit -m "feat: add super_admin auth guard and provider"
```

---

## Task 3: Create SuperAdmin Auth Middleware

**Files:**
- Create: `app/Http/Middleware/SuperAdminAuth.php`
- Modify: `bootstrap/app.php`

- [ ] **Step 1: Create middleware**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('super_admin')->check()) {
            return redirect()->route('super-admin.login');
        }

        return $next($request);
    }
}
```

- [ ] **Step 2: Register middleware alias in bootstrap/app.php**

Read `bootstrap/app.php` first, then add the middleware alias:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'super_admin' => \App\Http\Middleware\SuperAdminAuth::class,
    ]);
})
```

- [ ] **Step 3: Commit**

```bash
git add app/Http/Middleware/SuperAdminAuth.php bootstrap/app.php
git commit -m "feat: add SuperAdminAuth middleware"
```

---

## Task 4: Create Super Admin Auth Controller

**Files:**
- Create: `app/Http/Controllers/SuperAdmin/AuthController.php`

- [ ] **Step 1: Create controller**

```php
<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('super-admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('super_admin')->attempt([
            'email' => $request->email,
            'password' => $request->password,
            'is_active' => true,
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            Auth::guard('super_admin')->user()->update(['last_login_at' => now()]);

            return redirect()->intended(route('super-admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('super_admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('super-admin.login');
    }
}
```

- [ ] **Step 2: Commit**

```bash
git add app/Http/Controllers/SuperAdmin/AuthController.php
git commit -m "feat: add SuperAdmin AuthController"
```

---

## Task 5: Create Super Admin Dashboard Controller

**Files:**
- Create: `app/Http/Controllers/SuperAdmin/DashboardController.php`

- [ ] **Step 1: Create controller**

```php
<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $kotaFilter = $request->query('kota');

        $daftarKota = Sekolah::distinct()
            ->whereNotNull('KAB_KOTA')
            ->orderBy('KAB_KOTA')
            ->pluck('KAB_KOTA');

        $query = Sekolah::query();

        if ($kotaFilter) {
            $query->where('KAB_KOTA', $kotaFilter);
        }

        $sekolahList = $query->orderBy('NAMA_SEKOLAH')->get();

        return view('super-admin.dashboard', compact('daftarKota', 'sekolahList', 'kotaFilter'));
    }
}
```

- [ ] **Step 2: Commit**

```bash
git add app/Http/Controllers/SuperAdmin/DashboardController.php
git commit -m "feat: add SuperAdmin DashboardController with city filter"
```

---

## Task 6: Create Statistik Alumni Controller

**Files:**
- Create: `app/Http/Controllers/SuperAdmin/StatistikController.php`

- [ ] **Step 1: Create controller**

```php
<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AlumniBekerja;
use App\Models\Sekolah;

class StatistikController extends Controller
{
    public function alumni(string $npsn)
    {
        $sekolah = Sekolah::findOrFail($npsn);

        $tahunList = AlumniBekerja::where('npsn', $npsn)
            ->distinct()
            ->orderBy('tahun_lulus', 'desc')
            ->pluck('tahun_lulus');

        $stats = $this->hitungStatistik($npsn);

        $statsPerTahun = [];
        foreach ($tahunList as $tahun) {
            $statsPerTahun[$tahun] = $this->hitungStatistik($npsn, $tahun);
        }

        return view('super-admin.statistik.alumni', compact('sekolah', 'stats', 'statsPerTahun', 'tahunList'));
    }

    private function hitungStatistik(string $npsn, ?string $tahun = null): array
    {
        $query = AlumniBekerja::where('npsn', $npsn);
        if ($tahun) {
            $query->where('tahun_lulus', $tahun);
        }

        $total = (clone $query)->count();

        if ($total === 0) {
            return [
                'total' => 0,
                'bekerja' => 0,
                'kuliah' => 0,
                'wirausaha' => 0,
                'pengangguran' => 0,
                'persen_bekerja' => 0,
                'persen_kuliah' => 0,
                'persen_wirausaha' => 0,
                'persen_pengangguran' => 0,
            ];
        }

        $bekerja = (clone $query)->whereIn('status', [
            'Bekerja',
            'Melanjutkan Studi sambil Bekerja',
        ])->count();

        $kuliah = (clone $query)->whereIn('status', [
            'Melanjutkan Studi',
            'Melanjutkan Studi sambil Bekerja',
            'Melanjutkan Studi sambil Wirausaha',
        ])->count();

        $wirausaha = (clone $query)->whereIn('status', [
            'Wirausaha',
            'Melanjutkan Studi sambil Wirausaha',
        ])->count();

        $pengangguran = (clone $query)->where('status', 'Pengangguran')->count();

        return [
            'total' => $total,
            'bekerja' => $bekerja,
            'kuliah' => $kuliah,
            'wirausaha' => $wirausaha,
            'pengangguran' => $pengangguran,
            'persen_bekerja' => round($bekerja / $total * 100, 1),
            'persen_kuliah' => round($kuliah / $total * 100, 1),
            'persen_wirausaha' => round($wirausaha / $total * 100, 1),
            'persen_pengangguran' => round($pengangguran / $total * 100, 1),
        ];
    }
}
```

- [ ] **Step 2: Commit**

```bash
git add app/Http/Controllers/SuperAdmin/StatistikController.php
git commit -m "feat: add StatistikController for alumni statistics per school"
```

---

## Task 7: Create Super Admin Routes

**Files:**
- Modify: `routes/web.php`

- [ ] **Step 1: Add super admin routes at the top of web.php (before existing routes)**

```php
use App\Http\Controllers\SuperAdmin\AuthController as SuperAdminAuthController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\StatistikController as SuperAdminStatistikController;

// Super Admin Routes
Route::prefix('super-admin')->name('super-admin.')->group(function () {
    Route::middleware('guest:super_admin')->group(function () {
        Route::get('/login', [SuperAdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [SuperAdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['super_admin'])->group(function () {
        Route::post('/logout', [SuperAdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/statistik/alumni/{npsn}', [SuperAdminStatistikController::class, 'alumni'])->name('statistik.alumni');
    });
});
```

- [ ] **Step 2: Commit**

```bash
git add routes/web.php
git commit -m "feat: add super admin routes"
```

---

## Task 8: Create Super Admin Login View

**Files:**
- Create: `resources/views/super-admin/login.blade.php`

- [ ] **Step 1: Create login view**

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Super Admin – SMK Kaltim</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-md p-8 w-full max-w-md">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Super Admin</h1>
            <p class="text-sm text-gray-500 mt-1">Dashboard BKK Kalimantan Timur</p>
        </div>

        <form method="POST" action="{{ route('super-admin.login.submit') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition font-medium">
                Login
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-gray-700">Login Sekolah</a>
        </div>
    </div>
</body>
</html>
```

- [ ] **Step 2: Commit**

```bash
git add resources/views/super-admin/login.blade.php
git commit -m "feat: add super admin login view"
```

---

## Task 9: Create Super Admin Dashboard View

**Files:**
- Create: `resources/views/super-admin/layouts/dashboard.blade.php`
- Create: `resources/views/super-admin/dashboard.blade.php`

- [ ] **Step 1: Create layout**

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Super Admin') – SMK Kaltim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow-md px-6 py-3 flex items-center justify-between fixed top-0 left-0 right-0 z-20">
        <div class="flex items-center gap-3">
            <a href="{{ route('super-admin.dashboard') }}" class="font-semibold text-gray-800">Super Admin – BKK Kaltim</a>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-500">{{ auth()->guard('super_admin')->user()->name }}</span>
            <form method="POST" action="{{ route('super-admin.logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md text-sm hover:bg-red-600 transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="pt-16 p-6 min-h-screen">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
```

- [ ] **Step 2: Create dashboard view**

```blade
@extends('super-admin.layouts.dashboard')

@section('title', 'Dashboard Super Admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

    {{-- Filter Kota --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Filter Kota/Kabupaten</h2>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('super-admin.dashboard') }}"
               class="px-4 py-2 rounded-md text-sm font-medium transition {{ !$kotaFilter ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua
            </a>
            @foreach ($daftarKota as $kota)
                <a href="{{ route('super-admin.dashboard', ['kota' => $kota]) }}"
                   class="px-4 py-2 rounded-md text-sm font-medium transition {{ $kotaFilter === $kota ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    {{ $kota }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Daftar Sekolah --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">
            Daftar Sekolah {{ $kotaFilter ? '– '.$kotaFilter : '' }}
            <span class="text-sm font-normal text-gray-500">({{ $sekolahList->count() }} sekolah)</span>
        </h2>

        @if ($sekolahList->isEmpty())
            <p class="text-gray-500 text-sm">Tidak ada sekolah ditemukan.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($sekolahList as $sekolah)
                    <a href="{{ route('super-admin.statistik.alumni', $sekolah->NPSN) }}"
                       class="block bg-gray-50 rounded-lg p-4 border border-gray-200 hover:border-blue-400 hover:shadow-md transition">
                        <h3 class="font-semibold text-gray-800">{{ $sekolah->NAMA_SEKOLAH }}</h3>
                        <p class="text-sm text-gray-500 mt-1">NPSN: {{ $sekolah->NPSN }}</p>
                        <p class="text-sm text-gray-500">{{ $sekolah->KAB_KOTA }} · {{ $sekolah->STATUS }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
```

- [ ] **Step 3: Commit**

```bash
git add resources/views/super-admin/layouts/dashboard.blade.php resources/views/super-admin/dashboard.blade.php
git commit -m "feat: add super admin dashboard layout and view"
```

---

## Task 10: Create Statistik Alumni View with Chart.js

**Files:**
- Create: `resources/views/super-admin/statistik/alumni.blade.php`

- [ ] **Step 1: Create statistik alumni view**

```blade
@extends('super-admin.layouts.dashboard')

@section('title', 'Statistik Alumni – '.$sekolah->NAMA_SEKOLAH)

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
        <a href="{{ route('super-admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
        <span>›</span>
        <a href="{{ route('super-admin.dashboard', ['kota' => $sekolah->KAB_KOTA]) }}" class="hover:text-blue-600">{{ $sekolah->KAB_KOTA }}</a>
        <span>›</span>
        <span class="text-gray-800">{{ $sekolah->NAMA_SEKOLAH }}</span>
    </div>

    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $sekolah->NAMA_SEKOLAH }}</h1>
    <p class="text-gray-500 mb-6">NPSN: {{ $sekolah->NPSN }} · {{ $sekolah->KAB_KOTA }} · {{ $sekolah->STATUS }}</p>

    {{-- Summary Cards (Keseluruhan) --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-gray-500">Total Alumni</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-blue-50 rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-blue-600">Bekerja</p>
            <p class="text-2xl font-bold text-blue-700">{{ $stats['persen_bekerja'] }}%</p>
            <p class="text-xs text-blue-500">{{ $stats['bekerja'] }} alumni</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-yellow-600">Kuliah</p>
            <p class="text-2xl font-bold text-yellow-700">{{ $stats['persen_kuliah'] }}%</p>
            <p class="text-xs text-yellow-500">{{ $stats['kuliah'] }} alumni</p>
        </div>
        <div class="bg-red-50 rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-red-600">Wirausaha</p>
            <p class="text-2xl font-bold text-red-700">{{ $stats['persen_wirausaha'] }}%</p>
            <p class="text-xs text-red-500">{{ $stats['wirausaha'] }} alumni</p>
        </div>
        <div class="bg-gray-50 rounded-lg shadow-md p-4 text-center">
            <p class="text-sm text-gray-500">Pengangguran</p>
            <p class="text-2xl font-bold text-gray-700">{{ $stats['persen_pengangguran'] }}%</p>
            <p class="text-xs text-gray-500">{{ $stats['pengangguran'] }} alumni</p>
        </div>
    </div>

    {{-- Chart Keseluruhan --}}
    @if ($stats['total'] > 0)
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Distribusi Alumni – Keseluruhan</h2>
        <div class="flex justify-center">
            <div class="w-80 h-80">
                <canvas id="chartKeseluruhan"></canvas>
            </div>
        </div>
    </div>
    @endif

    {{-- Charts Per Tahun --}}
    @if ($tahunList->isNotEmpty())
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Distribusi Alumni Per Tahun Lulus</h2>

        @foreach ($tahunList as $tahun)
            @php $ts = $statsPerTahun[$tahun]; @endphp
            @if ($ts['total'] > 0)
            <div class="mb-8 border-b pb-6 last:border-b-0">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-medium text-gray-700">Tahun {{ $tahun }}</h3>
                    <span class="text-sm text-gray-500">{{ $ts['total'] }} alumni</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <div class="flex justify-center">
                        <div class="w-64 h-64">
                            <canvas id="chartTahun{{ $tahun }}"></canvas>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                            <span class="text-sm text-gray-600">Bekerja: <strong>{{ $ts['persen_bekerja'] }}%</strong> ({{ $ts['bekerja'] }})</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <span class="text-sm text-gray-600">Kuliah: <strong>{{ $ts['persen_kuliah'] }}%</strong> ({{ $ts['kuliah'] }})</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <span class="text-sm text-gray-600">Wirausaha: <strong>{{ $ts['persen_wirausaha'] }}%</strong> ({{ $ts['wirausaha'] }})</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-gray-400"></div>
                            <span class="text-sm text-gray-600">Pengangguran: <strong>{{ $ts['persen_pengangguran'] }}%</strong> ({{ $ts['pengangguran'] }})</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>
    @endif

    @if ($stats['total'] === 0)
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <p class="text-gray-500">Belum ada data alumni untuk sekolah ini.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    const colors = ['#3B82F6', '#EAB308', '#EF4444', '#9CA3AF'];
    const labels = ['Bekerja', 'Kuliah', 'Wirausaha', 'Pengangguran'];

    function createPieChart(canvasId, data) {
        new Chart(document.getElementById(canvasId), {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 16, usePointStyle: true }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                                return ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    @if ($stats['total'] > 0)
        createPieChart('chartKeseluruhan', [{{ $stats['bekerja'] }}, {{ $stats['kuliah'] }}, {{ $stats['wirausaha'] }}, {{ $stats['pengangguran'] }}]);
    @endif

    @foreach ($tahunList as $tahun)
        @php $ts = $statsPerTahun[$tahun]; @endphp
        @if ($ts['total'] > 0)
            createPieChart('chartTahun{{ $tahun }}', [{{ $ts['bekerja'] }}, {{ $ts['kuliah'] }}, {{ $ts['wirausaha'] }}, {{ $ts['pengangguran'] }}]);
        @endif
    @endforeach
</script>
@endpush
```

- [ ] **Step 2: Commit**

```bash
git add resources/views/super-admin/statistik/alumni.blade.php
git commit -m "feat: add alumni statistics view with Chart.js pie charts"
```

---

## Task 11: Create Super Admin Seeder

**Files:**
- Create: `database/seeders/SuperAdminSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`

- [ ] **Step 1: Create seeder**

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('super_admins')->insertOrIgnore([
            [
                'name' => 'Super Admin',
                'email' => 'admin@bkk-kaltim.go.id',
                'password' => Hash::make('password123'),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->command->info('Super admin berhasil di-seed.');
    }
}
```

- [ ] **Step 2: Add to DatabaseSeeder**

Read `database/seeders/DatabaseSeeder.php`, then add `$this->call(SuperAdminSeeder::class);` as the first call.

- [ ] **Step 3: Run seeder**

```bash
php artisan db:seed --class=SuperAdminSeeder
```

- [ ] **Step 4: Commit**

```bash
git add database/seeders/SuperAdminSeeder.php database/seeders/DatabaseSeeder.php
git commit -m "feat: add SuperAdmin seeder"
```

---

## Task 12: Verification

- [ ] **Step 1: Run migration fresh + seed**

```bash
php artisan migrate:fresh --seed
```

- [ ] **Step 2: Start dev server**

```bash
php artisan serve
```

- [ ] **Step 3: Test super admin login**

1. Buka `http://localhost:8000/super-admin/login`
2. Login dengan `admin@bkk-kaltim.go.id` / `password123`
3. Harus redirect ke dashboard

- [ ] **Step 4: Test city filter**

1. Di dashboard, klik kota "Samarinda"
2. Harus muncul 3 sekolah (SMK Negeri 1/2/3 Samarinda)

- [ ] **Step 5: Test statistik alumni**

1. Klik salah satu sekolah
2. Harus muncul pie chart + summary cards
3. Pastikan persentase total = 100% per kategori (bekerja+kuliah+wirausaha+pengangguran bisa > 100% karena overlap)

- [ ] **Step 6: Test auth protection**

1. Logout dari super admin
2. Coba akses `/super-admin/dashboard` langsung
3. Harus redirect ke login

- [ ] **Step 7: Final commit**

```bash
git add -A
git commit -m "feat: complete super admin with alumni statistics dashboard"
```

---

## Catatan Penting

### Status Alumni Mapping
Karena satu alumni bisa punya status gabungan, perhitungan persentase bisa overlap:

| Status DB | Kategori Hitungan |
|-----------|-------------------|
| Bekerja | Bekerja |
| Melanjutkan Studi sambil Bekerja | Kuliah + Bekerja |
| Melanjutkan Studi sambil Wirausaha | Kuliah + Wirausaha |
| Melanjutkan Studi | Kuliah |
| Wirausaha | Wirausaha |
| Pengangguran | Pengangguran |
| Melakukan kegiatan lainnya | Tidak masuk kategori manapun |

### Default Login Super Admin
- Email: `admin@bkk-kaltim.go.id`
- Password: `password123`

### Dependencies
- Chart.js 4 via CDN (tidak perlu npm install)
- Tidak ada perubahan pada existing routes/models/controllers
