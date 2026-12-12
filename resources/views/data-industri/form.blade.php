@extends('layouts.dashboard')

@section('title', $data->exists ? 'Edit Data Industri' : 'Tambah Data Industri')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $data->exists ? 'Edit' : 'Tambah' }} data industri</h1>
            <p class="page-sub">Mitra DUDI untuk PKL, magang guru, dan teaching factory.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('data-industri.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST"
          action="{{ $data->exists ? route('data-industri.update', $data->id) : route('data-industri.store') }}"
          enctype="multipart/form-data" class="card">
        @csrf
        @if ($data->exists) @method('PUT') @endif

        <div class="card-head"><h2 class="card-title">Identitas industri</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="nama_industri">Nama industri</label>
                    <input id="nama_industri" name="nama_industri" class="input" value="{{ old('nama_industri', $data->nama_industri) }}" required>
                    @error('nama_industri')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="bidang_usaha">Bidang usaha</label>
                    <input id="bidang_usaha" name="bidang_usaha" class="input" value="{{ old('bidang_usaha', $data->bidang_usaha) }}">
                </div>
                <div class="field span-2">
                    <label for="alamat_industri">Alamat</label>
                    <textarea id="alamat_industri" name="alamat_industri" class="textarea" rows="3" required>{{ old('alamat_industri', $data->alamat_industri) }}</textarea>
                    @error('alamat_industri')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="kelurahan">Kelurahan</label>
                    <input id="kelurahan" name="kelurahan" class="input" value="{{ old('kelurahan', $data->kelurahan) }}">
                </div>
                <div class="field">
                    <label for="kab_kota">Kab/Kota</label>
                    <input id="kab_kota" name="kab_kota" class="input" value="{{ old('kab_kota', $data->kab_kota) }}" required>
                </div>
                <div class="field">
                    <label for="provinsi">Provinsi</label>
                    <input id="provinsi" name="provinsi" class="input" value="{{ old('provinsi', $data->provinsi ?: 'Kalimantan Timur') }}" required>
                </div>
                <div class="field">
                    <label for="email_industri">Email</label>
                    <input id="email_industri" name="email_industri" type="email" class="input" value="{{ old('email_industri', $data->email_industri) }}">
                </div>
                <div class="field">
                    <label for="no_telepon_industri">No telepon</label>
                    <input id="no_telepon_industri" name="no_telepon_industri" class="input" value="{{ old('no_telepon_industri', $data->no_telepon_industri) }}">
                </div>
                <div class="field">
                    <label for="website">Website</label>
                    <input id="website" name="website" class="input" placeholder="https://"
                           value="{{ old('website', $data->website) }}">
                </div>
                <div class="field">
                    <label for="lintang">Lintang</label>
                    <input id="lintang" name="lintang" class="input" placeholder="-0.50"
                           value="{{ old('lintang', $data->lintang) }}">
                </div>
                <div class="field">
                    <label for="bujur">Bujur</label>
                    <input id="bujur" name="bujur" class="input" placeholder="117.14"
                           value="{{ old('bujur', $data->bujur) }}">
                </div>
                <div class="field span-2">
                    <label for="file_csv">Dokumen pendukung (CSV, opsional)</label>
                    <input id="file_csv" name="file_csv" type="file" accept=".csv" class="input" style="padding-top:6px">
                    <span class="hint">Maksimal 2 MB. Kosongkan bila tidak ingin mengubah.</span>
                    @error('file_csv')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('data-industri.index') }}" class="link-quiet">Batal</a>
            </div>
        </div>
    </form>
@endsection