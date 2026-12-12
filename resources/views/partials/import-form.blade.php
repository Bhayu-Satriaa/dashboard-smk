{{-- Partial: halaman form upload import.
     Variabel: $heading, $desc, $action, $columns (array of [kolom, keterangan, wajib, format]), $template (opsional URL), $backRoute --}}
@extends('layouts.dashboard')

@section('title', $heading)

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $heading }}</h1>
            <p class="page-sub">{{ $desc }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route($backRoute, isset($tahun) ? ['tahun' => $tahun] : []) }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <div class="card" style="max-width:760px">
        <div class="card-head">
            <h2 class="card-title">Pilih file</h2>
            @if (!empty($template))
                <a href="{{ $template }}" download class="link-quiet">Unduh template</a>
            @endif
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf

                @isset($tahun)
                    <div class="field">
                        <label for="tahun">Tahun ajaran</label>
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <input id="tahun" class="input" type="text" value="{{ $tahun }}" disabled>
                        <span class="hint">Data tahun ajaran ini yang akan diganti. Tahun lain tetap tersimpan.</span>
                    </div>
                @endisset

                <div class="field">
                    <label for="file">File</label>
                    <input id="file" type="file" name="file" class="input" style="padding-top:6px" required
                           accept="{{ $accept ?? '.csv' }}">
                    <span class="hint">{{ $hint ?? 'Maksimal 2 MB. Simpan sebagai CSV UTF-8.' }}</span>
                    @error('file')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Upload &amp; preview</button>
                    <a href="{{ route($backRoute) }}" class="link-quiet">Batal</a>
                </div>
            </form>
        </div>
    </div>

    @if (!empty($columns))
        <div class="card" style="max-width:760px;margin-top:14px">
            <div class="card-head"><h2 class="card-title">Format kolom</h2></div>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Kolom</th>
                            <th>Keterangan</th>
                            <th>Wajib</th>
                            <th>Format</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($columns as $col)
                            <tr>
                                <td class="mono small strong">{{ $col[0] }}</td>
                                <td class="small">{{ $col[1] }}</td>
                                <td>{!! !empty($col[2]) ? '<span class="chip chip-danger plain">Wajib</span>' : '<span class="chip plain">Opsional</span>' !!}</td>
                                <td class="small muted">{{ $col[3] ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection