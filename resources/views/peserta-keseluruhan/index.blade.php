@extends('layouts.dashboard')

@section('title', 'Keseluruhan Peserta Didik')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Keseluruhan Peserta Didik</h1>
            <p class="page-sub">Rekap jumlah siswa per tahun ajaran dan tingkat kelas.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peserta-keseluruhan.import.form') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><path d="M7 9l5-5 5 5"/><path d="M12 4v12"/></svg>
                Import rekap
            </a>
        </div>
    </div>

    <div class="control-bar">
        <div class="field">
            <span class="label">Tahun ajaran</span>
            <div class="seg">
                <a href="{{ route('peserta-keseluruhan.index') }}" class="{{ !$tahunAktif ? 'on' : '' }}">Semua</a>
                @foreach ($tahunList as $thn)
                    <a href="{{ route('peserta-keseluruhan.index', ['tahun' => $thn]) }}"
                       class="{{ $tahunAktif == $thn ? 'on' : '' }}">{{ $thn }}</a>
                @endforeach
            </div>
        </div>
    </div>

    @php($item = $selectedData)

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">{{ $tahunAktif ? 'Rekap ' . $tahunAktif : 'Rekap semua tahun' }}</h2>
            <span class="small muted mono">{{ $data->total() }} tahun ajaran</span>
        </div>

        @if (!$item)
            <div class="empty">
                <strong>Data rekap belum ada</strong>
                Impor rekap keseluruhan peserta didik untuk tahun ajaran terkait.
            </div>
        @else
            <div class="stat-row" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr));margin:16px">
                <div class="stat">
                    <p class="stat-label">Kelas X</p>
                    <p class="stat-value">{{ number_format($item->jumlah_kelas_x, 0, ',', '.') }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Kelas XI</p>
                    <p class="stat-value">{{ number_format($item->jumlah_kelas_xi, 0, ',', '.') }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Kelas XII</p>
                    <p class="stat-value">{{ number_format($item->jumlah_kelas_xii, 0, ',', '.') }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Total {{ $item->tahun_ajaran }}</p>
                    <p class="stat-value">{{ number_format($item->total, 0, ',', '.') }}</p>
                </div>
            </div>
            <div style="padding:0 16px 16px">
                <form method="POST" action="{{ route('peserta-keseluruhan.destroy', $item->id) }}"
                      onsubmit="return confirm('Hapus data tahun ajaran {{ $item->tahun_ajaran }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus rekap {{ $item->tahun_ajaran }}</button>
                </form>
            </div>
        @endif
    </div>
@endsection