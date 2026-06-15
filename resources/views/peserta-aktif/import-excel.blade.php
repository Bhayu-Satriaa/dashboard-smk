@extends('layouts.dashboard')

@section('title', 'Import Peserta Didik Aktif dari Excel Dapodik')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Upload File Excel Dapodik</h2>
            
            <p class="text-gray-600 mb-6">
                Upload file "Daftar Peserta Didik" yang diunduh dari aplikasi Dapodik. 
                Format file harus .xlsx atau .xls.
            </p>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('peserta-aktif.import-excel.preview') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">File Excel Dapodik</label>
                    <input type="file" name="file" accept=".xlsx,.xls"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                    <p class="text-xs text-gray-500 mt-1">Format: .xlsx atau .xls, maksimal 10MB</p>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('peserta-aktif.index') }}"
                       class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                        Upload & Preview
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
            <h3 class="font-medium text-blue-800 mb-2">Cara Mendapatkan File Excel Dapodik:</h3>
            <ol class="text-sm text-blue-700 list-decimal list-inside space-y-1">
                <li>Buka aplikasi Dapodik</li>
                <li>Masuk ke menu <strong>Peserta Didik</strong></li>
                <li>Klik tombol <strong>Unduh</strong> atau <strong>Download</strong></li>
                <li>Pilih format <strong>Excel (.xlsx)</strong></li>
                <li>Upload file yang sudah diunduh ke sini</li>
            </ol>
        </div>
    </div>
@endsection
