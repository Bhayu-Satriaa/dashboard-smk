@php
    $heading = 'Import PKL dari Dapodik';
    $desc = 'Upload file Excel dapodik yang memuat sheet "Praktek Industri" (menu Pusat Unduhan → Profil Detail). Kolom dibaca lewat nama header, jadi urutan kolom boleh berbeda antar versi dapodik.';
    $action = route('peserta-pkl.import-dapodik.preview');
    $backRoute = 'upload.index';
    $accept = '.xlsx,.xls';
    $hint = 'Format .xlsx / .xls, maksimal 10 MB.';
    $columns = [
        ['Nama DUDI', 'Nama industri tempat PKL', true, 'Teks'],
        ['Tanggal Mulai', 'Awal pelaksanaan PKL', true, 'Tanggal'],
        ['Tanggal Selesai', 'Akhir pelaksanaan PKL', false, 'Tanggal'],
        ['Nama Pembimbing I', 'Pembimbing dari industri', false, 'Teks'],
        ['Nama Pembimbing II', 'Pembimbing pendamping', false, 'Teks'],
        ['Nama Siswa', 'Nama peserta PKL', true, 'Teks'],
        ['Rombel Siswa', 'Kelas + konsentrasi, mis. "XII PPLG 2"', true, 'Teks'],
    ];
@endphp
@include('partials.import-form')