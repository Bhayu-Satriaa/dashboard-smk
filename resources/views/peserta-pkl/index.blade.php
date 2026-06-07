@extends('layouts.dashboard')

@section('title', 'Peserta Didik PKL')

@section('content')
    {{-- Bagian 1: Widget Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-yellow-100 rounded-lg shadow-md p-5 border-l-4 border-yellow-500">
            <p class="text-sm font-medium text-yellow-700">Belum Mulai</p>
            <p class="text-3xl font-bold text-yellow-800 mt-1">{{ $summary['belum_mulai'] }}</p>
        </div>
        <div class="bg-blue-100 rounded-lg shadow-md p-5 border-l-4 border-blue-500">
            <p class="text-sm font-medium text-blue-700">Sedang Berjalan</p>
            <p class="text-3xl font-bold text-blue-800 mt-1">{{ $summary['sedang_berjalan'] }}</p>
        </div>
        <div class="bg-green-100 rounded-lg shadow-md p-5 border-l-4 border-green-500">
            <p class="text-sm font-medium text-green-700">Selesai</p>
            <p class="text-3xl font-bold text-green-800 mt-1">{{ $summary['selesai'] }}</p>
        </div>
        <div class="bg-purple-100 rounded-lg shadow-md p-5 border-l-4 border-purple-500">
            <p class="text-sm font-medium text-purple-700">Total</p>
            <p class="text-3xl font-bold text-purple-800 mt-1">{{ $summary['total'] }}</p>
        </div>
    </div>

    {{-- Bagian 2: Filter & Tombol Tambah --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2">
            <span class="text-sm font-medium text-gray-600">Tahun:</span>
            @php
                $tahunList = ['2023', '2024', '2025', '2026'];
            @endphp
            <a href="{{ route('peserta-pkl.index') }}"
               class="px-3 py-1.5 rounded-md text-sm font-medium transition
                      {{ !$tahunAktif ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua
            </a>
            @foreach ($tahunList as $thn)
                <a href="{{ route('peserta-pkl.index', ['tahun' => $thn]) }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition
                          {{ $tahunAktif == $thn ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    {{ $thn }}
                </a>
            @endforeach
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('peserta-pkl.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                + Tambah Data
            </a>
            <a href="{{ route('peserta-pkl.import.form') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
                Upload CSV
            </a>
        </div>
    </div>

    {{-- Bagian 3: Tabel Data --}}
    @if ($peserta->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
            Belum ada data peserta didik PKL.
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">No</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Peserta</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kelas</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Konsentrasi</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Industri</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tgl Mulai</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tgl Selesai</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Durasi</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($peserta as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $peserta->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3">{{ $item->nama_peserta }}</td>
                            <td class="px-4 py-3">{{ $item->kelas }}</td>
                            <td class="px-4 py-3">{{ $item->konsentrasi_keahlian }}</td>
                            <td class="px-4 py-3">{{ $item->nama_industri }}</td>
                            <td class="px-4 py-3">{{ $item->tanggal_mulai }}</td>
                            <td class="px-4 py-3">{{ $item->tanggal_selesai ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->durasi }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match($item->status) {
                                        'Belum Mulai' => 'bg-yellow-100 text-yellow-800',
                                        'Sedang Berjalan' => 'bg-blue-100 text-blue-800',
                                        'Selesai' => 'bg-green-100 text-green-800',
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex gap-2">
                                <a href="{{ route('peserta-pkl.edit', $item->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                <form method="POST" action="{{ route('peserta-pkl.destroy', $item->id) }}"
                                      onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $peserta->links() }}
        </div>
    @endif
@endsection
