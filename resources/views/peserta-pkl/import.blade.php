@php
    $heading = 'Upload CSV Peserta PKL';
    $desc = 'Cara lama: impor CSV dengan kolom tetap. Untuk data dapodik gunakan tombol Import Dapodik.';
    $action = route('peserta-pkl.import.preview');
    $backRoute = 'upload.index';
    $accept = '.csv';
    $template = asset('templates/template_peserta_pkl.csv');
    $columns = [
        ['nama_peserta', 'Nama peserta', true, 'Teks'],
        ['kelas', 'Kelas', true, 'XI / XII'],
        ['konsentrasi_keahlian', 'Jurusan', true, 'Teks'],
        ['nama_industri', 'Industri tempat PKL', true, 'Teks'],
        ['tanggal_mulai', 'Tanggal mulai', true, 'YYYY-MM-DD'],
        ['tanggal_selesai', 'Tanggal selesai', false, 'YYYY-MM-DD'],
        ['tahun_pelajaran', 'Tahun pelajaran', true, '2023–2026'],
        ['status', 'Status PKL', true, 'Belum Mulai / Sedang Berjalan / Selesai'],
    ];
@endphp
@include('partials.import-form')