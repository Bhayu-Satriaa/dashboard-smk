@extends('layouts.dashboard')

@section('title', 'Guru Tamu')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Guru Tamu</h1>
        <a href="{{ route('guru-tamu.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
            + Tambah Data
        </a>
    </div>

    <form method="GET" action="{{ route('guru-tamu.index') }}" class="mb-4">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-700">Filter Tahun:</label>
            <select name="tahun" onchange="this.form.submit()"
                    class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Tahun</option>
                @foreach ($tahunList as $t)
                    <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
    </form>

    @if ($data->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
            Belum ada data guru tamu.
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Guru Tamu</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tahun</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kebutuhan Guru Tamu</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Jumlah Guru</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Capaian Pembelajaran</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Jam Pelajaran</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $item->nama_guru_tamu }}</td>
                            <td class="px-4 py-3">{{ $item->tahun }}</td>
                            <td class="px-4 py-3">{{ $item->kebutuhan_guru_tamu }}</td>
                            <td class="px-4 py-3">{{ $item->jumlah_guru_tamu }}</td>
                            <td class="px-4 py-3">{{ $item->jumlah_capaian_pembelajaran }}</td>
                            <td class="px-4 py-3">{{ $item->jumlah_jam_pelajaran }}</td>
                            <td class="px-4 py-3 flex gap-2">
                                <a href="{{ route('guru-tamu.edit', $item->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                <form method="POST" action="{{ route('guru-tamu.destroy', $item->id) }}"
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
    @endif
@endsection
