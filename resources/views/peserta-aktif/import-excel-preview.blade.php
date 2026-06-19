@extends('layouts.dashboard')

@section('title', 'Preview Import Peserta Didik Aktif')

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-800">Preview Data Import</h2>
        <p class="text-sm text-gray-600 mt-1">
            Total: <strong>{{ count($validRows) }}</strong> data valid
            @if(count($errorRows) > 0)
                , <strong class="text-red-600">{{ count($errorRows) }}</strong> data error
            @endif
        </p>
    </div>

    @if(count($errorRows) > 0)
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <h3 class="font-medium text-red-800 mb-2">Data dengan Error:</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left">
                            <th class="px-2 py-1">Baris</th>
                            <th class="px-2 py-1">Data</th>
                            <th class="px-2 py-1">Error</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($errorRows as $error)
                            <tr class="border-t border-red-200">
                                <td class="px-2 py-1">{{ $error['row'] }}</td>
                                <td class="px-2 py-1">
                                    Nama: {{ $error['data']['nama'] ?? '-' }}, 
                                    NISN: {{ $error['data']['nisn'] ?? '-' }}
                                </td>
                                <td class="px-2 py-1 text-red-600">
                                    {{ implode(', ', $error['errors']) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if(count($validRows) > 0)
        <div class="bg-white rounded-lg shadow-md overflow-x-auto mb-6">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-3 py-3 font-medium text-gray-600">No</th>
                        <th class="px-3 py-3 font-medium text-gray-600">NISN</th>
                        <th class="px-3 py-3 font-medium text-gray-600">NIPD</th>
                        <th class="px-3 py-3 font-medium text-gray-600">Nama</th>
                        <th class="px-3 py-3 font-medium text-gray-600">JK</th>
                        <th class="px-3 py-3 font-medium text-gray-600">TTL</th>
                        <th class="px-3 py-3 font-medium text-gray-600">Agama</th>
                        <th class="px-3 py-3 font-medium text-gray-600">Kelas</th>
                        <th class="px-3 py-3 font-medium text-gray-600">Konsentrasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($validRows as $idx => $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">{{ $idx + 1 }}</td>
                            <td class="px-3 py-3">{{ $row['nisn'] }}</td>
                            <td class="px-3 py-3">{{ $row['nipd'] ?? '-' }}</td>
                            <td class="px-3 py-3 font-medium">{{ $row['nama'] }}</td>
                            <td class="px-3 py-3">{{ $row['jk'] ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $row['tempat_lahir'] ?? '-' }}, {{ $row['tanggal_lahir'] ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $row['agama'] ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $row['kelas'] }}</td>
                            <td class="px-3 py-3">{{ $row['konsentrasi_keahlian'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('peserta-aktif.import-excel.form') }}"
               class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                Upload Ulang
            </a>
            <form method="POST" action="{{ route('peserta-aktif.import-excel.store') }}">
                @csrf
                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition"
                        onclick="return confirm('Import {{ count($validRows) }} data? Data lama akan dihapus.')">
                    Import {{ count($validRows) }} Data
                </button>
            </form>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
            <p class="text-yellow-800">Tidak ada data valid untuk diimport.</p>
            <a href="{{ route('peserta-aktif.import-excel.form') }}"
               class="text-blue-600 hover:underline text-sm mt-2 inline-block">
                Upload ulang
            </a>
        </div>
    @endif
@endsection
