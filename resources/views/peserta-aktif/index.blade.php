@extends('layouts.dashboard')

@section('title', 'Peserta Didik Aktif')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2">
            <span class="text-sm font-medium text-gray-600">Total: {{ $data->total() }} siswa</span>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('peserta-aktif.import-excel.form') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
                Upload Excel Dapodik
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('peserta-aktif.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Konsentrasi Keahlian</label>
                <select name="konsentrasi"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach ($kompetensiList as $komp)
                        <option value="{{ $komp }}" {{ $kompetensiFilter === $komp ? 'selected' : '' }}>{{ $komp }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Kelas</label>
                <select name="kelas"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach ($kelasList as $kls)
                        <option value="{{ $kls }}" {{ $kelasFilter === $kls ? 'selected' : '' }}>{{ $kls }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Filter
                </button>
                <a href="{{ route('peserta-aktif.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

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
                        <th class="px-4 py-3 font-medium text-gray-600">NISN</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Konsentrasi Keahlian</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kelas</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $data->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3">{{ $item->nisn }}</td>
                            <td class="px-4 py-3 font-medium">{{ $item->nama }}</td>
                            <td class="px-4 py-3">{{ $item->konsentrasi_keahlian }}</td>
                            <td class="px-4 py-3">{{ $item->kelas }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('peserta-aktif.destroy', $item->id) }}"
                                      onsubmit="return confirm('Hapus data {{ $item->nama }}?')">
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
