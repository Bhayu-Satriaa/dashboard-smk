@extends('layouts.dashboard')

@section('title', 'Pratinjau Impor')

@section('content')
    @php
        $ic = fn (string $name) => \App\Support\Icons::svg($name);
        $okAll = collect($results)->every(fn ($r) => $r['ok'] && $r['valid'] > 0);
    @endphp

    <div class="page-head">
        <div>
            <p class="page-eyebrow">
                <a href="{{ route('upload.index') }}" class="row-link">Upload Data</a>
                <span class="muted"> / Pratinjau</span>
            </p>
            <h1 class="page-title">Pratinjau Impor</h1>
            <p class="page-sub mono">{{ $file }}</p>
            <p class="page-sub">Tahun ajaran <strong class="mono">{{ $tahun }}</strong></p>
        </div>
    </div>

    @if (!empty($tahunFile) && $tahunFile !== $tahun)
        <div class="alert alert-warn">
            {!! $ic('alert') !!}
            <span>
                File ini <strong>bertanda tahun ajaran {{ $tahunFile }}</strong> (dari tanggal unduh di dalam file),
                sedangkan Anda mengimpor ke <strong>{{ $tahun }}</strong>.
                Kalau file lama diunduh ulang hari ini, penanda itu tidak menunjukkan isi datanya — centang konfirmasi di bawah.
            </span>
        </div>
    @endif

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Hasil pembacaan per sheet</h2>
            <span class="small muted mono">{{ count($results) }} sheet</span>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Halaman tujuan</th>
                        <th>Sheet terbaca</th>
                        <th style="width:110px">Baris siap</th>
                        <th style="width:110px">Bermasalah</th>
                        <th style="width:110px">Data lama</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($results as $r)
                        <tr>
                            <td class="strong">{{ $r['label'] }}</td>
                            @if ($r['ok'])
                                <td class="mono small">{{ $r['sheet'] }}</td>
                                <td class="mono">{{ number_format($r['valid'], 0, ',', '.') }}</td>
                                <td class="mono {{ $r['errors'] > 0 ? 'muted' : '' }}">
                                    {{ number_format($r['errors'], 0, ',', '.') }}
                                </td>
                                <td class="mono muted">{{ number_format($r['old'], 0, ',', '.') }}</td>
                            @else
                                <td colspan="4" class="small" style="color:var(--danger)">
                                    {{ $r['message'] }}
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot">
            <a href="{{ route('dapodik.import.form', ['kind' => $kind, 'tahun' => $tahun]) }}" class="btn btn-quiet">Pilih file lain</a>
            <form method="POST" action="{{ route('dapodik.import.store', $kind) }}">
                @csrf
                @if (!empty($tahunFile) && $tahunFile !== $tahun)
                    <label class="confirm-check">
                        <input type="checkbox" name="konfirmasi_tahun" value="1" required
                               onchange="document.getElementById('btn-import-{{ $kind }}').disabled = !this.checked">
                        <span>Data ini memang untuk tahun ajaran <strong>{{ $tahun }}</strong>, bukan {{ $tahunFile }}</span>
                    </label>
                @endif
                <button id="btn-import-{{ $kind }}" type="submit" class="btn btn-primary"
                        {{ $okAll ? '' : 'disabled' }} {{ (!empty($tahunFile) && $tahunFile !== $tahun) ? 'disabled' : '' }}>
                    {!! $ic('check') !!} Import sekarang
                </button>
            </form>
        </div>
    </div>

    <div class="alert alert-info" style="margin-top:14px">
        {!! $ic('info') !!}
        <span>
            Import mengganti data tahun ajaran <strong>{{ $tahun }}</strong> pada tiap sheet yang terbaca.
            Data tahun ajaran lain tetap tersimpan. Sheet yang gagal dibaca dibiarkan apa adanya.
        </span>
    </div>
@endsection