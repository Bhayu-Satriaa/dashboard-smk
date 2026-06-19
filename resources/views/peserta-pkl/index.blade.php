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

    {{-- Bagian 2: Tombol Tambah --}}
    <div class="flex items-center justify-between gap-3 mb-4">
        <span class="text-sm font-medium text-gray-600">Menampilkan {{ $peserta->firstItem() ?? 0 }}-{{ $peserta->lastItem() ?? 0 }} dari {{ $peserta->total() }} data</span>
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

    {{-- Bagian 3: Filter --}}
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('peserta-pkl.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Cari</label>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Cari nama peserta, industri, atau pembimbing..."
                       class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Tahun</label>
                <select name="tahun"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach (['2023', '2024', '2025', '2026'] as $thn)
                        <option value="{{ $thn }}" {{ ($tahunAktif ?? '') == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Konsentrasi</label>
                <select name="konsentrasi"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach ($konsentrasiList as $kons)
                        <option value="{{ $kons }}" {{ ($konsentrasiFilter ?? '') === $kons ? 'selected' : '' }}>{{ $kons }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach (['Belum Mulai', 'Sedang Berjalan', 'Selesai'] as $st)
                        <option value="{{ $st }}" {{ ($statusFilter ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Filter
                </button>
                <a href="{{ route('peserta-pkl.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                    Reset
                </a>
            </div>
        </form>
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
                        <th class="px-4 py-3 font-medium text-gray-600">Pembimbing</th>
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
                            <td class="px-4 py-3">
                                {{ $item->nama_pembimbing_1 ?? '-' }}
                                @if($item->nama_pembimbing_2)
                                    <br><span class="text-xs text-gray-500">{{ $item->nama_pembimbing_2 }}</span>
                                @endif
                            </td>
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
