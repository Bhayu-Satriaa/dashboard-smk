{{-- Partial: preview hasil pembacaan file import.
     Variabel: $heading, $valid, $errors, $storeRoute, $backRoute, $columns (opsional, nama kolom terbaca) --}}
@extends('layouts.dashboard')

@section('title', $heading)

@section('content')
    @php
        $rows = $valid ?? ($validRows ?? []);
        $errs = $errors ?? ($errorRows ?? []);
        $allKeys = count($rows) ? array_keys((array) $rows[array_key_first($rows)]) : [];
        // sembunyikan kolom internal dari tampilan
        $keys = array_values(array_filter($allKeys, fn ($k) => !str_ends_with($k, '_id') && $k !== 'no'));
        $fmt = function ($key, $value) {
            if ($value === null || $value === '' || !is_scalar($value)) {
                return '—';
            }
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $value)) {
                return \Carbon\Carbon::parse($value)->format('d/m/Y');
            }
            return (string) $value;
        };
        $head = fn ($k) => ucwords(str_replace('_', ' ', $k));
        // kolom yang boleh disembunyikan di layar sempit (bukan tanggal/pembimbing)
        $hideLg = ['tahun_pelajaran', 'status', 'rombel'];
        $hideMd = ['tahun_pelajaran', 'status', 'rombel'];
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $heading }}</h1>
            <p class="page-sub">
                {{ number_format(count($rows), 0, ',', '.') }} baris siap diimport
                @isset($angkatan)
        @if (!empty($angkatan))
            <div class="alert alert-info">
                <span>
                    Angkatan terbaca: <strong>{{ implode(', ', $angkatan) }}</strong>.
                    @if (!empty($sudahAda))
                        Sudah ada data untuk angkatan
                        {{ implode(', ', array_map(fn ($t, $c) => $t . ' (' . $c . ' baris)', array_keys($sudahAda), $sudahAda)) }}
                        — baris lama tetap disimpan, hanya responden baru yang ditambahkan.
                    @endif
                </span>
            </div>
        @endif
    @endisset

    @if (count($errs) > 0)
                    · {{ number_format(count($errs), 0, ',', '.') }} baris bermasalah
                @endif
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route($backRoute) }}" class="btn">Upload ulang</a>
            @if (count($rows) > 0)
                <form method="POST" action="{{ route($storeRoute) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary"
                            onclick="return confirm('Import {{ count($rows) }} baris?')">
                        Import {{ number_format(count($rows), 0, ',', '.') }} baris
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if (!empty($columns))
        <div class="alert alert-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
            <span><strong>Kolom dikenali:</strong> {{ implode(' · ', array_filter($columns)) }}</span>
        </div>
    @endif

    @isset($angkatan)
        @if (!empty($angkatan))
            <div class="alert alert-info">
                <span>
                    Angkatan terbaca: <strong>{{ implode(', ', $angkatan) }}</strong>.
                    @if (!empty($sudahAda))
                        Sudah ada data untuk angkatan
                        {{ implode(', ', array_map(fn ($t, $c) => $t . ' (' . $c . ' baris)', array_keys($sudahAda), $sudahAda)) }}
                        — baris lama tetap disimpan, hanya responden baru yang ditambahkan.
                    @endif
                </span>
            </div>
        @endif
    @endisset

    @if (count($errs) > 0)
        <div class="card" style="margin-bottom:14px">
            <div class="card-head">
                <h2 class="card-title">Baris bermasalah</h2>
                <span class="small muted mono">{{ count($errs) }}</span>
            </div>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:70px">Baris</th>
                            <th>Data</th>
                            <th>Masalah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($errs, 0, 50) as $e)
                            @php
                                $info = collect($e['data'] ?? [])->filter(fn ($v) => is_scalar($v) && (string) $v !== '')->take(3)
                                    ->map(fn ($v, $k) => $k . ': ' . $v)->implode(' · ');
                                $msgs = is_array($e['errors'] ?? null) ? implode(', ', $e['errors']) : (string) ($e['errors'] ?? '');
                            @endphp
                            <tr>
                                <td class="num">{{ $e['row'] ?? '—' }}</td>
                                <td class="small">{{ $info }}</td>
                                <td class="small" style="color:var(--danger)">{{ $msgs }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if (count($errs) > 50)
                <p class="hint" style="padding:10px 16px">Menampilkan 50 baris pertama dari {{ count($errs) }}.</p>
            @endif
        </div>
    @endif

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Data valid</h2>
            <span class="small muted mono">{{ count($rows) }} baris</span>
        </div>

        @if (count($rows) === 0)
            <div class="empty">
                <strong>Tidak ada baris valid</strong>
                Periksa format file lalu upload ulang.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:44px">No</th>
                            @foreach ($keys as $i => $k)
                                <th @class(['col-md' => in_array($k, $hideMd, true), 'col-lg' => in_array($k, $hideLg, true)])>{{ $head($k) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($rows, 0, 100) as $i => $row)
                            <tr>
                                <td class="num">{{ $i + 1 }}</td>
                                @foreach ($keys as $j => $k)
                                    <td @class(['small', 'col-md' => in_array($k, $hideMd, true), 'col-lg' => in_array($k, $hideLg, true)])>{{ $fmt($k, $row[$k] ?? null) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if (count($rows) > 100)
                <p class="hint" style="padding:10px 16px">Menampilkan 100 baris pertama dari {{ number_format(count($rows), 0, ',', '.') }}. Semua baris tetap ikut diimport.</p>
            @endif
        @endif
    </div>
@endsection