@extends('layouts.dashboard')

@section('title', $data->exists ? 'Edit Guru Tamu' : 'Tambah Guru Tamu')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $data->exists ? 'Edit' : 'Tambah' }} guru tamu</h1>
            <p class="page-sub">Praktisi industri yang mengajar di sekolah.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('guru-tamu.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST" action="{{ $data->exists ? route('guru-tamu.update', $data->id) : route('guru-tamu.store') }}" class="card" enctype="multipart/form-data">
        @csrf
        @if ($data->exists) @method('PUT') @endif

        <div class="card-head"><h2 class="card-title">Detail guru tamu</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="nama_guru_tamu">Nama guru tamu</label>
                    <input id="nama_guru_tamu" name="nama_guru_tamu" class="input" value="{{ old('nama_guru_tamu', $data->nama_guru_tamu) }}" required>
                    @error('nama_guru_tamu')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="tahun">Tahun</label>
                    <input id="tahun" name="tahun" type="number" min="2020" max="2030" class="input" value="{{ old('tahun', $data->tahun) }}" required>
                </div>
                <div class="field span-2">
                    <label for="kebutuhan_guru_tamu">Kebutuhan guru tamu</label>
                    <textarea id="kebutuhan_guru_tamu" name="kebutuhan_guru_tamu" class="textarea" rows="3">{{ old('kebutuhan_guru_tamu', $data->kebutuhan_guru_tamu) }}</textarea>
                </div>
                <div class="field">
                    <label for="jumlah_guru_tamu">Jumlah guru tamu</label>
                    <input id="jumlah_guru_tamu" name="jumlah_guru_tamu" type="number" min="0" class="input" value="{{ old('jumlah_guru_tamu', $data->jumlah_guru_tamu) }}">
                </div>
                <div class="field">
                    <label for="jumlah_capaian_pembelajaran">Jumlah capaian pembelajaran</label>
                    <input id="jumlah_capaian_pembelajaran" name="jumlah_capaian_pembelajaran" type="number" min="0" class="input" value="{{ old('jumlah_capaian_pembelajaran', $data->jumlah_capaian_pembelajaran) }}">
                </div>
                <div class="field">
                    <label for="jumlah_jam_pelajaran">Jumlah jam pelajaran</label>
                    <input id="jumlah_jam_pelajaran" name="jumlah_jam_pelajaran" type="number" min="0" class="input" value="{{ old('jumlah_jam_pelajaran', $data->jumlah_jam_pelajaran) }}">
                </div>
                <div class="field span-2">
                    <label for="materi_pembahasan">Materi pembahasan guru tamu</label>
                    <textarea id="materi_pembahasan" name="materi_pembahasan" class="textarea" rows="3"
                              placeholder="Contoh: Dasar instalasi jaringan fiber optik">{{ old('materi_pembahasan', $data->materi_pembahasan) }}</textarea>
                    @error('materi_pembahasan')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field span-2">
                    <label for="dokumentasi">Dokumentasi kegiatan</label>
                    <input id="dokumentasi" name="dokumentasi" type="file" class="input" accept=".pdf,.jpg,.jpeg,.png">
                    <span class="hint">Foto/PDF dokumentasi kegiatan, maks 5 MB.</span>
                    @if ($data->exists && $data->dokumentasi)
                        <a href="{{ \App\Support\Berkas::url($data->dokumentasi) }}" target="_blank" class="link-quiet">Lihat dokumentasi tersimpan</a>
                    @endif
                    @error('dokumentasi')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('guru-tamu.index') }}" class="link-quiet">Batal</a>
            </div>
        </div>
    </form>
@endsection