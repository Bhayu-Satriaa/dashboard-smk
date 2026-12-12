@php
    $heading = 'Upload CSV Peserta Didik Mengulang';
    $desc = 'Impor massal data peserta didik mengulang memakai file CSV sesuai template.';
    $action = route('peserta-mengulang.import.preview');
    $backRoute = 'upload.index';
    $accept = '.csv';
    $template = asset('templates/template_peserta_mengulang.csv');
    $columns = [];
@endphp
@include('partials.import-form')