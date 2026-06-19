@extends('layouts.dashboard')

@section('title', 'Preview Import')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Preview Data Import</h1>

    {{-- Bagian 1: Ringkasan --}}
    <div class="flex items-center gap-3 mb-6">
        <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-md font-medium">
            {{ count($valid) }} baris siap diimport
        </span>
        @if (count($errors) > 0)
            <span class="inline-block bg-red-100 text-red-800 px-4 py-2 rounded-md font-medium">
                {{ count($errors) }} baris gagal
            </span>
        @endif
    </div>

    {{-- Bagian 2: Tabel Data Valid --}}
    @if (count($valid) > 0)
        <div class="bg-white rounded-lg shadow-md overflow-x-auto mb-6">
            <table class="w-full text-sm text-left">
                <thead class="bg-green-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">No</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Industri</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Bidang Usaha</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Alamat</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kelurahan</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kab/Kota</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Email</th>
                        <th class="px-4 py-3 font-medium text-gray-600">No Telepon</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($valid as $i => $row)
                        <tr class="bg-green-50/50">
                            <td class="px-4 py-3">{{ $i + 1 }}</td>
                            <td class="px-4 py-3">{{ $row['nama_industri'] }}</td>
                            <td class="px-4 py-3">{{ $row['bidang_usaha'] ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $row['alamat_industri'] }}</td>
                            <td class="px-4 py-3">{{ $row['kelurahan'] ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $row['kab_kota'] }}</td>
                            <td class="px-4 py-3">{{ $row['email_industri'] ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $row['no_telepon_industri'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- Bagian 3: Tabel Baris Gagal --}}
    @if (count($errors) > 0)
        <div class="bg-white rounded-lg shadow-md overflow-x-auto mb-6">
            <table class="w-full text-sm text-left">
                <thead class="bg-red-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">No Baris</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Data</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Alasan Gagal</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($errors as $err)
                        <tr class="bg-red-50/50">
                            <td class="px-4 py-3">{{ $err['row'] }}</td>
                            <td class="px-4 py-3">
                                {{ $err['data']['nama_industri'] ?: '(kosong)' }}
                                @if ($err['data']['alamat_industri'])
                                    <br><span class="text-xs text-gray-500">{{ $err['data']['alamat_industri'] }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <ul class="list-disc list-inside text-red-700">
                                    @foreach ($err['errors'] as $field => $msg)
                                        <li><strong>{{ $field }}</strong>: {{ $msg }}</li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- Bagian 4: Tombol Aksi --}}
    @if (count($valid) > 0)
        <form method="POST" action="{{ route('data-industri.import.store') }}" class="inline">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition">
                Konfirmasi Simpan
            </button>
        </form>
    @endif

    <a href="{{ route('data-industri.import.form') }}"
       class="inline-block ml-3 text-gray-600 hover:text-gray-800 text-sm">
        Ulangi Upload
    </a>
@endsection
