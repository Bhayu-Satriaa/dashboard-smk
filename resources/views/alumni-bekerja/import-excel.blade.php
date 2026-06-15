@extends('layouts.dashboard')

@section('title', 'Import Data Alumni dari Excel')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Upload Data Alumni dari Excel</h2>
            
            <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                <h3 class="text-sm font-semibold text-blue-800 mb-2">Format File Excel:</h3>
                <ul class="text-sm text-blue-700 list-disc list-inside space-y-1">
                    <li>Format file: <strong>.xlsx</strong> (Microsoft Excel)</li>
                    <li>Baris pertama harus berisi header/kolom</li>
                    <li>Data alumni dimulai dari baris kedua</li>
                    <li>Kolom yang wajib diisi: <strong>Nama</strong> (kolom C), <strong>Tahun Lulus</strong> (kolom G), <strong>Status Aktifitas</strong> (kolom U)</li>
                    <li>Sistem akan otomatis membaca kolom lain berdasarkan status alumni</li>
                </ul>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-6">
                <h3 class="text-sm font-semibold text-yellow-800 mb-2">Status Aktifitas Lulusan:</h3>
                <ul class="text-sm text-yellow-700 list-disc list-inside space-y-1">
                    <li><strong>Bekerja</strong> - Alumni yang sudah bekerja</li>
                    <li><strong>Melanjutkan Studi</strong> - Alumni yang melanjutkan kuliah</li>
                    <li><strong>Melanjutkan Studi sambil Bekerja</strong> - Alumni kuliah sambil bekerja</li>
                    <li><strong>Melanjutkan Studi sambil Wirausaha</strong> - Alumni kuliah sambil berwirausaha</li>
                    <li><strong>Wirausaha</strong> - Alumni yang berwirausaha</li>
                    <li><strong>Pengangguran</strong> - Alumni yang belum bekerja</li>
                    <li><strong>Melakukan kegiatan lainnya</strong> - Alumni dengan kegiatan lain</li>
                </ul>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
                    <ul class="text-sm text-red-700 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('alumni-bekerja.import-excel.preview') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Excel (.xlsx)</label>
                    <input type="file" name="file" accept=".xlsx,.xls"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required>
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('alumni-bekerja.index') }}"
                       class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                        &larr; Kembali ke Daftar Alumni
                    </a>
                    <button type="submit"
                            class="bg-green-600 text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-green-700 transition">
                        Upload & Preview
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
