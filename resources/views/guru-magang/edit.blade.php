@extends('layouts.dashboard')

@section('title', 'Edit Guru Magang')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Data Guru Magang</h1>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <form method="POST" action="{{ route('guru-magang.update', $data->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Guru</label>
                    <input type="text" name="nama_guru" value="{{ old('nama_guru', $data->nama_guru) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_guru') border-red-500 @enderror">
                    @error('nama_guru')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan / Industry Magang</label>
                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $data->nama_perusahaan) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_perusahaan') border-red-500 @enderror">
                    @error('nama_perusahaan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Perusahaan / Industry Magang</label>
                    <textarea name="alamat_perusahaan" rows="3"
                              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat_perusahaan') border-red-500 @enderror">{{ old('alamat_perusahaan', $data->alamat_perusahaan) }}</textarea>
                    @error('alamat_perusahaan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kab/Kota Perusahaan / Industry Magang</label>
                    <input type="text" name="kab_kota_perusahaan" value="{{ old('kab_kota_perusahaan', $data->kab_kota_perusahaan) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kab_kota_perusahaan') border-red-500 @enderror">
                    @error('kab_kota_perusahaan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi Perusahaan / Industry Magang</label>
                    <input type="text" name="provinsi_perusahaan" value="{{ old('provinsi_perusahaan', $data->provinsi_perusahaan) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('provinsi_perusahaan') border-red-500 @enderror">
                    @error('provinsi_perusahaan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durasi</label>
                    <input type="text" name="durasi_magang" value="{{ old('durasi_magang', $data->durasi_magang) }}" placeholder="3 Bulan"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('durasi_magang') border-red-500 @enderror">
                    @error('durasi_magang')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Perusahaan / Industry Magang</label>
                    <input type="email" name="email_perusahaan" value="{{ old('email_perusahaan', $data->email_perusahaan) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email_perusahaan') border-red-500 @enderror">
                    @error('email_perusahaan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon Perusahaan / Industry Magang</label>
                    <input type="text" name="no_telepon_perusahaan" value="{{ old('no_telepon_perusahaan', $data->no_telepon_perusahaan) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_telepon_perusahaan') border-red-500 @enderror">
                    @error('no_telepon_perusahaan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Simpan
                </button>
                <a href="{{ route('guru-magang.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
