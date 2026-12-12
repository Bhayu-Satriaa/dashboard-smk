@php
    $heading = 'Upload CSV Keseluruhan Peserta Didik';
    $desc = 'Impor massal data keseluruhan peserta didik memakai file CSV sesuai template.';
    $action = route('peserta-keseluruhan.import.preview');
    $backRoute = 'upload.index';
    $accept = '.csv';
    $template = asset('templates/template_peserta_keseluruhan.csv');
    $columns = [];
@endphp
@include('partials.import-form')