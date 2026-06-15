@extends('layouts.dashboard')

@section('title', 'Preview Import Data Alumni')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Preview Data Alumni dari Excel</h2>
        <p class="text-sm text-gray-600 mt-1">Periksa data sebelum menyimpan ke database.</p>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <p class="text-sm font-medium text-green-700">Data Valid</p>
            <p class="text-2xl font-bold text-green-800">{{ count($validRows) }}</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <p class="text-sm font-medium text-red-700">Data Error</p>
            <p class="text-2xl font-bold text-red-800">{{ count($errorRows) }}</p>
        </div>
    </div>

    {{-- Error Rows --}}
    @if(count($errorRows) > 0)
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <h3 class="text-lg font-semibold text-red-700 mb-3">Data dengan Error</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-red-50 border-b">
                        <tr>
                            <th class="px-4 py-2 font-medium text-red-700">Baris</th>
                            <th class="px-4 py-2 font-medium text-red-700">Nama</th>
                            <th class="px-4 py-2 font-medium text-red-700">Error</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($errorRows as $rowNum => $error)
                            <tr class="hover:bg-red-50">
                                <td class="px-4 py-2">{{ $rowNum }}</td>
                                <td class="px-4 py-2">{{ $error['data'][2] ?? '-' }}</td>
                                <td class="px-4 py-2 text-red-600">{{ implode(', ', $error['errors']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Valid Rows --}}
    @if(count($validRows) > 0)
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <h3 class="text-lg font-semibold text-green-700 mb-3">Data Valid (Preview)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-green-50 border-b">
                        <tr>
                            <th class="px-4 py-2 font-medium text-green-700">No</th>
                            <th class="px-4 py-2 font-medium text-green-700">Nama</th>
                            <th class="px-4 py-2 font-medium text-green-700">Tahun Lulus</th>
                            <th class="px-4 py-2 font-medium text-green-700">Kompetensi</th>
                            <th class="px-4 py-2 font-medium text-green-700">Status</th>
                            <th class="px-4 py-2 font-medium text-green-700">Perusahaan/PT/Usaha</th>
                            <th class="px-4 py-2 font-medium text-green-700">Posisi/Jurusan</th>
                            <th class="px-4 py-2 font-medium text-green-700">Sesuai Keahlian</th>
                            <th class="px-4 py-2 font-medium text-green-700">≥ UMP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($validRows as $rowNum => $record)
                            <tr class="hover:bg-green-50">
                                <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 font-medium">{{ $record['nama_alumni'] }}</td>
                                <td class="px-4 py-2">{{ $record['tahun_lulus'] }}</td>
                                <td class="px-4 py-2">{{ $record['program_keahlian'] ?? '-' }}</td>
                                <td class="px-4 py-2">
                                    @php
                                        $badge = match(true) {
                                            str_contains($record['status'], 'Bekerja') && str_contains($record['status'], 'Studi') => 'bg-indigo-100 text-indigo-800',
                                            str_contains($record['status'], 'Wirausaha') && str_contains($record['status'], 'Studi') => 'bg-pink-100 text-pink-800',
                                            $record['status'] === 'Bekerja' => 'bg-purple-100 text-purple-800',
                                            $record['status'] === 'Melanjutkan Studi' => 'bg-yellow-100 text-yellow-800',
                                            $record['status'] === 'Wirausaha' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800',
                                        };
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                        {{ $record['status'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-2">
                                    @if(in_array($record['status'], ['Bekerja', 'Melanjutkan Studi sambil Bekerja']))
                                        {{ $record['nama_perusahaan'] ?? '-' }}
                                    @elseif(in_array($record['status'], ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha']))
                                        {{ $record['nama_produk_usaha'] ?? '-' }}
                                    @else
                                        {{ $record['nama_pt'] ?? '-' }}
                                    @endif
                                </td>
                                <td class="px-4 py-2">
                                    @if(in_array($record['status'], ['Bekerja', 'Melanjutkan Studi sambil Bekerja']))
                                        {{ $record['posisi'] ?? '-' }}
                                    @elseif(in_array($record['status'], ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha']))
                                        {{ $record['bidang_usaha'] ?? '-' }}
                                    @else
                                        {{ $record['jurusan'] ?? '-' }}
                                    @endif
                                </td>
                                <td class="px-4 py-2">{{ $record['sesuai_keahlian'] ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $record['penghasilan_diatas_umr'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('alumni-bekerja.import-excel.form') }}"
               class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                &larr; Upload Ulang
            </a>
            <form method="POST" action="{{ route('alumni-bekerja.import-excel.store') }}">
                @csrf
                <button type="submit"
                        onclick="return confirm('Simpan {{ count($validRows) }} data alumni ke database?')"
                        class="bg-green-600 text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-green-700 transition">
                    Konfirmasi Simpan ({{ count($validRows) }} data)
                </button>
            </form>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <p class="text-gray-500 mb-4">Tidak ada data valid untuk diimport.</p>
            <a href="{{ route('alumni-bekerja.import-excel.form') }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                Upload Ulang
            </a>
        </div>
    @endif
@endsection
