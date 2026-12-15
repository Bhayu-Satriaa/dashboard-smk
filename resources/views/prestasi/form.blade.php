@extends('layouts.dashboard')

@section('title', $prestasi->exists ? 'Edit Prestasi Siswa' : 'Tambah Prestasi Siswa')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $prestasi->exists ? 'Edit' : 'Tambah' }} prestasi siswa</h1>
            <p class="page-sub">Capaian lomba peserta didik.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('prestasi.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST"
          action="{{ $prestasi->exists ? route('prestasi.update', $prestasi->id) : route('prestasi.store') }}" class="card">
        @csrf
        @if ($prestasi->exists) @method('PUT') @endif

        <div class="card-head"><h2 class="card-title">Detail prestasi</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="nama_siswa">Nama siswa <span class="req">*</span></label>
                    <input id="nama_siswa" name="nama_siswa" class="input" value="{{ old('nama_siswa', $prestasi->nama_siswa) }}" required>
                    @error('nama_siswa')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="nisn">NISN</label>
                    <input id="nisn" name="nisn" class="input" value="{{ old('nisn', $prestasi->nisn) }}">
                    @error('nisn')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field span-2">
                    <label for="nama_lomba">Nama lomba</label>
                    <input id="nama_lomba" name="nama_lomba" class="input" value="{{ old('nama_lomba', $prestasi->nama_lomba) }}" placeholder="Contoh: LKS Teknik Komputer dan Jaringan">
                    @error('nama_lomba')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="kategori">Kategori <span class="req">*</span></label>
                    <select id="kategori" name="kategori" class="select" required>
                        @foreach (\App\Models\PrestasiSiswa::KATEGORI as $val => $label)
                            <option value="{{ $val }}" @selected(old('kategori', $prestasi->kategori ?: 'Akademik') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="tingkat_lomba">Tingkat lomba <span class="req">*</span></label>
                    <select id="tingkat_lomba" name="tingkat_lomba" class="select" required>
                        <option value="">Pilih tingkat</option>
                        @foreach (\App\Models\PrestasiSiswa::TINGKAT as $val => $label)
                            <option value="{{ $val }}" @selected(old('tingkat_lomba', $prestasi->tingkat_lomba) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('tingkat_lomba')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="juara">Juara <span class="req">*</span></label>
                    <select id="juara" name="juara" class="select" required>
                        <option value="">Pilih juara</option>
                        @foreach (\App\Models\PrestasiSiswa::JUARA as $val => $label)
                            <option value="{{ $val }}" @selected(old('juara', $prestasi->juara) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('juara')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="jenis_prestasi">Jenis prestasi</label>
                    <input id="jenis_prestasi" name="jenis_prestasi" class="input" value="{{ old('jenis_prestasi', $prestasi->jenis_prestasi) }}" placeholder="Contoh: Akademik / Non-akademik / Olahraga / Seni">
                    @error('jenis_prestasi')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="penyelenggara">Penyelenggara</label>
                    <input id="penyelenggara" name="penyelenggara" class="input" value="{{ old('penyelenggara', $prestasi->penyelenggara) }}" placeholder="Contoh: Kemendikbud / Polnes">
                    @error('penyelenggara')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="tahun">Tahun</label>
                    <input id="tahun" type="number" min="2000" max="2100" name="tahun" class="input" value="{{ old('tahun', $prestasi->tahun) }}" placeholder="2025">
                    @error('tahun')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="tanggal">Tanggal</label>
                    <input id="tanggal" type="date" name="tanggal" class="input" value="{{ old('tanggal', $prestasi->tanggal) }}">
                    @error('tanggal')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field span-2">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" class="input" rows="3">{{ old('keterangan', $prestasi->keterangan) }}</textarea>
                    @error('keterangan')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="card-foot">
            <a href="{{ route('prestasi.index') }}" class="btn btn-quiet">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
@endsection
