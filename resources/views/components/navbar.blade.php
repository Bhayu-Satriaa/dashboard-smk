<nav class="bg-white shadow-md px-6 py-3 flex items-center justify-between">
    <div>
        <span class="font-semibold text-gray-800">
            {{ auth()->user()->sekolah->NAMA_SEKOLAH }}
        </span>
        <span class="text-sm text-gray-500 ml-2">
            {{ auth()->user()->sekolah->KAB_KOTA }}
        </span>
    </div>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md text-sm hover:bg-red-600 transition">
            Logout
        </button>
    </form>
</nav>
