@php
    $heading = 'Upload CSV Tracer Study';
    $desc = 'Impor massal data penelusuran alumni memakai file CSV.';
    $action = route('alumni-bekerja.import.preview');
    $backRoute = 'upload.index';
    $accept = '.csv';
    $template = asset('templates/template_alumni_bekerja.csv');
    $columns = [
        ['nama_alumni', 'Nama alumni', true, 'Teks'],
        ['tahun_lulus', 'Tahun lulus', true, '4 digit'],
        ['nama_perusahaan', 'Perusahaan', false, 'Teks'],
        ['posisi', 'Posisi', false, 'Teks'],
        ['status', 'Status setelah lulus', true, 'Teks'],
        ['masa_tunggu_bulan', 'Masa tunggu (bulan)', false, 'Angka'],
        ['sesuai_keahlian', 'Keselarasan keahlian', false, 'Teks'],
        ['penghasilan_diatas_umr', 'Penghasilan vs UMP', false, 'Teks'],
        ['nama_pt', 'Perguruan tinggi', false, 'Teks'],
        ['jurusan', 'Jurusan', false, 'Teks'],
    ];
@endphp
@include('partials.import-form')