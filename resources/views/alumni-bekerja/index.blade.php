@extends('layouts.dashboard')

@section('title', 'Penelusuran Lulusan')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Penelusuran Lulusan</h1>
            <p class="page-sub">Tracer study alumni: status setelah lulus, masa tunggu kerja, dan keselarasan keahlian.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('alumni-bekerja.export', ['tahun' => $tahunAktif, 'rentang' => $rentang ?? null, 'status' => $statusFilter]) }}" class="btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><path d="M7 11l5 5 5-5"/><path d="M12 16V4"/></svg>
                Export Excel
            </a>
            <a href="{{ route('upload.index') }}" class="btn btn-primary">Upload Data</a>
        </div>
    </div>

    <div class="stat-row">
        <div class="stat">
            <p class="stat-label">Total responden</p>
            <p class="stat-value">{{ number_format($summary['total'], 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Bekerja</p>
            <p class="stat-value">{{ number_format($summary['bekerja'], 0, ',', '.') }}</p>
            <p class="stat-meta">{{ $summary['bekerja_cepat'] }} dapat kerja &lt; 3 bulan</p>
        </div>
        <div class="stat">
            <p class="stat-label">Kuliah / wirausaha</p>
            <p class="stat-value">{{ number_format($summary['kuliah'], 0, ',', '.') }} <span class="muted" style="font-size:15px">/ {{ number_format($summary['wirausaha'], 0, ',', '.') }}</span></p>
        </div>
        <div class="stat">
            <p class="stat-label">Selaras keahlian</p>
            <p class="stat-value">{{ number_format($summary['sesuai_keahlian'], 0, ',', '.') }}</p>
            <p class="stat-meta">{{ $summary['penghasilan_ump'] }} berpenghasilan ≥ UMP</p>
        </div>
    </div>

    <div class="control-bar">
        <div class="field">
            <span class="label">Tahun lulus</span>
            <div class="seg">
                <a href="{{ route('alumni-bekerja.index') }}" class="{{ !$tahunAktif && ($rentang ?? '') !== '3' ? 'on' : '' }}">Semua</a>
                @foreach ($tahunList as $thn)
                    <a href="{{ route('alumni-bekerja.index', ['tahun' => $thn]) }}"
                       class="{{ $tahunAktif == $thn ? 'on' : '' }}">{{ $thn }}</a>
                @endforeach
                <a href="{{ route('alumni-bekerja.index', ['rentang' => 3]) }}" class="{{ ($rentang ?? '') === '3' ? 'on' : '' }}">3 tahun terakhir</a>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('alumni-bekerja.index') }}" class="control-bar">
        @if ($tahunAktif)
            <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
        @endif
        @if (($rentang ?? '') === '3')
            <input type="hidden" name="rentang" value="3">
        @endif

        <div class="field grow">
            <label for="q">Cari</label>
            <div class="search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input id="q" class="input" type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nama, perusahaan, PT, jurusan">
            </div>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua</option>
                @foreach (['bekerja' => 'Bekerja', 'wirausaha' => 'Wirausaha', 'Melanjutkan Studi' => 'Melanjutkan studi', 'Pengangguran' => 'Belum bekerja'] as $val => $label)
                    <option value="{{ $val }}" {{ ($statusFilter ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="keahlian">Keselarasan</label>
            <select id="keahlian" name="keahlian" class="select">
                <option value="">Semua</option>
                <option value="selaras" {{ ($keahlianFilter ?? '') === 'selaras' ? 'selected' : '' }}>Selaras</option>
                <option value="tidak_selaras" {{ ($keahlianFilter ?? '') === 'tidak_selaras' ? 'selected' : '' }}>Tidak selaras</option>
            </select>
        </div>
        <div class="field">
            <label for="umr">Penghasilan</label>
            <select id="umr" name="umr" class="select">
                <option value="">Semua</option>
                <option value="ya" {{ ($umrFilter ?? '') === 'ya' ? 'selected' : '' }}>≥ UMP</option>
                <option value="tidak" {{ ($umrFilter ?? '') === 'tidak' ? 'selected' : '' }}>&lt; UMP</option>
            </select>
        </div>
        <div class="actions">
            <a href="{{ route('alumni-bekerja.index') }}" class="btn btn-quiet">Reset</a>
            <button type="submit" class="btn">Terapkan</button>
        </div>
    </form>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar alumni</h2>
            <span class="small muted mono">{{ $data->total() }} baris</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>Belum ada data lulusan</strong>
                Upload file tracer study atau ubah filter yang aktif.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th class="col-xs" style="width:40px">No</th>
                            <th>Nama alumni</th>
                            <th class="num">Lulus</th>
                            <th class="col-md">Keahlian</th>
                            <th class="col-sm">Perusahaan / PT / usaha</th>
                            <th class="col-lg">Posisi</th>
                            <th>Status</th>
                            <th class="num col-lg">Masa tunggu</th>
                            <th class="col-lg">Selaras</th>
                            <th class="col-md">≥ UMP</th>
                            <th style="width:112px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            @php
                                $bekerja = in_array($item->status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja'], true);
                                $usaha = in_array($item->status, ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha'], true);
                                $tempat = $bekerja ? ($item->nama_perusahaan ?? '—') : ($usaha ? ($item->nama_produk_usaha ?? '—') : ($item->nama_pt ?? '—'));
                                $posisi = $bekerja ? ($item->posisi ?? '—') : ($usaha ? ($item->bidang_usaha ?? '—') : ($item->jurusan ?? '—'));
                                $tone = match (true) {
                                    str_contains($item->status, 'Wirausaha') => 'chip-ok',
                                    str_contains($item->status, 'Studi') => 'chip-info',
                                    $item->status === 'Bekerja' => 'chip-ok',
                                    $item->status === 'Pengangguran' => 'chip-danger',
                                    default => '',
                                };
                            @endphp
                            <tr>
                                <td class="num col-xs">{{ $data->firstItem() + $loop->index }}</td>
                                <td class="strong clip" title="{{ $item->nama_alumni }}">{{ $item->nama_alumni }}</td>
                                <td class="num">{{ $item->tahun_lulus }}</td>
                                <td class="small col-md">{{ $item->program_keahlian ?: '—' }}</td>
                                <td class="small clip col-sm" title="{{ $tempat }}">{{ $tempat }}</td>
                                <td class="small col-lg">{{ $posisi }}</td>
                                <td><span class="chip {{ $tone }}">{{ $item->status ?: '—' }}</span></td>
                                <td class="num col-lg">{{ $item->masa_tunggu_bulan !== null ? $item->masa_tunggu_bulan . ' bln' : '—' }}</td>
                                <td class="small col-lg">{{ $item->sesuai_keahlian ?: '—' }}</td>
                                <td class="small col-md">{{ $item->penghasilan_diatas_umr ? 'Ya' : '—' }}</td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('alumni-bekerja.show', $item->id) }}" class="row-link">Lihat</a>
                                        <a href="{{ route('alumni-bekerja.edit', $item->id) }}" class="row-link">Edit</a>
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