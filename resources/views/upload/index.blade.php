@extends('layouts.dashboard')

@section('title', 'Upload Data')

@section('content')
    @php
        $ic = fn (string $name) => \App\Support\Icons::svg($name);
        $total = fn (array $sheets) => array_sum(array_column($sheets, 'count'));
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">Upload Data</h1>
            <p class="page-sub">
                Ada {{ $totalFile }} file excel yang perlu diunggah. Urutannya penting — ikuti nomor 1 sampai {{ $totalFile }}.
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('panduan.index') }}" class="btn">{!! $ic('info') !!} Panduan ambil data</a>
        </div>
    </div>

    <div class="alert alert-warn tutorial-note">
        {!! $ic('info') !!}
        <span>
            <strong>Sebelum upload, lihat tutorialnya dulu.</strong>
            Ada contoh gambar langkah unduh tiap file dari Dapodik dan tracer (panah merah) — biar tidak salah ambil menu atau salah file.
            <span class="tutorial-note-links">
                <a href="{{ route('panduan.index') }}" class="btn btn-primary btn-sm">{!! $ic('file') !!} Buka tutorial ambil data</a>
            </span>
        </span>
    </div>

    @if (session('success'))
        <div class="alert alert-ok">
            {!! $ic('check') !!}
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form method="GET" action="{{ route('upload.index') }}" class="tahun-bar">
        <div class="tahun-bar-info">
            <span class="tahun-bar-label">Tahun ajaran</span>
            <select name="tahun" class="input tahun-select" onchange="this.form.submit()">
                @foreach ($tahunList as $t)
                    <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                @endforeach
            </select>
            <span class="tahun-bar-hint">
                Angka di halaman ini dihitung untuk tahun ajaran <strong>{{ $tahun }}</strong>.
                Mengunggah file pada tahun yang sama akan menggantinya; tahun lain tetap tersimpan.
            </span>
        </div>
        <noscript><button type="submit" class="btn btn-quiet">Terapkan</button></noscript>
    </form>

    <ol class="steps">
        @foreach ($steps as $step)
            <li class="step {{ !empty($step['warn']) ? 'step-warn' : '' }}">
                <span class="step-num">{{ $step['n'] }}</span>
                <span class="step-body">
                    <span class="step-title">{{ $step['title'] }}</span>
                    <span class="step-desc">{{ $step['desc'] }}</span>
                </span>
            </li>
        @endforeach
    </ol>

    <section class="upload-section">
        <div class="upload-section-head">
            <h2 class="upload-section-title">Empat file excel</h2>
            <p class="upload-section-desc">
                Nomor <strong>1</strong> harus lebih dulu. Nomor 2–4 boleh kapan saja setelahnya, dan boleh diulang.
            </p>
        </div>

        <div class="upload-grid upload-grid-2">
            @foreach ($files as $file)
                <div class="upload-card upload-card-wide">
                    <span class="upload-icon upload-icon-num">{{ $file['n'] }}</span>

                    <span class="upload-body">
                        <span class="upload-title">
                            <span class="upload-step">File {{ $file['n'] }} dari {{ $totalFile }}</span>
                            {{ $file['title'] }}
                        </span>
                        <span class="upload-desc">{{ $file['desc'] }}</span>

                        <span class="upload-source">
                            <span class="upload-source-label">Ambil dari</span>
                            <span>{{ $file['source'] }}</span>
                        </span>

                        <span class="upload-source">
                            <span class="upload-source-label">Nama file</span>
                            <span class="mono">{{ $file['file_name'] }}</span>
                        </span>
                        <span class="upload-example mono">contoh: {{ $file['file_example'] }}</span>

                        <span class="upload-sheets">
                            @foreach ($file['sheets'] as $sheet)
                                <span class="upload-sheet">
                                    <span class="mono">{{ $sheet['sheet'] }}</span>
                                    <span class="muted">
                                        → {{ $sheet['label'] }}
                                        @unless ($sheet['shown'] ?? true)
                                            <span class="sheet-tag">arsip</span>
                                        @endunless
                                    </span>
                                    <span class="mono strong">{{ number_format($sheet['count'], 0, ',', '.') }}</span>
                                </span>
                            @endforeach
                        </span>

                        <span class="upload-meta">
                            <span class="upload-count">
                                {{ count($file['sheets']) }} sheet ·
                                {{ number_format($total($file['sheets']), 0, ',', '.') }} baris tersimpan
                            </span>
                            <span class="upload-count">· .xlsx / .xls, maks 20 MB</span>
                        </span>
                    </span>

                    <a href="{{ isset($file['route_params']) ? route($file['route'], $file['route_params']) : route($file['route'], ['tahun' => $tahun]) }}"
                       class="upload-go">
                        Upload file {{ $file['n'] }}
                        {!! $ic('arrow-right') !!}
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="upload-section">
        <div class="upload-section-head">
            <h2 class="upload-section-title">Bukan file — input manual</h2>
            <p class="upload-section-desc">
                Dua data ini tidak ada di dapodik maupun tracer, jadi diisi langsung di formulir.
            </p>
        </div>

        <div class="upload-grid upload-grid-quad">
            @foreach ($manual as $item)
                <div class="upload-card">
                    <span class="upload-icon">{!! $ic($item['icon']) !!}</span>

                    <span class="upload-body">
                        <span class="upload-title">{{ $item['title'] }}</span>
                        <span class="upload-desc">{{ $item['desc'] }}</span>

                        <span class="upload-source">
                            <span class="upload-source-label">Sumber</span>
                            <span>{{ $item['source'] }}</span>
                        </span>

                        <span class="upload-meta">
                            <span class="upload-count">
                                {{ $item['count'] > 0 ? number_format($item['count'], 0, ',', '.') . ' ' . $item['unit'] . ' tersimpan' : 'Belum ada data' }}
                            </span>
                        </span>
                    </span>

                    <a href="{{ route($item['route']) }}" class="upload-go">
                        Buka halaman
                        {!! $ic('arrow-right') !!}
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endsection