@extends('layouts.dashboard')

@section('title', 'Tambah Guru Tamu')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Data Guru Tamu</h1>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <form method="POST" action="{{ route('guru-tamu.store') }}">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Guru Tamu</label>
                    <input type="text" name="nama_guru_tamu" value="{{ old('nama_guru_tamu') }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_guru_tamu') border-red-500 @enderror">
                    @error('nama_guru_tamu')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                    <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" min="2000" max="2100"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tahun') border-red-500 @enderror">
                    @error('tahun')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kebutuhan Guru Tamu</label>
                    <textarea name="kebutuhan_guru_tamu" rows="3"
                              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kebutuhan_guru_tamu') border-red-500 @enderror">{{ old('kebutuhan_guru_tamu') }}</textarea>
                    @error('kebutuhan_guru_tamu')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Guru Tamu</label>
                    <input type="number" name="jumlah_guru_tamu" value="{{ old('jumlah_guru_tamu') }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah_guru_tamu') border-red-500 @enderror">
                    @error('jumlah_guru_tamu')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Capaian Pembelajaran Guru Tamu</label>
                    <input type="number" name="jumlah_capaian_pembelajaran" value="{{ old('jumlah_capaian_pembelajaran') }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah_capaian_pembelajaran') border-red-500 @enderror">
                    @error('jumlah_capaian_pembelajaran')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Jam Pelajaran Guru Tamu</label>
                    <input type="number" name="jumlah_jam_pelajaran" value="{{ old('jumlah_jam_pelajaran') }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah_jam_pelajaran') border-red-500 @enderror">
                    @error('jumlah_jam_pelajaran')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Simpan
                </button>
                <a href="{{ route('guru-tamu.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
