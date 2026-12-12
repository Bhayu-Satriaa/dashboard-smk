@php
    $heading = 'Upload CSV Peserta Didik Aktif';
    $desc = 'Cara lama: rekap jumlah siswa per tahun ajaran. Untuk data per siswa gunakan Import Excel Dapodik.';
    $action = route('peserta-aktif.import.preview');
    $backRoute = 'upload.index';
    $accept = '.csv';
    $template = asset('templates/template_peserta_aktif.csv');
    $columns = [
        ['tahun_ajaran', 'Tahun ajaran', true, '2025/2026'],
        ['jumlah_kelas_x', 'Jumlah kelas X', true, 'Angka'],
        ['jumlah_kelas_xi', 'Jumlah kelas XI', true, 'Angka'],
        ['jumlah_kelas_xii', 'Jumlah kelas XII', true, 'Angka'],
    ];
@endphp
@include('partials.import-form')