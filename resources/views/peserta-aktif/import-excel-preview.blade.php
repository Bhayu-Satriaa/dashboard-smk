@extends('layouts.dashboard')

@section('title', 'Preview Import Peserta Didik')

@section('content')
    @php
        $rows = $validRows ?? [];
        $errs = $errorRows ?? [];
        $fields = count($rows) ? array_keys($rows[0]['fields']) : [];
        $rawCount = count($rows) ? count($rows[0]['raw']) : 0;
        $label = fn ($k) => ucwords(str_replace('_', ' ', $k));
        $fmt = function ($v) {
            if ($v === null || $v === '') {
                return '—';
            }
            return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v)
                ? \Carbon\Carbon::parse($v)->format('d/m/Y')
                : (string) $v;
        };
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">Preview import peserta didik</h1>
            <p class="page-sub">
                {{ number_format(count($rows), 0, ',', '.') }} baris siap diimport
                @if (count($errs) > 0) · {{ count($errs) }} baris bermasalah @endif
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peserta-aktif.import-excel.form', ['tahun' => $tahun ?? null]) }}" class="btn">Upload ulang</a>
            @if (count($rows) > 0)
                <form method="POST" action="{{ route('peserta-aktif.import-excel.store') }}">
                    @csrf
                    @if (!empty($tahunFile) && $tahunFile !== ($tahun ?? null))
                        <label class="confirm-check">
                            <input type="checkbox" name="konfirmasi_tahun" value="1" required
                                   onchange="document.getElementById('btn-import-aktif').disabled = !this.checked">
                            <span>Data ini memang untuk tahun ajaran <strong>{{ $tahun }}</strong>, bukan {{ $tahunFile }}</span>
                        </label>
                    @endif
                    <button id="btn-import-aktif" type="submit" class="btn btn-primary"
                            {{ (!empty($tahunFile) && $tahunFile !== ($tahun ?? null)) ? 'disabled' : '' }}
                            onclick="return confirm('Import {{ count($rows) }} baris? Data tahun ajaran {{ $tahun }} akan diganti.')">
                        Import {{ number_format(count($rows), 0, ',', '.') }} baris
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if (!empty($tahunFile) && $tahunFile !== ($tahun ?? null))
        <div class="alert alert-warn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
            <span>
                File ini <strong>bertanda tahun ajaran {{ $tahunFile }}</strong>, sedangkan tahun ajaran yang dipilih
                <strong>{{ $tahun }}</strong>. Kalau ini file lama yang baru diunduh, penanda itu berasal dari tanggal
                unduh — centang konfirmasi di atas untuk melanjutkan.
            </span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-warn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="alert alert-info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
        <span>
            <strong>{{ $rawCount }} kolom</strong> di file akan tersimpan seluruhnya (termasuk yang tidak tampil di web).
            <strong>{{ count($fields) }}</strong> field aplikasi terisi (termasuk <em>kelas</em> dan <em>konsentrasi</em> yang dihitung dari rombel).
        </span>
    </div>

    @if (count($errs) > 0)
        <div class="card" style="margin-bottom:14px">
            <div class="card-head">
                <h2 class="card-title">Baris bermasalah</h2>
                <span class="small muted mono">{{ count($errs) }}</span>
            </div>
            <div class="table-wrap">
                <table class="data compact">
                    <thead>
                        <tr><th style="width:80px">Baris</th><th>Data</th><th>Masalah</th></tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($errs, 0, 50) as $e)
                            @php
                                $info = collect($e['data'] ?? [])->filter(fn ($v) => (string) $v !== '')
                                    ->map(fn ($v, $k) => $k . ': ' . $v)->implode(' · ');
                                $msgs = is_array($e['errors'] ?? null) ? implode(', ', $e['errors']) : '';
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
                            @foreach ($fields as $i => $k)
                                <th @class(['col-md' => $i >= 6, 'col-lg' => $i >= 4])>{{ $label($k) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($rows, 0, 100) as $i => $row)
                            <tr>
                                <td class="num">{{ $i + 1 }}</td>
                                @foreach ($fields as $j => $k)
                                    <td @class(['small', 'col-md' => $j >= 6, 'col-lg' => $j >= 4])>{{ $fmt($row['fields'][$k] ?? null) }}</td>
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