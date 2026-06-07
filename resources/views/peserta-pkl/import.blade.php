@extends('layouts.dashboard')

@section('title', 'Upload Peserta Didik PKL')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Upload Data Peserta Didik PKL via CSV</h1>
    <p class="text-gray-600 mb-6">Import data peserta didik PKL secara massal menggunakan file CSV.</p>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mb-6">
        <h2 class="text-lg font-semibold mb-3">Panduan Format CSV</h2>
        <div class="overflow-x-auto mb-4">
            <table class="w-full text-sm text-left border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 border font-medium text-gray-600">Kolom</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Keterangan</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Wajib</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Format / Aturan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="px-3 py-2 border">nama_peserta</td><td class="px-3 py-2 border">Nama peserta didik</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td><td class="px-3 py-2 border">Teks bebas</td></tr>
                    <tr><td class="px-3 py-2 border">kelas</td><td class="px-3 py-2 border">Kelas peserta</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td><td class="px-3 py-2 border">Contoh: XI, XII</td></tr>
                    <tr><td class="px-3 py-2 border">konsentrasi_keahlian</td><td class="px-3 py-2 border">Jurusan / konsentrasi</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td><td class="px-3 py-2 border">Teks bebas</td></tr>
                    <tr><td class="px-3 py-2 border">nama_industri</td><td class="px-3 py-2 border">Nama industri / tempat PKL</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td><td class="px-3 py-2 border">Teks bebas</td></tr>
                    <tr><td class="px-3 py-2 border">tanggal_mulai</td><td class="px-3 py-2 border">Tanggal mulai PKL</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td><td class="px-3 py-2 border">YYYY-MM-DD (2024-01-15)</td></tr>
                    <tr><td class="px-3 py-2 border">tanggal_selesai</td><td class="px-3 py-2 border">Tanggal selesai PKL</td><td class="px-3 py-2 border text-gray-500">Tidak</td><td class="px-3 py-2 border">YYYY-MM-DD, kosongkan jika belum</td></tr>
                    <tr><td class="px-3 py-2 border">tahun_pelajaran</td><td class="px-3 py-2 border">Tahun pelajaran</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td><td class="px-3 py-2 border">2023 / 2024 / 2025 / 2026</td></tr>
                    <tr><td class="px-3 py-2 border">status</td><td class="px-3 py-2 border">Status PKL</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td><td class="px-3 py-2 border">Belum Mulai / Sedang Berjalan / Selesai</td></tr>
                </tbody>
            </table>
        </div>

        <a href="{{ asset('templates/template_peserta_pkl.csv') }}" download
           class="inline-block bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
            Download Template CSV
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <h2 class="text-lg font-semibold mb-3">Upload File</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $errors->first('file') }}
            </div>
        @endif

        <form method="POST" action="{{ route('peserta-pkl.import.preview') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <input type="file" name="file" accept=".csv"
                       class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <p class="text-xs text-gray-500 mb-4">
                Maksimal 2MB. Simpan file sebagai CSV UTF-8.
            </p>

            <div class="flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Upload & Preview
                </button>
                <a href="{{ route('peserta-pkl.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-sm">Kembali</a>
            </div>
        </form>
    </div>
@endsection
