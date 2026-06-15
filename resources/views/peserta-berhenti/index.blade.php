@extends('layouts.dashboard')

@section('title', 'Peserta Didik Berhenti')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-red-100 rounded-lg shadow-md p-5 border-l-4 border-red-500">
            <p class="text-sm font-medium text-red-700">Berhenti</p>
            <p class="text-3xl font-bold text-red-800 mt-1">{{ $summary['berhenti'] }}</p>
        </div>
        <div class="bg-yellow-100 rounded-lg shadow-md p-5 border-l-4 border-yellow-500">
            <p class="text-sm font-medium text-yellow-700">Keluar</p>
            <p class="text-3xl font-bold text-yellow-800 mt-1">{{ $summary['keluar'] }}</p>
        </div>
        <div class="bg-blue-100 rounded-lg shadow-md p-5 border-l-4 border-blue-500">
            <p class="text-sm font-medium text-blue-700">Pindah</p>
            <p class="text-3xl font-bold text-blue-800 mt-1">{{ $summary['pindah'] }}</p>
        </div>
        <div class="bg-purple-100 rounded-lg shadow-md p-5 border-l-4 border-purple-500">
            <p class="text-sm font-medium text-purple-700">Total</p>
            <p class="text-3xl font-bold text-purple-800 mt-1">{{ $summary['total'] }}</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2">
            <span class="text-sm font-medium text-gray-600">Tahun:</span>
            <a href="{{ route('peserta-berhenti.index') }}"
               class="px-3 py-1.5 rounded-md text-sm font-medium transition
                      {{ !$tahunAktif ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua
            </a>
            @foreach ($tahunList as $thn)
                <a href="{{ route('peserta-berhenti.index', ['tahun' => $thn]) }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition
                          {{ $tahunAktif == $thn ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    {{ $thn }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('peserta-berhenti.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
            + Tambah Data
        </a>
    </div>

    @if ($data->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
            Belum ada data peserta didik berhenti.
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
                        <th class="px-4 py-3 font-medium text-gray-600">Alasan</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Tahun Ajaran</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="px-4 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $data->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3">{{ $item->nama_peserta }}</td>
                            <td class="px-4 py-3">{{ $item->kelas }}</td>
                            <td class="px-4 py-3">{{ $item->konsentrasi_keahlian }}</td>
                            <td class="px-4 py-3">{{ $item->alasan }}</td>
                            <td class="px-4 py-3">{{ $item->tahun_ajaran }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match($item->status) {
                                        'Berhenti' => 'bg-red-100 text-red-800',
                                        'Keluar' => 'bg-yellow-100 text-yellow-800',
                                        'Pindah' => 'bg-blue-100 text-blue-800',
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex gap-2">
                                <a href="{{ route('peserta-berhenti.edit', $item->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                <form method="POST" action="{{ route('peserta-berhenti.destroy', $item->id) }}"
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
