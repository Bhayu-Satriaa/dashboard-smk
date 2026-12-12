@extends('layouts.dashboard')

@section('title', $data->exists ? 'Edit Guru Magang' : 'Tambah Guru Magang')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $data->exists ? 'Edit' : 'Tambah' }} guru magang industri</h1>
            <p class="page-sub">Data penempatan guru produktif di industri mitra.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('guru-magang.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST" action="{{ $data->exists ? route('guru-magang.update', $data->id) : route('guru-magang.store') }}" class="card" enctype="multipart/form-data">
        @csrf
        @if ($data->exists) @method('PUT') @endif

        <div class="card-head"><h2 class="card-title">Detail magang</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="nama_guru">Nama guru</label>
                    <input id="nama_guru" name="nama_guru" class="input" value="{{ old('nama_guru', $data->nama_guru) }}" required>
                    @error('nama_guru')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="nama_perusahaan">Nama perusahaan</label>
                    <input id="nama_perusahaan" name="nama_perusahaan" class="input" value="{{ old('nama_perusahaan', $data->nama_perusahaan) }}" required>
                    @error('nama_perusahaan')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field span-2">
                    <label for="alamat_perusahaan">Alamat perusahaan</label>
                    <textarea id="alamat_perusahaan" name="alamat_perusahaan" class="textarea" rows="3" required>{{ old('alamat_perusahaan', $data->alamat_perusahaan) }}</textarea>
                    @error('alamat_perusahaan')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="kab_kota_perusahaan">Kab/Kota</label>
                    <input id="kab_kota_perusahaan" name="kab_kota_perusahaan" class="input" value="{{ old('kab_kota_perusahaan', $data->kab_kota_perusahaan) }}" required>
                </div>
                <div class="field">
                    <label for="provinsi_perusahaan">Provinsi</label>
                    <input id="provinsi_perusahaan" name="provinsi_perusahaan" class="input" value="{{ old('provinsi_perusahaan', $data->provinsi_perusahaan) }}" required>
                </div>
                <div class="field">
                    <label for="durasi_magang">Durasi magang</label>
                    <input id="durasi_magang" name="durasi_magang" class="input" value="{{ old('durasi_magang', $data->durasi_magang) }}" placeholder="Contoh: 3 bulan">
                </div>
                <div class="field">
                    <label for="tanggal_mulai">Tanggal mulai magang <span class="req">*</span></label>
                    <input id="tanggal_mulai" name="tanggal_mulai" type="date" class="input" required
                           value="{{ old('tanggal_mulai', optional($data->tanggal_mulai)->format('Y-m-d')) }}">
                    @error('tanggal_mulai')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="tanggal_selesai">Tanggal selesai magang <span class="req">*</span></label>
                    <input id="tanggal_selesai" name="tanggal_selesai" type="date" class="input" required
                           value="{{ old('tanggal_selesai', optional($data->tanggal_selesai)->format('Y-m-d')) }}">
                    @error('tanggal_selesai')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="email_perusahaan">Email perusahaan</label>
                    <input id="email_perusahaan" name="email_perusahaan" type="email" class="input" value="{{ old('email_perusahaan', $data->email_perusahaan) }}">
                </div>
                <div class="field">
                    <label for="no_telepon_perusahaan">No telepon</label>
                    <input id="no_telepon_perusahaan" name="no_telepon_perusahaan" class="input" value="{{ old('no_telepon_perusahaan', $data->no_telepon_perusahaan) }}">
                </div>
            </div>

        </div>

        <div class="card-head" style="border-top:1px solid var(--line)"><h2 class="card-title">Berkas magang</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="surat_tugas">Surat tugas magang</label>
                    <input id="surat_tugas" name="surat_tugas" type="file" class="input" accept=".pdf,.jpg,.jpeg,.png">
                    <span class="hint">PDF atau gambar, maks 5 MB.</span>
                    @if ($data->exists && $data->surat_tugas)
                        <a href="{{ \App\Support\Berkas::url($data->surat_tugas) }}" target="_blank" class="link-quiet">Lihat surat tugas tersimpan</a>
                    @endif
                    @error('surat_tugas')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="sertifikat">Sertifikat magang</label>
                    <input id="sertifikat" name="sertifikat" type="file" class="input" accept=".pdf,.jpg,.jpeg,.png">
                    <span class="hint">PDF atau gambar, maks 5 MB.</span>
                    @if ($data->exists && $data->sertifikat)
                        <a href="{{ \App\Support\Berkas::url($data->sertifikat) }}" target="_blank" class="link-quiet">Lihat sertifikat tersimpan</a>
                    @endif
                    @error('sertifikat')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('guru-magang.index') }}" class="link-quiet">Batal</a>
            </div>
        </div>
    </form>
@endsection