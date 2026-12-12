@php
    $heading = 'Upload Excel Tracer Study';
    $desc = 'Unggah file Excel hasil pengisian tracer study alumni. Kolom dikenali lewat nama header, bukan urutan kolom.';
    $action = route('alumni-bekerja.import-excel.preview');
    $backRoute = 'upload.index';
    $accept = '.xlsx,.xls';
    $hint = 'Format .xlsx / .xls, maksimal 10 MB.';
    $columns = [
        ['Nama Alumni', 'Nama lengkap alumni', true, 'Teks'],
        ['Tahun Lulus', 'Tahun kelulusan', true, '4 digit'],
        ['Status', 'Bekerja / Kuliah / Wirausaha / Belum bekerja', true, 'Teks'],
        ['Nama Perusahaan', 'Tempat kerja', false, 'Teks'],
        ['Posisi', 'Jabatan', false, 'Teks'],
        ['Masa Tunggu', 'Bulan sampai dapat kerja', false, 'Angka'],
    ];
@endphp
@include('partials.import-form')