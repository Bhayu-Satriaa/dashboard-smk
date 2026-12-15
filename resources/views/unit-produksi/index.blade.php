@extends('layouts.dashboard')

@section('title', 'Unit Produksi & TEFA')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Unit Produksi & TEFA</h1>
            <p class="page-sub">Unit usaha sekolah dan teaching factory sebagai tempat belajar kerja nyata.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('unit-produksi.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah
            </a>
        </div>
    </div>

    <div class="stat-row" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr))">
        <div class="stat">
            <p class="stat-label">Unit produksi</p>
            <p class="stat-value">{{ number_format($summary['up'], 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">TEFA</p>
            <p class="stat-value">{{ number_format($summary['tefa'], 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Total</p>
            <p class="stat-value">{{ number_format($summary['total'], 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('unit-produksi.index') }}" class="control-bar">
        <div class="field grow">
            <label for="q">Cari</label>
            <div class="search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input id="q" class="input" type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nama unit, kompetensi, kelompok produksi">
            </div>
        </div>
        <div class="actions">
            <a href="{{ route('unit-produksi.index') }}" class="btn btn-quiet">Reset</a>
            <button type="submit" class="btn">Cari</button>
        </div>
    </form>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar unit</h2>
            <div class="seg">
                @foreach (['' => 'Semua', 'UP' => 'UP', 'TEFA' => 'TEFA'] as $val => $label)
                    <a href="{{ route('unit-produksi.index', ['jenis' => $val, 'search' => $search]) }}"
                       class="{{ ($jenisFilter ?? '') === $val ? 'on' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>Belum ada data unit produksi / TEFA</strong>
                Dapodik hanya memuat sedikit entri — tambahkan manual.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:44px">No</th>
                            <th>Nama unit produksi</th>
                            <th>Kompetensi keahlian</th>
                            <th>Kelompok produksi</th>
                            <th>Jenis</th>
                            <th class="num">Tahun</th>
                            <th>Keterangan</th>
                            <th style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td class="num">{{ $data->firstItem() + $loop->index }}</td>
                                <td class="strong">{{ $item->nama_unit_produksi }}</td>
                                <td>{{ $item->kompetensi_keahlian ?: '—' }}</td>
                                <td>{{ $item->kelompok_produksi ?: '—' }}</td>
                                <td>
                                    <span class="chip {{ $item->jenis === 'TEFA' ? 'chip-info' : 'chip-ok' }}">{{ $item->jenis }}</span>
                                </td>
                                <td class="num">{{ $item->tahun ?: '—' }}</td>
                                <td class="small">{{ $item->keterangan ?: '—' }}</td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('unit-produksi.edit', $item->id) }}" class="row-link">Edit</a>
                                        <form method="POST" action="{{ route('unit-produksi.destroy', $item->id) }}"
                                              onsubmit="return confirm('Hapus data ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="row-link danger">Hapus</button>
                                        </form>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $data->links() }}</div>
        @endif
    </div>
@endsection