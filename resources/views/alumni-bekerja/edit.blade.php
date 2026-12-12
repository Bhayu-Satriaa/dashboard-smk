@extends('layouts.dashboard')

@section('title', 'Edit Data Lulusan')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Edit data lulusan</h1>
            <p class="page-sub">{{ $item->nama_alumni }} · lulus {{ $item->tahun_lulus }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('alumni-bekerja.show', $item->id) }}" class="btn">Lihat detail</a>
            <a href="{{ route('alumni-bekerja.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <form method="POST" action="{{ route('alumni-bekerja.update', $item->id) }}">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-head"><h2 class="card-title">Identitas alumni</h2></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field">
                        <label for="nama_alumni">Nama alumni</label>
                        <input id="nama_alumni" name="nama_alumni" class="input" value="{{ old('nama_alumni', $item->nama_alumni) }}" required>
                        @error('nama_alumni')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="tahun_lulus">Tahun lulus</label>
                        <input id="tahun_lulus" name="tahun_lulus" class="input" maxlength="4" value="{{ old('tahun_lulus', $item->tahun_lulus) }}" required>
                    </div>
                    <div class="field">
                        <label for="jenis_kelamin">Jenis kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="select">
                            <option value="">—</option>
                            @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $v => $l)
                                <option value="{{ $v }}" {{ old('jenis_kelamin', $item->jenis_kelamin) === $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="status">Status setelah lulus</label>
                        <select id="status" name="status" class="select" required>
                            @foreach (['Bekerja', 'Melanjutkan Studi', 'Wirausaha', 'Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha', 'Pengangguran'] as $st)
                                <option value="{{ $st }}" {{ old('status', $item->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="kompetensi_keahlian">Kompetensi keahlian</label>
                        <input id="kompetensi_keahlian" name="kompetensi_keahlian" class="input" value="{{ old('kompetensi_keahlian', $item->kompetensi_keahlian) }}">
                    </div>
                    <div class="field">
                        <label for="program_keahlian">Program keahlian</label>
                        <input id="program_keahlian" name="program_keahlian" class="input" value="{{ old('program_keahlian', $item->program_keahlian) }}">
                    </div>
                    <div class="field">
                        <label for="bidang_keahlian">Bidang keahlian</label>
                        <input id="bidang_keahlian" name="bidang_keahlian" class="input" value="{{ old('bidang_keahlian', $item->bidang_keahlian) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:14px">
            <div class="card-head"><h2 class="card-title">Bekerja</h2></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field">
                        <label for="nama_perusahaan">Nama perusahaan</label>
                        <input id="nama_perusahaan" name="nama_perusahaan" class="input" value="{{ old('nama_perusahaan', $item->nama_perusahaan) }}">
                    </div>
                    <div class="field">
                        <label for="posisi">Posisi</label>
                        <input id="posisi" name="posisi" class="input" value="{{ old('posisi', $item->posisi) }}">
                    </div>
                    <div class="field">
                        <label for="masa_tunggu_bulan">Masa tunggu (bulan)</label>
                        <input id="masa_tunggu_bulan" name="masa_tunggu_bulan" type="number" min="0" class="input" value="{{ old('masa_tunggu_bulan', $item->masa_tunggu_bulan) }}">
                    </div>
                    <div class="field">
                        <label for="sesuai_keahlian">Keselarasan keahlian</label>
                        <select id="sesuai_keahlian" name="sesuai_keahlian" class="select">
                            <option value="">—</option>
                            @foreach (['Sangat Selaras', 'Selaras', 'Cukup Selaras', 'Tidak Selaras', 'Sangat Tidak Selaras'] as $v)
                                <option value="{{ $v }}" {{ old('sesuai_keahlian', $item->sesuai_keahlian) === $v ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="penghasilan_diatas_umr">Penghasilan vs UMP</label>
                        <input id="penghasilan_diatas_umr" name="penghasilan_diatas_umr" class="input" value="{{ old('penghasilan_diatas_umr', $item->penghasilan_diatas_umr) }}">
                    </div>
                    <div class="field">
                        <label for="provinsi_kerja">Provinsi kerja</label>
                        <input id="provinsi_kerja" name="provinsi_kerja" class="input" value="{{ old('provinsi_kerja', $item->provinsi_kerja) }}">
                    </div>
                    <div class="field">
                        <label for="kota_kerja">Kota kerja</label>
                        <input id="kota_kerja" name="kota_kerja" class="input" value="{{ old('kota_kerja', $item->kota_kerja) }}">
                    </div>
                    <div class="field">
                        <label for="negara_kerja">Negara kerja</label>
                        <input id="negara_kerja" name="negara_kerja" class="input" value="{{ old('negara_kerja', $item->negara_kerja) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:14px">
            <div class="card-head"><h2 class="card-title">Kuliah</h2></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field">
                        <label for="nama_pt">Nama perguruan tinggi</label>
                        <input id="nama_pt" name="nama_pt" class="input" value="{{ old('nama_pt', $item->nama_pt) }}">
                    </div>
                    <div class="field">
                        <label for="jurusan">Jurusan</label>
                        <input id="jurusan" name="jurusan" class="input" value="{{ old('jurusan', $item->jurusan) }}">
                    </div>
                    <div class="field">
                        <label for="keselarasan_studi">Keselarasan studi</label>
                        <select id="keselarasan_studi" name="keselarasan_studi" class="select">
                            <option value="">—</option>
                            @foreach (['Selaras', 'Cukup Selaras', 'Tidak Selaras'] as $v)
                                <option value="{{ $v }}" {{ old('keselarasan_studi', $item->keselarasan_studi) === $v ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:14px">
            <div class="card-head"><h2 class="card-title">Wirausaha</h2></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field">
                        <label for="nama_produk_usaha">Nama produk / usaha</label>
                        <input id="nama_produk_usaha" name="nama_produk_usaha" class="input" value="{{ old('nama_produk_usaha', $item->nama_produk_usaha) }}">
                    </div>
                    <div class="field">
                        <label for="bidang_usaha">Bidang usaha</label>
                        <input id="bidang_usaha" name="bidang_usaha" class="input" value="{{ old('bidang_usaha', $item->bidang_usaha) }}">
                    </div>
                    <div class="field">
                        <label for="jenis_usaha">Jenis usaha</label>
                        <input id="jenis_usaha" name="jenis_usaha" class="input" value="{{ old('jenis_usaha', $item->jenis_usaha) }}">
                    </div>
                    <div class="field">
                        <label for="provinsi_usaha">Provinsi usaha</label>
                        <input id="provinsi_usaha" name="provinsi_usaha" class="input" value="{{ old('provinsi_usaha', $item->provinsi_usaha) }}">
                    </div>
                    <div class="field">
                        <label for="kota_usaha">Kota usaha</label>
                        <input id="kota_usaha" name="kota_usaha" class="input" value="{{ old('kota_usaha', $item->kota_usaha) }}">
                    </div>
                    <div class="field">
                        <label for="negara_usaha">Negara usaha</label>
                        <input id="negara_usaha" name="negara_usaha" class="input" value="{{ old('negara_usaha', $item->negara_usaha) }}">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                    <a href="{{ route('alumni-bekerja.show', $item->id) }}" class="link-quiet">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection