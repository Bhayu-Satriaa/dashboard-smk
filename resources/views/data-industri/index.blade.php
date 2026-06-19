@extends('layouts.dashboard')

@section('title', 'Data Industri')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <span class="text-sm font-medium text-gray-600">Menampilkan {{ $data->firstItem() ?? 0 }}-{{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} data</span>
        <div class="flex items-center gap-2">
            <a href="{{ route('data-industri.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                + Tambah Data
            </a>
            <a href="{{ route('data-industri.import.form') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
                Upload CSV
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('data-industri.index') }}" class="flex items-end gap-3">
            <div class="flex-1">
                <label class="block text-xs font-medium text-gray-500 mb-1">Cari</label>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Cari nama industri, bidang usaha, alamat, kelurahan, kab/kota, email, atau telepon..."
                       class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Cari
                </button>
                <a href="{{ route('data-industri.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    @if ($data->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
            {{ ($search ?? '') ? 'Tidak ada data yang cocok dengan pencarian "' . $search . '".' : 'Belum ada data industri.' }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Industri</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Bidang Usaha</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Alamat</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kelurahan</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kab/Kota</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Email</th>
                        <th class="px-4 py-3 font-medium text-gray-600">No Telepon</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $item->nama_industri }}</td>
                            <td class="px-4 py-3">{{ $item->bidang_usaha ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->alamat_industri }}</td>
                            <td class="px-4 py-3">{{ $item->kelurahan ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->kab_kota }}</td>
                            <td class="px-4 py-3">{{ $item->email_industri ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->no_telepon_industri ?? '-' }}</td>
                            <td class="px-4 py-3 flex gap-2">
                                <a href="{{ route('data-industri.edit', $item->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                <form method="POST" action="{{ route('data-industri.destroy', $item->id) }}"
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
            {{ $data->links() }}
        </div>
    @endif
@endsection
