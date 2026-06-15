@extends('layouts.dashboard')

@section('title', 'Detail Alumni')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detail Alumni</h1>
        <div class="flex gap-2">
            <a href="{{ route('alumni-bekerja.edit', $item->id) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                Edit
            </a>
            <a href="{{ route('alumni-bekerja.index') }}"
               class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                Kembali
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Nama Alumni</h3>
                <p class="text-base text-gray-900">{{ $item->nama_alumni }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">NISN</h3>
                <p class="text-base text-gray-900">{{ $item->nisn ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Tahun Lulus</h3>
                <p class="text-base text-gray-900">{{ $item->tahun_lulus }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Jenis Kelamin</h3>
                <p class="text-base text-gray-900">{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : ($item->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Status</h3>
                @php
                    $badge = match(true) {
                        str_contains($item->status, 'Bekerja') && str_contains($item->status, 'Studi') => 'bg-indigo-100 text-indigo-800',
                        str_contains($item->status, 'Wirausaha') && str_contains($item->status, 'Studi') => 'bg-pink-100 text-pink-800',
                        $item->status === 'Bekerja' => 'bg-purple-100 text-purple-800',
                        $item->status === 'Melanjutkan Studi' => 'bg-yellow-100 text-yellow-800',
                        $item->status === 'Wirausaha' => 'bg-red-100 text-red-800',
                        $item->status === 'Pengangguran' => 'bg-gray-100 text-gray-800',
                        default => 'bg-gray-100 text-gray-800',
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $badge }}">{{ $item->status }}</span>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Kompetensi Keahlian</h3>
                <p class="text-base text-gray-900">{{ $item->program_keahlian ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Program Keahlian</h3>
                <p class="text-base text-gray-900">{{ $item->program_keahlian ?? '-' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Bidang Keahlian</h3>
                <p class="text-base text-gray-900">{{ $item->bidang_keahlian ?? '-' }}</p>
            </div>
        </div>
    </div>

    @if(in_array($item->status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja']))
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pekerjaan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Nama Perusahaan</h3>
                    <p class="text-base text-gray-900">{{ $item->nama_perusahaan ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Posisi / Jabatan</h3>
                    <p class="text-base text-gray-900">{{ $item->posisi ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Masa Tunggu</h3>
                    <p class="text-base text-gray-900">{{ $item->masa_tunggu_bulan !== null ? $item->masa_tunggu_bulan . ' bulan' : '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Sesuai Keahlian</h3>
                    <p class="text-base text-gray-900">{{ $item->sesuai_keahlian ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Penghasilan ≥ UMP</h3>
                    <p class="text-base text-gray-900">{{ $item->penghasilan_diatas_umr ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Provinsi Kerja</h3>
                    <p class="text-base text-gray-900">{{ $item->provinsi_kerja ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Kota Kerja</h3>
                    <p class="text-base text-gray-900">{{ $item->kota_kerja ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Negara Kerja</h3>
                    <p class="text-base text-gray-900">{{ $item->negara_kerja ?? '-' }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(in_array($item->status, ['Melanjutkan Studi', 'Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha']))
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pendidikan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Nama PT / Universitas</h3>
                    <p class="text-base text-gray-900">{{ $item->nama_pt ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Jurusan / Prodi</h3>
                    <p class="text-base text-gray-900">{{ $item->jurusan ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Keselarasan Studi</h3>
                    <p class="text-base text-gray-900">{{ $item->keselarasan_studi ?? '-' }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(in_array($item->status, ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha']))
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Wirausaha</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Nama Produk Usaha</h3>
                    <p class="text-base text-gray-900">{{ $item->nama_produk_usaha ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Bidang Usaha</h3>
                    <p class="text-base text-gray-900">{{ $item->bidang_usaha ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Jenis Usaha</h3>
                    <p class="text-base text-gray-900">{{ $item->jenis_usaha ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Sesuai Keahlian</h3>
                    <p class="text-base text-gray-900">{{ $item->sesuai_keahlian ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Penghasilan ≥ UMP</h3>
                    <p class="text-base text-gray-900">{{ $item->penghasilan_diatas_umr ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Provinsi Usaha</h3>
                    <p class="text-base text-gray-900">{{ $item->provinsi_usaha ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Kota Usaha</h3>
                    <p class="text-base text-gray-900">{{ $item->kota_usaha ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Negara Usaha</h3>
                    <p class="text-base text-gray-900">{{ $item->negara_usaha ?? '-' }}</p>
                </div>
            </div>
        </div>
    @endif
@endsection
