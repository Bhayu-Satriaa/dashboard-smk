@extends('layouts.dashboard')

@section('title', 'Edit Peserta Didik PKL')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Data Peserta Didik PKL</h1>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <form method="POST" action="{{ route('peserta-pkl.update', $data->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Peserta Didik</label>
                    <input type="text" name="nama_peserta" value="{{ old('nama_peserta', $data->nama_peserta) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_peserta') border-red-500 @enderror">
                    @error('nama_peserta')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas', $data->kelas) }}" placeholder="XI, XII"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kelas') border-red-500 @enderror">
                    @error('kelas')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konsentrasi Keahlian</label>
                    <input type="text" name="konsentrasi_keahlian" value="{{ old('konsentrasi_keahlian', $data->konsentrasi_keahlian) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('konsentrasi_keahlian') border-red-500 @enderror">
                    @error('konsentrasi_keahlian')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Industri / Tempat PKL</label>
                    <select name="data_industri_id"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('data_industri_id') border-red-500 @enderror">
                        <option value="">-- Pilih Industri --</option>
                        @foreach ($industriList as $industri)
                            <option value="{{ $industri->id }}" {{ old('data_industri_id', $data->data_industri_id) == $industri->id ? 'selected' : '' }}>
                                {{ $industri->nama_industri }} — {{ $industri->kab_kota }}
                            </option>
                        @endforeach
                    </select>
                    @error('data_industri_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pembimbing 1</label>
                    <input type="text" name="nama_pembimbing_1" value="{{ old('nama_pembimbing_1', $data->nama_pembimbing_1) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_pembimbing_1') border-red-500 @enderror">
                    @error('nama_pembimbing_1')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pembimbing 2</label>
                    <input type="text" name="nama_pembimbing_2" value="{{ old('nama_pembimbing_2', $data->nama_pembimbing_2) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_pembimbing_2') border-red-500 @enderror">
                    @error('nama_pembimbing_2')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $data->tanggal_mulai) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_mulai') border-red-500 @enderror">
                    @error('tanggal_mulai')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $data->tanggal_selesai) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_selesai') border-red-500 @enderror">
                    @error('tanggal_selesai')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Pelajaran</label>
                    <select name="tahun_pelajaran"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tahun_pelajaran') border-red-500 @enderror">
                        <option value="">-- Pilih --</option>
                        @foreach (['2023', '2024', '2025', '2026'] as $thn)
                            <option value="{{ $thn }}" {{ old('tahun_pelajaran', $data->tahun_pelajaran) == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                        @endforeach
                    </select>
                    @error('tahun_pelajaran')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror">
                        <option value="">-- Pilih --</option>
                        @foreach (['Belum Mulai', 'Sedang Berjalan', 'Selesai'] as $st)
                            <option value="{{ $st }}" {{ old('status', $data->status) == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Simpan
                </button>
                <a href="{{ route('peserta-pkl.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
