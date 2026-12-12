@php
    $heading = 'Upload CSV Data Industri';
    $desc = 'Cara lama: impor CSV dengan kolom tetap. Untuk data dapodik gunakan tombol Import Dapodik.';
    $action = route('data-industri.import.preview');
    $backRoute = 'upload.index';
    $accept = '.csv';
    $template = asset('templates/template_data_industri.csv');
    $columns = [
        ['nama_industri', 'Nama industri', true, 'Teks'],
        ['bidang_usaha', 'Bidang usaha', false, 'Teks'],
        ['alamat_industri', 'Alamat', true, 'Teks'],
        ['kelurahan', 'Kelurahan', false, 'Teks'],
        ['kab_kota', 'Kab/Kota', true, 'Teks'],
        ['provinsi', 'Provinsi', true, 'Teks'],
        ['email_industri', 'Email', false, 'Email'],
        ['no_telepon_industri', 'Telepon', false, 'Teks'],
    ];
@endphp
@include('partials.import-form')