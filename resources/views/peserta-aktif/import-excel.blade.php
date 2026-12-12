@php
    $heading = 'Import Peserta Didik dari Dapodik';
    $desc = 'Upload file "Daftar Peserta Didik" hasil unduhan dapodik. Kolom dikenali lewat nama header (termasuk header bertingkat seperti "Data Ayah" + "Nama"), jadi urutan kolom boleh berbeda antar versi.';
    $action = route('peserta-aktif.import-excel.preview');
    $backRoute = 'upload.index';
    $accept = '.xlsx,.xls';
    $tahun = \App\Support\TahunAjaran::normal((string) request()->query('tahun', '')) ?? \App\Support\TahunAjaran::berjalan();
    $hint = 'Format .xlsx / .xls, maksimal 10 MB. Import mengganti data tahun ajaran ' . $tahun . ' saja; tahun lain tetap tersimpan.';
    $columns = [
        ['Nama', 'Nama peserta didik', true, 'Teks'],
        ['NISN', 'Nomor induk siswa nasional', true, '10 digit'],
        ['NIPD', 'Nomor induk peserta didik', false, 'Teks'],
        ['JK', 'Jenis kelamin (L/P)', false, 'L / P'],
        ['Tanggal Lahir', 'Tanggal lahir', false, 'Tanggal'],
        ['Rombel Saat Ini', 'Kelas + konsentrasi, mis. "XII TJKT 3"', true, 'Teks'],
        ['Data Ayah / Ibu / Wali', 'Nama, pekerjaan, penghasilan, NIK', false, 'Teks'],
    ];
@endphp
@include('partials.import-form')