@extends('layouts.dashboard')

@section('title', 'Data Industri')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Industri</h1>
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

    @if ($data->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
            Belum ada data industri.
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-medium text-gray-600">Nama Industri</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Alamat</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Kab/Kota</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Provinsi</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Email</th>
                        <th class="px-4 py-3 font-medium text-gray-600">No Telepon</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $item->nama_industri }}</td>
                            <td class="px-4 py-3">{{ $item->alamat_industri }}</td>
                            <td class="px-4 py-3">{{ $item->kab_kota }}</td>
                            <td class="px-4 py-3">{{ $item->provinsi }}</td>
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
    @endif
@endsection
