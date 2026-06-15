@extends('layouts.dashboard')

@section('title', 'Edit Alumni')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Data Alumni</h1>
        <a href="{{ route('alumni-bekerja.show', $item->id) }}"
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('alumni-bekerja.update', $item->id) }}">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Data Utama</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Alumni <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_alumni" value="{{ old('nama_alumni', $item->nama_alumni) }}" required
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Lulus <span class="text-red-500">*</span></label>
                    <input type="text" name="tahun_lulus" value="{{ old('tahun_lulus', $item->tahun_lulus) }}" required maxlength="4"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" required
                            class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Status</option>
                        @foreach(['Bekerja', 'Melanjutkan Studi', 'Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha', 'Wirausaha', 'Pengangguran', 'Melakukan kegiatan lainnya'] as $s)
                            <option value="{{ $s }}" {{ old('status', $item->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin"
                            class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-</option>
                        <option value="L" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kompetensi Keahlian</label>
                    <input type="text" name="kompetensi_keahlian" value="{{ old('kompetensi_keahlian', $item->kompetensi_keahlian) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Program Keahlian</label>
                    <input type="text" name="program_keahlian" value="{{ old('program_keahlian', $item->program_keahlian) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bidang Keahlian</label>
                    <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian', $item->bidang_keahlian) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pekerjaan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $item->nama_perusahaan) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Posisi / Jabatan</label>
                    <input type="text" name="posisi" value="{{ old('posisi', $item->posisi) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Masa Tunggu (bulan)</label>
                    <input type="number" name="masa_tunggu_bulan" value="{{ old('masa_tunggu_bulan', $item->masa_tunggu_bulan) }}" min="0"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sesuai Keahlian</label>
                    <select name="sesuai_keahlian"
                            class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-</option>
                        @foreach(['Sangat Selaras', 'Selaras', 'Kurang Selaras', 'Tidak Selaras', 'Sangat Tidak Selaras'] as $s)
                            <option value="{{ $s }}" {{ old('sesuai_keahlian', $item->sesuai_keahlian) == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penghasilan ≥ UMP</label>
                    <input type="text" name="penghasilan_diatas_umr" value="{{ old('penghasilan_diatas_umr', $item->penghasilan_diatas_umr) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi Kerja</label>
                    <input type="text" name="provinsi_kerja" value="{{ old('provinsi_kerja', $item->provinsi_kerja) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kota Kerja</label>
                    <input type="text" name="kota_kerja" value="{{ old('kota_kerja', $item->kota_kerja) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Negara Kerja</label>
                    <input type="text" name="negara_kerja" value="{{ old('negara_kerja', $item->negara_kerja) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pendidikan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama PT / Universitas</label>
                    <input type="text" name="nama_pt" value="{{ old('nama_pt', $item->nama_pt) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan / Prodi</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan', $item->jurusan) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keselarasan Studi</label>
                    <select name="keselarasan_studi"
                            class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-</option>
                        @foreach(['Sangat Selaras', 'Selaras', 'Kurang Selaras', 'Tidak Selaras', 'Sangat Tidak Selaras'] as $s)
                            <option value="{{ $s }}" {{ old('keselarasan_studi', $item->keselarasan_studi) == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Wirausaha</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk Usaha</label>
                    <input type="text" name="nama_produk_usaha" value="{{ old('nama_produk_usaha', $item->nama_produk_usaha) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bidang Usaha</label>
                    <input type="text" name="bidang_usaha" value="{{ old('bidang_usaha', $item->bidang_usaha) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Usaha</label>
                    <input type="text" name="jenis_usaha" value="{{ old('jenis_usaha', $item->jenis_usaha) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi Usaha</label>
                    <input type="text" name="provinsi_usaha" value="{{ old('provinsi_usaha', $item->provinsi_usaha) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kota Usaha</label>
                    <input type="text" name="kota_usaha" value="{{ old('kota_usaha', $item->kota_usaha) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Negara Usaha</label>
                    <input type="text" name="negara_usaha" value="{{ old('negara_usaha', $item->negara_usaha) }}"
                           class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('alumni-bekerja.show', $item->id) }}"
               class="text-gray-600 hover:text-gray-800 text-sm">
                Batal
            </a>
        </div>
    </form>
@endsection
