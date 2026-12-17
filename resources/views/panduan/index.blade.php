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

    {{-- STEP 2 & 3 --}}
    <div class="card" style="margin-bottom:14px">
        <div class="card-head">
            <h2 class="card-title">2 · File Data Sekolah (<span class="mono">sekolah_smk_-*.xlsx</span>) &amp; Profil Sekolah (<span class="mono">profil-*.xlsx</span>)</h2>
            <span class="chip chip-info">Satu halaman, dua file</span>
        </div>
        <div class="card-body">
            <ol class="panduan-steps">
                <li>Di sidebar Dapodik, klik <strong>Pusat Unduhan</strong>.</li>
                <li>Pilih tab <strong>Manajemen</strong>.</li>
                <li>Klik <strong>Unduh</strong> pada kartu <strong>Profil Detail</strong> → file <span class="mono">sekolah_smk_-&lt;NAMA SEKOLAH&gt;-&lt;tanggal&gt;.xlsx</span> (sheet: Relasi DUDI, MoU Kerjasama, Praktek Industri, Unit Produksi, Kompetensi Keahlian) → unggah ke Upload Data <strong>kartu 2</strong>.</li>
                <li>Klik <strong>Unduh</strong> pada kartu <strong>Profil</strong> → file <span class="mono">profil-&lt;NAMA SEKOLAH&gt;-&lt;tanggal&gt;.xlsx</span> (sheet: Profil Sekolah, PTK, Peserta Didik, Rombongan Belajar) → unggah ke Upload Data <strong>kartu 3</strong>.</li>
                <li>Kartu <strong>Absensi Peserta Didik</strong> tidak perlu diunduh.</li>
            </ol>

            <figure class="panduan-figure">
                <img src="{{ asset('img/panduan/dapodik-pusat-unduhan.png') }}" alt="Contoh langkah unduh Profil dan Profil Detail di Pusat Unduhan Dapodik" loading="lazy">
                <figcaption>Pusat Unduhan → tab Manajemen: unduh "Profil Detail" (kartu 2) dan "Profil" (kartu 3).</figcaption>
            </figure>

            <details class="panduan-detail">
                <summary>Gambar lebih besar / buka di tab baru</summary>
                <p class="small muted">Klik kanan gambar → buka di tab baru untuk zoom, atau <a href="{{ asset('img/panduan/dapodik-pusat-unduhan.png') }}" target="_blank" rel="noopener" class="row-link">buka gambar asli</a>.</p>
            </details>
        </div>
    </div>

    {{-- STEP 3: TRACER --}}
    <div class="card">
        <div class="card-head">
            <h2 class="card-title">3 · File Tracer Alumni (<span class="mono">export_responden_alumni_satpen_*.xlsx</span>) · kartu 4</h2>
            <span class="chip chip-info">2 gambar</span>
        </div>
        <div class="card-body">
            <ol class="panduan-steps">
                <li>Buka <strong>https://tracervokasi.kemendikdasmen.go.id/login</strong>.</li>
                <li>Pilih peran <strong>SMK</strong>, isi <strong>Surel DAPODIK</strong> (email operator yang terdaftar di Dapodik) dan <strong>NPSN</strong> sekolah, lalu klik <strong>Masuk &amp; Mulai Survey</strong>.</li>
                <li>Di dashboard, pilih <strong>Tahun Lulus</strong> (dropdown kiri, satu angkatan per file).</li>
                <li>Pilih <strong>Tahun Tracer</strong> (dropdown kanan).</li>
                <li>Klik tombol biru <strong>FILTER</strong>.</li>
                <li>Klik tombol hijau <strong>Unduh Hasil</strong>. File <span class="mono">export_responden_alumni_satpen_&lt;id&gt;.xlsx</span> terunduh. Ulangi untuk setiap tahun lulus.</li>
                <li>Unggah di Upload Data <strong>kartu 4</strong>. (Tombol merah "Unduh Data" di tabel bukan ini — itu daftar progress pengisian.)</li>
            </ol>

            <figure class="panduan-figure" style="margin-bottom:12px">
                <img src="{{ asset('img/panduan/tracer-login.png') }}" alt="Halaman login Tracer Study Vokasi" loading="lazy">
                <figcaption>Login tracer: peran SMK → Surel DAPODIK → NPSN → Masuk &amp; Mulai Survey.</figcaption>
            </figure>

            <figure class="panduan-figure">
                <img src="{{ asset('img/panduan/tracer-unduh.png') }}" alt="Dashboard tracer: pilih tahun lulus lalu Unduh Hasil" loading="lazy">
                <figcaption>Dashboard tracer: Tahun Lulus (kiri) → Tahun Tracer (kanan) → FILTER → Unduh Hasil.</figcaption>
            </figure>

            <details class="panduan-detail">
                <summary>Gambar lebih besar / buka di tab baru</summary>
                <p class="small muted">
                    <a href="{{ asset('img/panduan/tracer-login.png') }}" target="_blank" rel="noopener" class="row-link">Buka gambar login</a> ·
                    <a href="{{ asset('img/panduan/tracer-unduh.png') }}" target="_blank" rel="noopener" class="row-link">Buka gambar dashboard</a>
                </p>
            </details>
        </div>
    </div>
@endsection
