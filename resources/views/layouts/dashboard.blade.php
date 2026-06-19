<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') – SMK Kaltim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen" x-data="{ sidebarOpen: false }">

    {{-- Navbar --}}
    <nav class="bg-white shadow-md px-6 py-3 flex items-center justify-between fixed top-0 left-0 right-0 z-20">
        <div class="flex items-center gap-3">
            <button @@click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <span class="font-semibold text-gray-800">{{ auth()->user()->sekolah->NAMA_SEKOLAH }}</span>
            <span class="text-sm text-gray-500 hidden sm:inline">{{ auth()->user()->sekolah->KAB_KOTA }}</span>
        </div>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md text-sm hover:bg-red-600 transition">
                Logout
            </button>
        </form>
    </nav>

    {{-- Overlay mobile --}}
    <div x-show="sidebarOpen" @@click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-10 lg:hidden"></div>

    {{-- Sidebar --}}
    @php
        $groups = [
            [
                'label' => 'Guru & Industri',
                'routes' => ['guru-magang.*', 'guru-tamu.*', 'data-industri.*'],
                'items' => [
                    ['label' => 'Guru Magang Industri', 'route' => 'guru-magang.index', 'prefix' => 'guru-magang.*'],
                    ['label' => 'Guru Tamu', 'route' => 'guru-tamu.index', 'prefix' => 'guru-tamu.*'],
                    ['label' => 'Data Industri', 'route' => 'data-industri.index', 'prefix' => 'data-industri.*'],
                ],
            ],
            [
                'label' => 'Peserta Didik',
                'routes' => ['peserta-pkl.*', 'peserta-aktif.*', 'peserta-mengulang.*', 'peserta-berhenti.*', 'peserta-keseluruhan.*'],
                'items' => [
                    ['label' => 'Peserta Didik PKL', 'route' => 'peserta-pkl.index', 'prefix' => 'peserta-pkl.*'],
                    ['label' => 'Peserta Didik Aktif', 'route' => 'peserta-aktif.index', 'prefix' => 'peserta-aktif.*'],
                    ['label' => 'Peserta Didik Mengulang', 'route' => 'peserta-mengulang.index', 'prefix' => 'peserta-mengulang.*'],
                    ['label' => 'Peserta Didik Berhenti', 'route' => 'peserta-berhenti.index', 'prefix' => 'peserta-berhenti.*'],
                    ['label' => 'Keseluruhan Peserta Didik', 'route' => 'peserta-keseluruhan.index', 'prefix' => 'peserta-keseluruhan.*'],
                ],
            ],
        ];
        $directMenus = [
            ['label' => 'Data Penelusuran Lulusan', 'route' => 'alumni-bekerja.index', 'prefix' => 'alumni-bekerja.*'],
        ];
    @endphp

    <aside class="fixed top-16 left-0 z-10 h-[calc(100vh-4rem)] w-64 bg-white shadow-lg transform -translate-x-full lg:translate-x-0 transition-transform duration-200 overflow-y-auto"
           :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }">

        <div class="px-4 py-2 border-b sm:hidden">
            <span class="text-sm text-gray-500">{{ auth()->user()->sekolah->KAB_KOTA }}</span>
        </div>

        <nav class="px-3 py-4 space-y-1">
            @foreach ($groups as $group)
                @php
                    $groupActive = request()->routeIs($group['routes']);
                @endphp
                <div x-data="{ open: {{ $groupActive ? 'true' : 'false' }} }" class="space-y-1">
                    <button @@click="open = !open"
                            class="flex items-center justify-between w-full px-3 py-2 rounded-md text-sm font-medium transition
                                   {{ $groupActive ? 'text-blue-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            {{ $group['label'] }}
                        </span>
                        <svg class="w-4 h-4 transition-transform duration-200"
                             :class="{ 'rotate-90': open }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <div x-show="open" @@click.outside="open = false" class="space-y-1">
                        @foreach ($group['items'] as $menu)
                            @php
                                $active = request()->routeIs($menu['prefix']);
                            @endphp
                            <a href="{{ route($menu['route']) }}"
                               @@click="sidebarOpen = false"
                               class="flex items-center gap-3 px-3 py-2 pl-10 rounded-md text-sm font-medium transition
                                      {{ $active ? 'bg-blue-100 text-blue-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-800' }}">
                                {{ $menu['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Direct menus (no dropdown) --}}
            @foreach ($directMenus as $menu)
                @php
                    $active = request()->routeIs($menu['prefix']);
                @endphp
                <a href="{{ route($menu['route']) }}"
                   @@click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition
                          {{ $active ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    {{ $menu['label'] }}
                </a>
            @endforeach
        </nav>
    </aside>

    {{-- Main Content --}}
    <main class="pt-16 lg:ml-64 p-6 min-h-screen">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
