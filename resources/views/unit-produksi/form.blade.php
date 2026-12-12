@extends('layouts.dashboard')

@section('title', $data->exists ? 'Edit Unit Produksi / TEFA' : 'Tambah Unit Produksi / TEFA')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $data->exists ? 'Edit' : 'Tambah' }} unit produksi / TEFA</h1>
            <p class="page-sub">Unit usaha sekolah atau teaching factory.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('unit-produksi.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST"
          action="{{ $data->exists ? route('unit-produksi.update', $data->id) : route('unit-produksi.store') }}" class="card">
        @csrf
        @if ($data->exists) @method('PUT') @endif

        <div class="card-head"><h2 class="card-title">Detail unit</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label for="nama_unit_produksi">Nama unit produksi</label>
                    <input id="nama_unit_produksi" name="nama_unit_produksi" class="input" value="{{ old('nama_unit_produksi', $data->nama_unit_produksi) }}" required>
                    @error('nama_unit_produksi')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="jenis">Jenis</label>
                    <select id="jenis" name="jenis" class="select" required>
                        @foreach (['UP' => 'Unit Produksi (UP)', 'TEFA' => 'Teaching Factory (TEFA)'] as $val => $label)
                            <option value="{{ $val }}" {{ old('jenis', $data->jenis ?: 'UP') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="tahun">Tahun</label>
                    <input id="tahun" name="tahun" class="input" value="{{ old('tahun', $data->tahun) }}" placeholder="2025/2026">
                </div>
                <div class="field">
                    <label for="kompetensi_keahlian">Kompetensi keahlian</label>
                    <input id="kompetensi_keahlian" name="kompetensi_keahlian" class="input" value="{{ old('kompetensi_keahlian', $data->kompetensi_keahlian) }}">
                </div>
                <div class="field">
                    <label for="kelompok_produksi">Kelompok produksi</label>
                    <input id="kelompok_produksi" name="kelompok_produksi" class="input" value="{{ old('kelompok_produksi', $data->kelompok_produksi) }}">
                </div>
                <div class="field span-2">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" class="textarea" rows="3">{{ old('keterangan', $data->keterangan) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('unit-produksi.index') }}" class="link-quiet">Batal</a>
            </div>
        </div>
    </form>
@endsection