@extends('layouts.dashboard')

@section('title', $data->exists ? 'Edit Mutasi' : 'Tambah Mutasi')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $data->exists ? 'Edit' : 'Tambah' }} mutasi peserta didik</h1>
            <p class="page-sub">Catatan siswa masuk atau keluar sekolah.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peserta-mutasi.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST"
          action="{{ $data->exists ? route('peserta-mutasi.update', $data->id) : route('peserta-mutasi.store') }}" class="card">
        @csrf
        @if ($data->exists) @method('PUT') @endif

        <div class="card-head"><h2 class="card-title">Detail mutasi</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="jenis_mutasi">Jenis mutasi</label>
                    <select id="jenis_mutasi" name="jenis_mutasi" class="select" required>
                        @foreach (['Masuk', 'Keluar'] as $j)
                            <option value="{{ $j }}" {{ old('jenis_mutasi', $data->jenis_mutasi) === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                    @error('jenis_mutasi')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="tanggal_mutasi">Tanggal mutasi</label>
                    <input id="tanggal_mutasi" name="tanggal_mutasi" type="date" class="input"
                           value="{{ old('tanggal_mutasi', optional($data->tanggal_mutasi)->format('Y-m-d')) }}">
                </div>
                <div class="field span-2">
                    <label for="nama_peserta">Nama peserta didik</label>
                    <input id="nama_peserta" name="nama_peserta" class="input" value="{{ old('nama_peserta', $data->nama_peserta) }}" required>
                    @error('nama_peserta')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="nisn">NISN</label>
                    <input id="nisn" name="nisn" class="input" value="{{ old('nisn', $data->nisn) }}">
                </div>
                <div class="field">
                    <label for="kelas">Kelas</label>
                    <input id="kelas" name="kelas" class="input" value="{{ old('kelas', $data->kelas) }}" placeholder="X, XI, XII" required>
                    @error('kelas')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="konsentrasi_keahlian">Konsentrasi keahlian</label>
                    <input id="konsentrasi_keahlian" name="konsentrasi_keahlian" class="input" value="{{ old('konsentrasi_keahlian', $data->konsentrasi_keahlian) }}">
                </div>
                <div class="field">
                    <label for="tahun_ajaran">Tahun ajaran</label>
                    <input id="tahun_ajaran" name="tahun_ajaran" class="input" value="{{ old('tahun_ajaran', $data->tahun_ajaran) }}" placeholder="2025/2026">
                </div>
                <div class="field span-2">
                    <label for="sekolah_asal_tujuan">Sekolah asal / tujuan</label>
                    <input id="sekolah_asal_tujuan" name="sekolah_asal_tujuan" class="input" value="{{ old('sekolah_asal_tujuan', $data->sekolah_asal_tujuan) }}">
                </div>
                <div class="field span-2">
                    <label for="alasan">Alasan</label>
                    <textarea id="alasan" name="alasan" class="textarea" rows="3">{{ old('alasan', $data->alasan) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('peserta-mutasi.index') }}" class="link-quiet">Batal</a>
            </div>
        </div>
    </form>
@endsection