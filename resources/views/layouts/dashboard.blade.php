<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') – BKK SMK Kaltim</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap">
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="/css/app.css?v=16">
</head>
<body x-data="{ open: false }">

@php
    $school = auth()->user()->sekolah ?? null;
    $schoolName = $school->NAMA_SEKOLAH ?? 'Sekolah';
    $npsn = auth()->user()->npsn ?? '';
    $initial = (function ($name) {
        $clean = preg_replace('/\b(SMK|SMA|SMKN|SMAN|NEGERI|SWASTA)\b/i', '', $name);
        $words = preg_split('/\s+/', trim($clean), -1, PREG_SPLIT_NO_EMPTY);
        $letters = '';
        $digits = '';
        foreach ($words as $w) {
            $c = mb_substr($w, 0, 1);
            if (ctype_digit($c)) {
                $digits .= $c;
            } else {
                $letters .= $c;
            }
        }
        $initials = mb_substr($letters, 0, 1) . mb_substr($digits, 0, 1);
        return strtoupper($initials !== '' ? $initials : mb_substr($name, 0, 2));
    })($schoolName);

    $groups = [
        [
            'label' => 'Guru & Tenaga Kependidikan',
            'items' => [
                ['label' => 'Data PTK', 'route' => 'dapodik.index', 'params' => ['data-guru'], 'prefix' => 'dapodik.*', 'icon' => 'briefcase'],
                ['label' => 'Guru Magang Industri', 'route' => 'guru-magang.index', 'prefix' => 'guru-magang.*', 'icon' => 'briefcase'],
                ['label' => 'Guru Tamu', 'route' => 'guru-tamu.index', 'prefix' => 'guru-tamu.*', 'icon' => 'users'],
            ],
        ],
        [
            'label' => 'Peserta Didik',
            'items' => [
                ['label' => 'Peserta Didik PKL', 'route' => 'peserta-pkl.index', 'prefix' => 'peserta-pkl.*', 'icon' => 'clipboard'],
                ['label' => 'Peserta Didik Aktif', 'route' => 'peserta-aktif.index', 'prefix' => 'peserta-aktif.*', 'icon' => 'user-check'],
                ['label' => 'Mengulang', 'route' => 'peserta-mengulang.index', 'prefix' => 'peserta-mengulang.*', 'icon' => 'repeat'],
                ['label' => 'Berhenti', 'route' => 'peserta-berhenti.index', 'prefix' => 'peserta-berhenti.*', 'icon' => 'user-x'],
                ['label' => 'Mutasi', 'route' => 'peserta-mutasi.index', 'prefix' => 'peserta-mutasi.*', 'icon' => 'swap'],
                ['label' => 'Prestasi Siswa', 'route' => 'prestasi.index', 'prefix' => 'prestasi.*', 'icon' => 'chart'],
            ],
        ],
        [
            'label' => 'Industri & Kerjasama',
            'items' => [
                ['label' => 'Data Industri', 'route' => 'data-industri.index', 'prefix' => 'data-industri.*', 'icon' => 'building'],
                ['label' => 'MoU Kerjasama', 'route' => 'dapodik.index', 'params' => ['mou-kerjasama'], 'prefix' => 'dapodik.*', 'icon' => 'file'],
                ['label' => 'Unit Produksi & TEFA', 'route' => 'unit-produksi.index', 'prefix' => 'unit-produksi.*', 'icon' => 'factory'],
            ],
        ],
        [
            'label' => 'Lulusan',
            'items' => [
                ['label' => 'Rekap Penelusuran', 'route' => 'penelusuran.index', 'prefix' => 'penelusuran.*', 'icon' => 'chart'],
                ['label' => 'Responden Lulusan', 'route' => 'alumni-bekerja.index', 'prefix' => 'alumni-bekerja.*', 'icon' => 'users'],
            ],
        ],
    ];

    $icon = fn (string $name) => \App\Support\Icons::svg($name);
@endphp

{{-- mobile scrim --}}
<div class="scrim" x-bind:class="{ 'show': open }" x-on:click="open = false"></div>

<aside class="sidebar" x-bind:class="{ 'open': open }">
    <div class="sidebar-brand">
        <span class="brand-mark">BKK</span>
        <span class="brand-text">
            <strong>Dashboard BKK</strong>
            <span>SMK Kaltim</span>
        </span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <p class="nav-section-label">Ringkasan</p>
            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                {!! $icon('grid') !!} Dashboard
            </a>
            <a href="{{ route('upload.index') }}"
               class="nav-item {{ request()->routeIs('upload.*') ? 'active' : '' }}">
                {!! $icon('upload') !!} Upload Data
            </a>
            <a href="{{ route('riwayat-upload.index') }}"
               class="nav-item {{ request()->routeIs('riwayat-upload.*') ? 'active' : '' }}">
                {!! $icon('file') !!} Riwayat Upload
            </a>
        </div>

        @foreach ($groups as $group)
            <div class="nav-section">
                <p class="nav-section-label">{{ $group['label'] }}</p>
                @foreach ($group['items'] as $menu)
                    @php
                        $href = route($menu['route'], $menu['params'] ?? []);
                        $path = ltrim(parse_url($href, PHP_URL_PATH) ?? '', '/');
                        $active = isset($menu['params'])
                            ? request()->is($path, $path . '/*')
                            : request()->routeIs($menu['prefix']);
                    @endphp
                    <a href="{{ $href }}"
                       class="nav-item {{ $active ? 'active' : '' }}">
                        {!! $icon($menu['icon']) !!} {{ $menu['label'] }}
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="sidebar-foot">
        <span class="avatar">{{ $initial }}</span>
        <span class="brand-text" style="flex:1;min-width:0">
            <strong style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $schoolName }}</strong>
            <span>NPSN {{ $npsn }}</span>
        </span>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="icon-btn" title="Keluar" aria-label="Keluar">
                {!! $icon('logout') !!}
            </button>
        </form>
    </div>
</aside>

<header class="topbar">
    <button class="icon-btn sidebar-toggle" x-on:click="open = !open" aria-label="Buka menu">
        {!! $icon('menu') !!}
    </button>
    <div class="topbar-school">
        <strong>{{ $schoolName }}</strong>
        <span>{{ $school->KAB_KOTA ?? 'Kalimantan Timur' }} · NPSN {{ $npsn }}</span>
    </div>
    <span class="topbar-date">
        {{-- ponytail: tanggal pakai Carbon locale id; cukup untuk tampilan topbar --}}
        {{ now()->locale('id')->translatedFormat('l, j F Y') }}
    </span>
    <span class="avatar" title="{{ $schoolName }}" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);color:#fff;border:0;box-shadow:0 4px 10px rgba(37,99,235,.25)">{{ $initial }}</span>
</header>

<main class="content">
    <div class="content-inner">
        @if (session('success'))
            <div class="alert alert-ok">
                {!! $icon('check') !!}
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warn">
                {!! $icon('info') !!}
                <span>{{ session('warning') }}</span>
            </div>
        @endif

        @php($errBag = ($errors ?? null) instanceof \Illuminate\Support\ViewErrorBag ? $errors : null)

        @if ($errBag && $errBag->any())
            <div class="alert alert-error">
                {!! $icon('alert') !!}
                <span>
                    @foreach ($errBag->all() as $error)
                        {{ $error }}@if (!$loop->last)<br>@endif
                    @endforeach
                </span>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<script defer src="/js/alpine.min.js"></script>
@stack('scripts')
</body>
</html>