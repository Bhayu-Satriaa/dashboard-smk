@extends('layouts.dashboard')

@section('title', 'Edit Data Industri')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Data Industri</h1>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <form method="POST" action="{{ route('data-industri.update', $data->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Industri</label>
                    <input type="text" name="nama_industri" value="{{ old('nama_industri', $data->nama_industri) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_industri') border-red-500 @enderror">
                    @error('nama_industri')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bidang Usaha</label>
                    <input type="text" name="bidang_usaha" value="{{ old('bidang_usaha', $data->bidang_usaha) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('bidang_usaha') border-red-500 @enderror">
                    @error('bidang_usaha')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Industri</label>
                    <textarea name="alamat_industri" rows="3"
                              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat_industri') border-red-500 @enderror">{{ old('alamat_industri', $data->alamat_industri) }}</textarea>
                    @error('alamat_industri')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelurahan/Desa</label>
                    <input type="text" name="kelurahan" value="{{ old('kelurahan', $data->kelurahan) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kelurahan') border-red-500 @enderror">
                    @error('kelurahan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kab/Kota</label>
                    <input type="text" name="kab_kota" value="{{ old('kab_kota', $data->kab_kota) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kab_kota') border-red-500 @enderror">
                    @error('kab_kota')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                    <input type="text" name="provinsi" value="{{ old('provinsi', $data->provinsi) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('provinsi') border-red-500 @enderror">
                    @error('provinsi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Industri</label>
                    <input type="email" name="email_industri" value="{{ old('email_industri', $data->email_industri) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email_industri') border-red-500 @enderror">
                    @error('email_industri')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No Telepon Industri</label>
                    <input type="text" name="no_telepon_industri" value="{{ old('no_telepon_industri', $data->no_telepon_industri) }}"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_telepon_industri') border-red-500 @enderror">
                    @error('no_telepon_industri')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload File CSV</label>
                    @if ($data->file_csv)
                        <div class="mb-2 text-sm text-gray-600">
                            File saat ini: <a href="{{ $fileUrl }}" target="_blank" class="text-blue-600 underline">{{ basename($data->file_csv) }}</a>
                        </div>
                    @endif
                    <input type="file" name="file_csv" accept=".csv"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('file_csv') border-red-500 @enderror">
                    @error('file_csv')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Simpan
                </button>
                <a href="{{ route('data-industri.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection
