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
