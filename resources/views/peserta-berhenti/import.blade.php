@php
    $heading = 'Upload CSV Peserta Didik Berhenti';
    $desc = 'Impor massal data peserta didik berhenti memakai file CSV sesuai template.';
    $action = route('peserta-berhenti.import.preview');
    $backRoute = 'upload.index';
    $accept = '.csv';
    $template = asset('templates/template_peserta_berhenti.csv');
    $columns = [];
@endphp
@include('partials.import-form')