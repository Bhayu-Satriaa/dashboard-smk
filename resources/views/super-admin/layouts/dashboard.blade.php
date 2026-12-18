<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Super Admin') – BKK SMK Kaltim</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="/css/app.css?v=14">
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif; }
    </style>
</head>
<body class="min-h-screen" style="background:#f1f5f9">

    @php
        $saUser = auth()->guard('super_admin')->user();
        $saInitial = strtoupper(mb_substr($saUser->name ?? 'S', 0, 1));
    @endphp

    <header class="fixed top-0 left-0 right-0 z-30 px-3 pt-2 lg:px-4">
        <div class="mx-auto max-w-7xl flex items-center justify-between gap-3 bg-white/95 backdrop-blur border border-slate-200 rounded-2xl shadow-sm px-4 py-3">
            <a href="{{ route('super-admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 text-white grid place-items-center font-extrabold text-sm shadow-md shadow-blue-600/25">SA</span>
                <span class="flex flex-col leading-tight min-w-0">
                    <strong class="text-slate-900 font-extrabold text-[15px] tracking-tight truncate">Super Admin BKK Kaltim</strong>
                    <span class="text-slate-500 text-[11px] truncate">Statistik &amp; laporan seluruh sekolah</span>
                </span>
            </a>
            <div class="flex items-center gap-2">
                <span class="hidden sm:flex items-center gap-2 pl-1 pr-3 py-1 rounded-full border border-slate-200 bg-slate-50">
                    <span class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-600 to-blue-800 text-white grid place-items-center text-xs font-bold">{{ $saInitial }}</span>
                    <span class="text-xs font-semibold text-slate-700 max-w-[180px] truncate" title="{{ $saUser->email ?? '' }}">{{ $saUser->email ?? ($saUser->name ?? 'Admin') }}</span>
                </span>
                <a href="{{ route('super-admin.logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-sa').submit();"
                   class="px-3 py-2 rounded-xl text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition">Keluar</a>
                <form id="logout-sa" method="POST" action="{{ route('super-admin.logout') }}" class="hidden">@csrf</form>
            </div>
        </div>
    </header>

    <main class="pt-20 pb-10 px-3 lg:px-4">
        <div class="mx-auto max-w-7xl">
            @if (session('success'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 shrink-0"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
