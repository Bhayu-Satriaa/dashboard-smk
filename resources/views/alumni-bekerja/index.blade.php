@extends('layouts.dashboard')

@section('title', 'Alumni')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2">
            <span class="text-sm font-medium text-gray-600">Tahun Lulus:</span>
            <a href="{{ route('alumni-bekerja.index') }}"
               class="px-3 py-1.5 rounded-md text-sm font-medium transition
                      {{ !$tahunAktif ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua
            </a>
            @foreach ($tahunList as $thn)
                <a href="{{ route('alumni-bekerja.index', ['tahun' => $thn]) }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition
                          {{ $tahunAktif == $thn ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    {{ $thn }}
                </a>
            @endforeach
        </div>
        <div class="flex gap-2">
            <a href="{{ route('alumni-bekerja.export', ['tahun' => $tahunAktif, 'status' => $statusFilter]) }}"
               class="bg-purple-600 text-white px-4 py-2 rounded-md text-sm hover:bg-purple-700 transition">
                Export Excel
            </a>
            <a href="{{ route('alumni-bekerja.import-excel.form') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
                Upload Excel
            </a>
            <a href="{{ route('alumni-bekerja.import.form') }}"
               class="bg-emerald-600 text-white px-4 py-2 rounded-md text-sm hover:bg-emerald-700 transition">
                Upload CSV
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-purple-100 rounded-lg shadow-md p-5 border-l-4 border-purple-500">
            <p class="text-sm font-medium text-purple-700">Total Alumni</p>
            <p class="text-3xl font-bold text-purple-800 mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-blue-100 rounded-lg shadow-md p-5 border-l-4 border-blue-500">
            <p class="text-sm font-medium text-blue-700">Bekerja</p>
            <p class="text-3xl font-bold text-blue-800 mt-1">{{ $summary['bekerja'] }}</p>
        </div>
        <div class="bg-orange-100 rounded-lg shadow-md p-5 border-l-4 border-orange-500">
            <p class="text-sm font-medium text-orange-700">Bekerja &lt; 3 Bulan</p>
            <p class="text-3xl font-bold text-orange-800 mt-1">{{ $summary['bekerja_cepat'] }}</p>
        </div>
        <div class="bg-teal-100 rounded-lg shadow-md p-5 border-l-4 border-teal-500">
            <p class="text-sm font-medium text-teal-700">Sesuai Keahlian</p>
            <p class="text-3xl font-bold text-teal-800 mt-1">{{ $summary['sesuai_keahlian'] }}</p>
        </div>
        <div class="bg-green-100 rounded-lg shadow-md p-5 border-l-4 border-green-500">
            <p class="text-sm font-medium text-green-700">Penghasilan ≥ UMP</p>
            <p class="text-3xl font-bold text-green-800 mt-1">{{ $summary['penghasilan_ump'] }}</p>
        </div>
        <div class="bg-yellow-100 rounded-lg shadow-md p-5 border-l-4 border-yellow-500">
            <p class="text-sm font-medium text-yellow-700">Melanjutkan Kuliah</p>
            <p class="text-3xl font-bold text-yellow-800 mt-1">{{ $summary['kuliah'] }}</p>
        </div>
        <div class="bg-red-100 rounded-lg shadow-md p-5 border-l-4 border-red-500">
            <p class="text-sm font-medium text-red-700">Wirausaha</p>
            <p class="text-3xl font-bold text-red-800 mt-1">{{ $summary['wirausaha'] }}</p>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('alumni-bekerja.index') }}" class="flex flex-wrap items-end gap-3">
            @if ($tahunAktif)
                <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
            @endif

            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Cari Nama / Perusahaan / PT / Jurusan</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Ketik kata kunci..."
                       class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="bekerja" {{ $statusFilter === 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                    <option value="Melanjutkan Studi" {{ $statusFilter === 'Melanjutkan Studi' ? 'selected' : '' }}>Melanjutkan Studi</option>
                    <option value="wirausaha" {{ $statusFilter === 'wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                    <option value="Pengangguran" {{ $statusFilter === 'Pengangguran' ? 'selected' : '' }}>Pengangguran</option>
                    <option value="Melakukan kegiatan lainnya" {{ $statusFilter === 'Melakukan kegiatan lainnya' ? 'selected' : '' }}>Melakukan Kegiatan Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Sesuai Keahlian</label>
                <select name="keahlian"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    <option value="selaras" {{ $keahlianFilter === 'selaras' ? 'selected' : '' }}>Selaras</option>
                    <option value="tidak_selaras" {{ $keahlianFilter === 'tidak_selaras' ? 'selected' : '' }}>Tidak Selaras</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Penghasilan ≥ UMP</label>
                <select name="umr"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    <option value="ya" {{ $umrFilter === 'ya' ? 'selected' : '' }}>Ya</option>
                    <option value="tidak" {{ $umrFilter === 'tidak' ? 'selected' : '' }}>Tidak</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Cari
                </button>
                <a href="{{ route('alumni-bekerja.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    @if ($data->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
            Belum ada data alumni.
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">No</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Alumni</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tahun Lulus</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kompetensi Keahlian</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Perusahaan / PT</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Posisi / Jurusan</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Masa Tunggu</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Sesuai Keahlian</th>
                        <th class="px-4 py-3 font-medium text-gray-600">≥ UMP</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $data->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3 font-medium">{{ $item->nama_alumni }}</td>
                            <td class="px-4 py-3">{{ $item->tahun_lulus }}</td>
                            <td class="px-4 py-3">{{ $item->program_keahlian ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if(in_array($item->status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja']))
                                    {{ $item->nama_perusahaan ?? '-' }}
                                @elseif(in_array($item->status, ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha']))
                                    {{ $item->nama_produk_usaha ?? '-' }}
                                @else
                                    {{ $item->nama_pt ?? '-' }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if(in_array($item->status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja']))
                                    {{ $item->posisi ?? '-' }}
                                @elseif(in_array($item->status, ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha']))
                                    {{ $item->bidang_usaha ?? '-' }}
                                @else
                                    {{ $item->jurusan ?? '-' }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match(true) {
                                        str_contains($item->status, 'Bekerja') && str_contains($item->status, 'Studi') => 'bg-indigo-100 text-indigo-800',
                                        str_contains($item->status, 'Wirausaha') && str_contains($item->status, 'Studi') => 'bg-pink-100 text-pink-800',
                                        $item->status === 'Bekerja' => 'bg-purple-100 text-purple-800',
                                        $item->status === 'Melanjutkan Studi' => 'bg-yellow-100 text-yellow-800',
                                        $item->status === 'Wirausaha' => 'bg-red-100 text-red-800',
                                        $item->status === 'Pengangguran' => 'bg-gray-100 text-gray-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $item->masa_tunggu_bulan !== null ? $item->masa_tunggu_bulan . ' bln' : '-' }}</td>
                            <td class="px-4 py-3">{{ $item->sesuai_keahlian ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->penghasilan_diatas_umr ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div x-data="{ open: false }" class="relative">
                                    <button @@click="open = !open" @@click.outside="open = false"
                                            class="text-gray-600 hover:text-gray-900 focus:outline-none">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                        </svg>
                                    </button>
                                    <div x-show="open" x-transition
                                         class="absolute right-0 mt-1 w-36 bg-white rounded-md shadow-lg border z-30">
                                        <a href="{{ route('alumni-bekerja.show', $item->id) }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Detail</a>
                                        <a href="{{ route('alumni-bekerja.edit', $item->id) }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit</a>
                                        <form method="POST" action="{{ route('alumni-bekerja.destroy', $item->id) }}"
                                              onsubmit="return confirm('Hapus data {{ $item->nama_alumni }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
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
