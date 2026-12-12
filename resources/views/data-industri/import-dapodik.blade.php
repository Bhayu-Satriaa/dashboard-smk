@php
    $heading = 'Import Industri dari Dapodik';
    $desc = 'Upload file Excel dapodik yang memuat sheet "Relasi DUDI". Provinsi diisi "Kalimantan Timur" otomatis karena sheet dapodik tidak menyediakan kolomnya.';
    $action = route('data-industri.import-dapodik.preview');
    $backRoute = 'upload.index';
    $accept = '.xlsx,.xls';
    $hint = 'Format .xlsx / .xls, maksimal 10 MB.';
    $columns = [
        ['Nama', 'Nama industri / DUDI', true, 'Teks'],
        ['Bidang Usaha', 'Bidang kegiatan usaha', false, 'Teks'],
        ['Alamat', 'Alamat lengkap', false, 'Teks'],
        ['Desa Kelurahan', 'Kelurahan', false, 'Teks'],
        ['Kecamatan/ Kabupaten', 'Kecamatan atau kab/kota', false, 'Teks'],
        ['No Telpon', 'Kontak telepon', false, 'Angka/teks'],
        ['Email', 'Email industri', false, 'Email'],
    ];
@endphp
@include('partials.import-form')