@extends('layouts.dashboard')

@section('title', ($data->exists ? 'Edit' : 'Tambah') . ' Peserta Berhenti')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $data->exists ? 'Edit' : 'Tambah' }} peserta berhenti</h1>
            <p class="page-sub">Catatan siswa berhenti, keluar, atau pindah sekolah.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peserta-berhenti.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST"
          action="{{ $data->exists ? route('peserta-berhenti.update', $data->id) : route('peserta-berhenti.store') }}" class="card">
        @csrf
        @if ($data->exists) @method('PUT') @endif

        <div class="card-head"><h2 class="card-title">Detail siswa</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label for="nama_peserta">Nama peserta</label>
                    <input id="nama_peserta" name="nama_peserta" class="input" value="{{ old('nama_peserta', $data->nama_peserta) }}" required>
                    @error('nama_peserta')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="kelas">Kelas</label>
                    <input id="kelas" name="kelas" class="input" value="{{ old('kelas', $data->kelas) }}" placeholder="X, XI, XII" required>
                    @error('kelas')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="konsentrasi_keahlian">Konsentrasi keahlian</label>
                    <input id="konsentrasi_keahlian" name="konsentrasi_keahlian" class="input" value="{{ old('konsentrasi_keahlian', $data->konsentrasi_keahlian) }}" required>
                    @error('konsentrasi_keahlian')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="tahun_ajaran">Tahun ajaran</label>
                    <input id="tahun_ajaran" name="tahun_ajaran" class="input" value="{{ old('tahun_ajaran', $data->tahun_ajaran) }}" placeholder="2025/2026" required>
                    @error('tahun_ajaran')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="select" required>
                        <option value="">Pilih status</option>
                        @foreach (['Berhenti', 'Keluar', 'Pindah'] as $st)
                            <option value="{{ $st }}" {{ old('status', $data->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field span-2">
                    <label for="alasan">Alasan</label>
                    <textarea id="alasan" name="alasan" class="textarea" rows="3" required>{{ old('alasan', $data->alasan) }}</textarea>
                    @error('alasan')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('peserta-berhenti.index') }}" class="link-quiet">Batal</a>
            </div>
        </div>
    </form>
@endsection