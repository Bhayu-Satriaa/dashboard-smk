@extends('layouts.dashboard')

@section('title', 'Jumlah Peserta Didik Aktif')

@section('content')
    {{-- Tombol Upload CSV --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('peserta-aktif.import.form') }}"
           class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
            Upload CSV
        </a>
    </div>

    {{-- Bagian 1: Filter Tahun Ajaran --}}
    <div class="flex flex-wrap items-center gap-2 mb-6">
        <span class="text-sm font-medium text-gray-600">Tahun Ajaran:</span>
        <a href="{{ route('peserta-aktif.index') }}"
           class="px-3 py-1.5 rounded-md text-sm font-medium transition
                  {{ !$tahunAktif ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            Semua
        </a>
        @foreach ($tahunList as $thn)
            <a href="{{ route('peserta-aktif.index', ['tahun' => $thn]) }}"
               class="px-3 py-1.5 rounded-md text-sm font-medium transition
                      {{ $tahunAktif == $thn ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                {{ $thn }}
            </a>
        @endforeach
    </div>

    {{-- Bagian 2: Widget Summary --}}
    @php
        $item = $selectedData;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-orange-100 rounded-lg shadow-md p-5 border-l-4 border-orange-500">
            <p class="text-sm font-medium text-orange-700">Kelas X</p>
            <p class="text-3xl font-bold text-orange-800 mt-1">{{ $item?->jumlah_kelas_x ?? 0 }}</p>
        </div>
        <div class="bg-blue-100 rounded-lg shadow-md p-5 border-l-4 border-blue-500">
            <p class="text-sm font-medium text-blue-700">Kelas XI</p>
            <p class="text-3xl font-bold text-blue-800 mt-1">{{ $item?->jumlah_kelas_xi ?? 0 }}</p>
        </div>
        <div class="bg-green-100 rounded-lg shadow-md p-5 border-l-4 border-green-500">
            <p class="text-sm font-medium text-green-700">Kelas XII</p>
            <p class="text-3xl font-bold text-green-800 mt-1">{{ $item?->jumlah_kelas_xii ?? 0 }}</p>
        </div>
        <div class="bg-purple-100 rounded-lg shadow-md p-5 border-l-4 border-purple-500">
            <p class="text-sm font-medium text-purple-700">Total</p>
            <p class="text-3xl font-bold text-purple-800 mt-1">{{ $item?->total ?? 0 }}</p>
        </div>
    </div>

    {{-- Bagian 3: Tabel Riwayat --}}
    @if ($data->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
            Belum ada data peserta didik aktif.
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">No</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tahun Ajaran</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kelas X</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kelas XI</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kelas XII</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Total</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $data->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3">{{ $item->tahun_ajaran }}</td>
                            <td class="px-4 py-3">{{ $item->jumlah_kelas_x }}</td>
                            <td class="px-4 py-3">{{ $item->jumlah_kelas_xi }}</td>
                            <td class="px-4 py-3">{{ $item->jumlah_kelas_xii }}</td>
                            <td class="px-4 py-3 font-medium">{{ $item->total }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('peserta-aktif.destroy', $item->id) }}"
                                      onsubmit="return confirm('Hapus data tahun ajaran {{ $item->tahun_ajaran }}?')">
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
            {{ $data->links() }}
        </div>
    @endif
@endsection
