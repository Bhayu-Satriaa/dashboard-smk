@extends('layouts.dashboard')

@section('title', 'Preview Import Alumni Bekerja')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Preview Data Import</h1>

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

    @if (count($valid) > 0)
        <div class="bg-white rounded-lg shadow-md overflow-x-auto mb-6">
            <table class="w-full text-sm text-left">
                <thead class="bg-green-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">No</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Alumni</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tahun Lulus</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Perusahaan / PT</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Posisi / Jurusan</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Masa Tunggu</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Sesuai Keahlian</th>
                        <th class="px-4 py-3 font-medium text-gray-600">≥ UMR</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($valid as $i => $row)
                        <tr class="bg-green-50/50">
                            <td class="px-4 py-3">{{ $i + 1 }}</td>
                            <td class="px-4 py-3">{{ $row['nama_alumni'] }}</td>
                            <td class="px-4 py-3">{{ $row['tahun_lulus'] }}</td>
                            <td class="px-4 py-3">{{ ($row['status'] ?? 'bekerja') === 'kuliah' ? ($row['nama_pt'] ?? '-') : ($row['nama_perusahaan'] ?? '-') }}</td>
                            <td class="px-4 py-3">{{ ($row['status'] ?? 'bekerja') === 'kuliah' ? ($row['jurusan'] ?? '-') : ($row['posisi'] ?? '-') }}</td>
                            <td class="px-4 py-3">{{ ucfirst($row['status'] ?? 'bekerja') }}</td>
                            <td class="px-4 py-3">{{ ($row['masa_tunggu_bulan'] ?? '') !== '' ? $row['masa_tunggu_bulan'] . ' bln' : '-' }}</td>
                            <td class="px-4 py-3">{{ !empty($row['sesuai_keahlian']) && $row['sesuai_keahlian'] !== '0' ? 'Ya' : 'Tidak' }}</td>
                            <td class="px-4 py-3">{{ !empty($row['penghasilan_diatas_umr']) && $row['penghasilan_diatas_umr'] !== '0' ? 'Ya' : 'Tidak' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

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
                                {{ $err['data']['nama_alumni'] ?: '(kosong)' }}
                                @if ($err['data']['tahun_lulus'])
                                    <br><span class="text-xs text-gray-500">{{ $err['data']['tahun_lulus'] }} - {{ $err['data']['status'] ?? '-' }}</span>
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

    @if (count($valid) > 0)
        <form method="POST" action="{{ route('alumni-bekerja.import.store') }}" class="inline">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition">
                Konfirmasi Simpan
            </button>
        </form>
    @endif

    <a href="{{ route('alumni-bekerja.import.form') }}"
       class="inline-block ml-3 text-gray-600 hover:text-gray-800 text-sm">
        Ulangi Upload
    </a>
@endsection
