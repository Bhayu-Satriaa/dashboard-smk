@extends('layouts.dashboard')

@section('title', $data->exists ? 'Edit Data PKL' : 'Tambah Data PKL')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $data->exists ? 'Edit' : 'Tambah' }} peserta PKL</h1>
            <p class="page-sub">Satu baris = satu penempatan peserta di industri.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peserta-pkl.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST"
          action="{{ $data->exists ? route('peserta-pkl.update', $data->id) : route('peserta-pkl.store') }}" class="card">
        @csrf
        @if ($data->exists) @method('PUT') @endif

        <div class="card-head"><h2 class="card-title">Detail penempatan</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="nama_peserta">Nama peserta</label>
                    <input id="nama_peserta" name="nama_peserta" class="input" value="{{ old('nama_peserta', $data->nama_peserta) }}" required>
                    @error('nama_peserta')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="kelas">Kelas</label>
                    <input id="kelas" name="kelas" class="input" value="{{ old('kelas', $data->kelas) }}" placeholder="XI / XII" required>
                    @error('kelas')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="konsentrasi_keahlian">Konsentrasi keahlian</label>
                    <input id="konsentrasi_keahlian" name="konsentrasi_keahlian" class="input" value="{{ old('konsentrasi_keahlian', $data->konsentrasi_keahlian) }}" required>
                    @error('konsentrasi_keahlian')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="data_industri_id">Industri</label>
                    <select id="data_industri_id" name="data_industri_id" class="select">
                        <option value="">Pilih industri</option>
                        @foreach ($industriList as $industri)
                            <option value="{{ $industri->id }}" {{ old('data_industri_id', $data->data_industri_id) == $industri->id ? 'selected' : '' }}>
                                {{ $industri->nama_industri }}
                            </option>
                        @endforeach
                    </select>
                    @error('data_industri_id')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="nama_industri">Nama industri (bila tidak ada di daftar)</label>
                    <input id="nama_industri" name="nama_industri" class="input" value="{{ old('nama_industri', $data->nama_industri) }}">
                </div>
                <div class="field">
                    <label for="nama_pembimbing_1">Pembimbing I</label>
                    <input id="nama_pembimbing_1" name="nama_pembimbing_1" class="input" value="{{ old('nama_pembimbing_1', $data->nama_pembimbing_1) }}">
                </div>
                <div class="field">
                    <label for="nama_pembimbing_2">Pembimbing II</label>
                    <input id="nama_pembimbing_2" name="nama_pembimbing_2" class="input" value="{{ old('nama_pembimbing_2', $data->nama_pembimbing_2) }}">
                </div>
                <div class="field">
                    <label for="tanggal_mulai">Tanggal mulai</label>
                    <input id="tanggal_mulai" name="tanggal_mulai" type="date" class="input" value="{{ old('tanggal_mulai', $data->tanggal_mulai) }}" required>
                    @error('tanggal_mulai')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="tanggal_selesai">Tanggal selesai</label>
                    <input id="tanggal_selesai" name="tanggal_selesai" type="date" class="input" value="{{ old('tanggal_selesai', $data->tanggal_selesai) }}">
                </div>
                <div class="field">
                    <label for="tahun_pelajaran">Tahun pelajaran</label>
                    <select id="tahun_pelajaran" name="tahun_pelajaran" class="select" required>
                        <option value="">Pilih tahun</option>
                        @foreach (['2023', '2024', '2025', '2026'] as $thn)
                            <option value="{{ $thn }}" {{ old('tahun_pelajaran', $data->tahun_pelajaran) == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                        @endforeach
                    </select>
                    @error('tahun_pelajaran')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="select" required>
                        @foreach (['Belum Mulai', 'Sedang Berjalan', 'Selesai'] as $st)
                            <option value="{{ $st }}" {{ old('status', $data->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('peserta-pkl.index') }}" class="link-quiet">Batal</a>
            </div>
        </div>
    </form>
@endsection