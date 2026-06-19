@extends('layouts.dashboard')

@section('title', 'Upload Data Industri')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Upload Data Industri via CSV</h1>
    <p class="text-gray-600 mb-6">Import data industri secara massal menggunakan file CSV.</p>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mb-6">
        <h2 class="text-lg font-semibold mb-3">Panduan Format CSV</h2>
        <div class="overflow-x-auto mb-4">
            <table class="w-full text-sm text-left border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 border font-medium text-gray-600">Kolom</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Keterangan</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="px-3 py-2 border">nama_industri</td><td class="px-3 py-2 border">Nama industri / perusahaan</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Wajib</span></td></tr>
                    <tr><td class="px-3 py-2 border">bidang_usaha</td><td class="px-3 py-2 border">Bidang usaha industri</td><td class="px-3 py-2 border text-gray-500">Opsional</td></tr>
                    <tr><td class="px-3 py-2 border">alamat_industri</td><td class="px-3 py-2 border">Alamat lengkap industri</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Wajib</span></td></tr>
                    <tr><td class="px-3 py-2 border">kelurahan</td><td class="px-3 py-2 border">Kelurahan / Desa</td><td class="px-3 py-2 border text-gray-500">Opsional</td></tr>
                    <tr><td class="px-3 py-2 border">kab_kota</td><td class="px-3 py-2 border">Kabupaten / Kota</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Wajib</span></td></tr>
                    <tr><td class="px-3 py-2 border">provinsi</td><td class="px-3 py-2 border">Provinsi</td><td class="px-3 py-2 border"><span class="text-red-600 font-medium">Wajib</span></td></tr>
                    <tr><td class="px-3 py-2 border">email_industri</td><td class="px-3 py-2 border">Email industri (jika ada)</td><td class="px-3 py-2 border text-gray-500">Opsional</td></tr>
                    <tr><td class="px-3 py-2 border">no_telepon_industri</td><td class="px-3 py-2 border">Nomor telepon industri (jika ada)</td><td class="px-3 py-2 border text-gray-500">Opsional</td></tr>
                </tbody>
            </table>
        </div>

        <a href="{{ asset('templates/template_data_industri.csv') }}" download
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

        <form method="POST" action="{{ route('data-industri.import.preview') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <input type="file" name="file" accept=".csv"
                       class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <p class="text-xs text-gray-500 mb-4">
                Maksimal 2MB. Pastikan file disimpan dalam format CSV UTF-8.
            </p>

            <div class="flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Upload & Preview
                </button>
                <a href="{{ route('data-industri.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-sm">Kembali</a>
            </div>
        </form>
    </div>
@endsection
