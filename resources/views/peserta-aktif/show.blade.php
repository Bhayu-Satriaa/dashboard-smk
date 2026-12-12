@extends('layouts.dashboard')

@section('title', 'Detail Peserta Didik')

@section('content')
    @php
        $jk = $item->jk === 'L' ? 'Laki-laki' : ($item->jk === 'P' ? 'Perempuan' : null);
        $filled = 0;
        $total = 0;
        foreach ($groups as $rows) {
            foreach ($rows as $val) {
                $total++;
                if ($val !== null && trim((string) $val) !== '') {
                    $filled++;
                }
            }
        }
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $item->nama }}</h1>
            <p class="page-sub">
                NISN {{ $item->nisn ?: '—' }} · {{ $item->kelas }} {{ $item->konsentrasi_keahlian }}
                @if ($jk) · {{ $jk }} @endif
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peserta-aktif.index') }}" class="btn btn-quiet">Kembali</a>
            <form method="POST" action="{{ route('peserta-aktif.destroy', $item->id) }}"
                  onsubmit="return confirm('Hapus data siswa ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>

    <div class="alert alert-info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
        <span>
            {{ $filled }} dari {{ $total }} field terisi.
            @if ($item->raw_json)
                Data mentah hasil import tersimpan ({{ count($item->raw_json) }} kolom excel).
            @endif
        </span>
    </div>

    <div class="detail-grid">
        @foreach ($groups as $title => $rows)
            <div class="card">
                <div class="card-head">
                    <h2 class="card-title">{{ $title }}</h2>
                </div>
                <div class="table-wrap">
                    <table class="data compact">
                        <tbody>
                            @foreach ($rows as $label => $value)
                                @php $isFill = $value !== null && trim((string) $value) !== ''; @endphp
                                <tr>
                                    <td class="muted small" style="width:52%">{{ $label }}</td>
                                    <td class="{{ $isFill ? 'strong' : 'muted' }}">{{ $isFill ? $value : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

    @if ($item->raw_json)
        <div class="card" style="margin-top:14px">
            <div class="card-head">
                <h2 class="card-title">Data mentah dari excel</h2>
                <span class="small muted mono">{{ count($item->raw_json) }} kolom</span>
            </div>
            <div class="table-wrap">
                <table class="data compact">
                    <thead>
                        <tr>
                            <th>Kolom excel</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($item->raw_json as $key => $value)
                            <tr>
                                <td class="muted small">{{ $key }}</td>
                                <td class="{{ trim((string) $value) !== '' ? '' : 'muted' }}">{{ trim((string) $value) !== '' ? $value : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection