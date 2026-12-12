@extends('layouts.dashboard')

@section('title', 'Unggah File Dapodik')

@section('content')
    @php
        $ic = fn (string $name) => \App\Support\Icons::svg($name);
        $isProfil = $kind === 'profil';
    @endphp

    <div class="page-head">
        <div>
            <p class="page-eyebrow">
                <a href="{{ route('upload.index', ['tahun' => $tahun]) }}" class="row-link">Upload Data</a>
                <span class="muted"> / {{ $isProfil ? 'File Profil' : 'File Sekolah' }}</span>
            </p>
            <h1 class="page-title">Unggah {{ $isProfil ? 'File Profil Sekolah' : 'File Sekolah' }}</h1>
            <p class="page-sub">
                {{ $isProfil
                    ? 'File profil dari Dapodik (menu Profil Sekolah → unduh). Satu file berisi beberapa sheet sekaligus.'
                    : 'File sekolah dari Dapodik (Pusat Unduhan). Satu file berisi beberapa sheet sekaligus.' }}
            </p>
            <p class="page-sub">
                Tahun ajaran: <strong class="mono">{{ $tahun }}</strong>
                <a href="{{ route('dapodik.import.form', ['kind' => $kind, 'tahun' => $tahunList[1] ?? $tahun]) }}" class="row-link" style="margin-left:8px">Ganti</a>
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Sheet yang akan dibaca</h2>
            <span class="small muted mono">{{ count($sheets) }} sheet</span>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:52px">No</th>
                        <th>Sheet dapodik</th>
                        <th>Masuk ke halaman</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sheets as $i => $sheet)
                        <tr>
                            <td class="mono muted">{{ $i + 1 }}</td>
                            <td class="strong mono">{{ $sheet['sheet'][0] }}</td>
                            <td>
                                {{ $sheet['label'] }}
                                @unless ($sheet['shown'] ?? true)
                                    <span class="sheet-tag">arsip</span>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <form method="POST" action="{{ route('dapodik.import.preview', $kind) }}"
          enctype="multipart/form-data" class="card" style="margin-top:14px">
        @csrf
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <div class="card-head">
            <h2 class="card-title">Pilih file</h2>
            <span class="small muted">.xlsx / .xls · maks 20 MB</span>
        </div>
        <div class="card-body">
            <div class="field">
                <label for="file">File excel dapodik</label>
                <input id="file" class="input" type="file" name="file" accept=".xlsx,.xls" required>
                @error('file')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="alert alert-info" style="margin-top:14px">
                {!! $ic('info') !!}
                <span>
                    Data tahun ajaran <strong>{{ $tahun }}</strong> akan <strong>diganti</strong> dengan isi file.
                    Data tahun ajaran lain tidak tersentuh.
                    Kolom dibaca lewat nama header, jadi versi dapodik berbeda tetap terbaca.
                </span>
            </div>
        </div>
        <div class="card-foot">
            <a href="{{ route('upload.index') }}" class="btn btn-quiet">Batal</a>
            <button type="submit" class="btn btn-primary">{!! $ic('upload') !!} Baca file</button>
        </div>
    </form>
@endsection