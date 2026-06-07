@extends('layouts.dashboard')

@section('title', 'Preview Import PKL')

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
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Peserta</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kelas</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Konsentrasi</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Industri</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tgl Mulai</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tgl Selesai</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tahun</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($valid as $i => $row)
                        <tr class="bg-green-50/50">
                            <td class="px-4 py-3">{{ $i + 1 }}</td>
                            <td class="px-4 py-3">{{ $row['nama_peserta'] }}</td>
                            <td class="px-4 py-3">{{ $row['kelas'] }}</td>
                            <td class="px-4 py-3">{{ $row['konsentrasi_keahlian'] }}</td>
                            <td class="px-4 py-3">{{ $row['nama_industri'] }}</td>
                            <td class="px-4 py-3">{{ $row['tanggal_mulai'] }}</td>
                            <td class="px-4 py-3">{{ $row['tanggal_selesai'] ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $row['tahun_pelajaran'] }}</td>
                            <td class="px-4 py-3">{{ $row['status'] }}</td>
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
                                {{ $err['data']['nama_peserta'] ?: '(kosong)' }}
                                @if ($err['data']['kelas'])
                                    <br><span class="text-xs text-gray-500">{{ $err['data']['kelas'] }}</span>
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
        <form method="POST" action="{{ route('peserta-pkl.import.store') }}" class="inline">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition">
                Konfirmasi Simpan
            </button>
        </form>
    @endif

    <a href="{{ route('peserta-pkl.import.form') }}"
       class="inline-block ml-3 text-gray-600 hover:text-gray-800 text-sm">
        Ulangi Upload
    </a>
@endsection
