@extends('layouts.dashboard')

@section('title', 'Panduan Ambil Data')

@section('content')
    @php $ic = fn (string $name) => \App\Support\Icons::svg($name); @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">Panduan ambil data dapodik</h1>
            <p class="page-sub">Langkah unduh file excel dari aplikasi Dapodik sekolah, sebelum diunggah di halaman Upload Data.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('upload.index') }}" class="btn btn-primary">{!! $ic('upload') !!} Ke halaman Upload Data</a>
        </div>
    </div>

    <div class="card" style="margin-bottom:14px">
        <div class="card-head">
            <h2 class="card-title">Persiapan</h2>
        </div>
        <div class="card-body">
            <div class="definisi">
                <div>
                    <dt>Login ke aplikasi Dapodik</dt>
                    <dd>Pakai akun operator sekolah di aplikasi <strong>Dapodik</strong> (bukan akun BKK ini). Buka Dapodik di komputer sekolah, pilih tahun pelajaran yang sedang berjalan (contoh: <span class="mono">2026/2027 Gasal</span>).</dd>
                </div>
                <div>
                    <dt>Yang diunduh</dt>
                    <dd>4 file excel: <span class="mono">daftar_pd-…xlsx</span>, <span class="mono">sekolah_smk_-…xlsx</span>, <span class="mono">profil-…xlsx</span>, dan <span class="mono">export_responden_alumni_satpen_…xlsx</span> (tracer alumni).</dd>
                </div>
                <div>
                    <dt>Urutan upload</dt>
                    <dd>File <strong>daftar_pd</strong> (peserta didik) diunggah paling dulu, baru file sekolah/profil, terakhir tracer alumni. Data siswa dipakai untuk mencocokkan siswa PKL.</dd>
                </div>
            </div>
        </div>
    </div>

    {{-- STEP 1 --}}
    <div class="card" style="margin-bottom:14px">
        <div class="card-head">
            <h2 class="card-title">1 · File Daftar Peserta Didik (<span class="mono">daftar_pd-*.xlsx</span>)</h2>
            <span class="chip chip-info">Screenshot contoh</span>
        </div>
        <div class="card-body">
            <ol class="panduan-steps">
                <li>Di sidebar kiri Dapodik, klik menu <strong>Peserta Didik</strong>, lalu pilih submenu <strong>Peserta Didik</strong> (yang disorot biru muda).</li>
                <li>Di bawah tabel, klik tombol <strong>Unduh</strong>.</li>
                <li>Pilih <strong>Daftar PD</strong> pada menu yang muncul → file <span class="mono">daftar_pd-&lt;NAMA SEKOLAH&gt;-&lt;tanggal&gt;.xlsx</span> akan terunduh.</li>
                <li>Unggah file itu di halaman <a href="{{ route('upload.index') }}" class="row-link">Upload Data</a> → kartu <strong>1</strong>.</li>
            </ol>

            <figure class="panduan-figure">
                <img src="{{ asset('img/panduan/dapodik-peserta-didik.png') }}" alt="Contoh langkah ambil Daftar Peserta Didik di Dapodik" loading="lazy">
                <figcaption>Tampilan Dapodik: menu Peserta Didik → tombol Unduh → pilih "Daftar PD".</figcaption>
            </figure>

            <details class="panduan-detail">
                <summary>Gambar lebih besar / buka di tab baru</summary>
                <p class="small muted">Klik kanan gambar → buka di tab baru untuk zoom, atau <a href="{{ asset('img/panduan/dapodik-peserta-didik.png') }}" target="_blank" rel="noopener" class="row-link">buka gambar asli</a>.</p>
            </details>
        </div>
    </div>

    {{-- STEP 2 --}}
    <div class="card" style="margin-bottom:14px">
        <div class="card-head">
            <h2 class="card-title">2 · File Data Sekolah (<span class="mono">sekolah_smk_-*.xlsx</span>)</h2>
            <span class="chip">Contoh gambar menyusul</span>
        </div>
        <div class="card-body">
            <ol class="panduan-steps">
                <li>Masih di aplikasi Dapodik, buka menu <strong>Tarik Data</strong> → bagian <strong>Unduhan</strong>.</li>
                <li>Unduh file data sekolah (berisi sheet <strong>Relasi DUDI</strong>, <strong>MoU Kerjasama</strong>, <strong>Praktek Industri</strong>, <strong>Unit Produksi</strong>, <strong>Kompetensi Keahlian</strong>).</li>
                <li>Unggah di Upload Data → kartu <strong>2</strong>.</li>
            </ol>
            <p class="small muted">Kirim screenshot halaman ini ke admin, nanti petunjuk panah merahnya ditambahkan seperti langkah 1.</p>
        </div>
    </div>

    {{-- STEP 3 --}}
    <div class="card" style="margin-bottom:14px">
        <div class="card-head">
            <h2 class="card-title">3 · File Profil Sekolah (<span class="mono">profil-*.xlsx</span>)</h2>
            <span class="chip">Contoh gambar menyusul</span>
        </div>
        <div class="card-body">
            <ol class="panduan-steps">
                <li>Di menu <strong>Tarik Data</strong> → <strong>Unduhan</strong>, pilih unduhan profil sekolah (sheet <strong>PTK</strong>, <strong>Rombel</strong>, <strong>Profil Sekolah</strong>, statistic peserta didik).</li>
                <li>Unggah di Upload Data → kartu <strong>3</strong>.</li>
            </ol>
        </div>
    </div>

    {{-- STEP 4 --}}
    <div class="card">
        <div class="card-head">
            <h2 class="card-title">4 · File Tracer Alumni (<span class="mono">export_responden_alumni_satpen_*.xlsx</span>)</h2>
            <span class="chip">Contoh gambar menyusul</span>
        </div>
        <div class="card-body">
            <ol class="panduan-steps">
                <li>Buka tautan tracer study yang diberikan Dinas Pendidikan (atau menu tracer di aplikasi).</li>
                <li>Export <strong>responden alumni</strong> untuk sekolah Anda → file <span class="mono">export_responden_alumni_satpen_…xlsx</span>.</li>
                <li>Unggah di Upload Data → kartu <strong>4</strong>.</li>
            </ol>
        </div>
    </div>
@endsection
