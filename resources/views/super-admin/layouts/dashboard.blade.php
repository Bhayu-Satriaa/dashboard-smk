<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Super Admin') – SMK Kaltim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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

    @stack('scripts')
</body>
</html>
