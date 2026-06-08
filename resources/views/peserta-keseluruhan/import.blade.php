@extends('layouts.dashboard')

@section('title', 'Upload Jumlah Keseluruhan Peserta Didik')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Upload Jumlah Keseluruhan Peserta Didik via CSV</h1>
    <p class="text-gray-600 mb-6">Import jumlah keseluruhan peserta didik per kelas per tahun ajaran menggunakan file CSV.</p>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mb-6">
        <h2 class="text-lg font-semibold mb-3">Panduan Format CSV</h2>
        <div class="overflow-x-auto mb-4">
            <table class="w-full text-sm text-left border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 border font-medium text-gray-600">Kolom</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Wajib</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Format</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-3 py-2 border">tahun_ajaran</td>
                        <td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td>
                        <td class="px-3 py-2 border">YYYY/YYYY (contoh: 2024/2025)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">jumlah_kelas_x</td>
                        <td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td>
                        <td class="px-3 py-2 border">Angka bulat</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">jumlah_kelas_xi</td>
                        <td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td>
                        <td class="px-3 py-2 border">Angka bulat</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">jumlah_kelas_xii</td>
                        <td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td>
                        <td class="px-3 py-2 border">Angka bulat</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <a href="{{ asset('templates/template_peserta_keseluruhan.csv') }}" download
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

        <form method="POST" action="{{ route('peserta-keseluruhan.import.preview') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <input type="file" name="file" accept=".csv"
                       class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <p class="text-xs text-gray-500 mb-4">
                Maksimal 2MB. Simpan file sebagai CSV UTF-8.
            </p>

            <p class="text-xs text-yellow-700 bg-yellow-50 border border-yellow-300 rounded px-3 py-2 mb-4">
                Satu baris = satu tahun ajaran. Jika tahun ajaran sudah ada, baris akan ditolak.
            </p>

            <div class="flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Upload & Preview
                </button>
                <a href="{{ route('peserta-keseluruhan.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-sm">Kembali</a>
            </div>
        </form>
    </div>
@endsection
