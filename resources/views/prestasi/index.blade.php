@extends('layouts.dashboard')

@section('title', 'Prestasi Siswa')

@section('content')
    @php $angka = fn ($v) => number_format((int) $v, 0, ',', '.'); $ic = fn ($n) => \App\Support\Icons::svg($n); @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">Prestasi Siswa</h1>
            <p class="page-sub">Capaian lomba dan prestasi peserta didik. Data ini ditarik super admin sebagai rekap per kab/kota.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('prestasi.create') }}" class="btn btn-primary">{!! $ic('plus') !!} Tambah</a>
        </div>
    </div>

    <div class="stat-row" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr))">
        <div class="stat">
            <p class="stat-label">Total prestasi</p>
            <p class="stat-value">{{ $angka($summary['total']) }}</p>
            <p class="stat-meta">seluruh tingkat</p>
        </div>
        <div class="stat">
            <p class="stat-label">Akademik</p>
            <p class="stat-value">{{ $angka($summary['akademik']) }}</p>
            <p class="stat-meta">prestasi akademik</p>
        </div>
        <div class="stat">
            <p class="stat-label">Non-akademik</p>
            <p class="stat-value">{{ $angka($summary['nonakademik']) }}</p>
            <p class="stat-meta">non-akademik</p>
        </div>
        <div class="stat">
            <p class="stat-label">Nasional &amp; internasional</p>
            <p class="stat-value">{{ $angka($summary['nasional']) }}</p>
            <p class="stat-meta">tingkat tinggi</p>
        </div>
        <div class="stat">
            <p class="stat-label">Juara 1</p>
            <p class="stat-value">{{ $angka($summary['juara1']) }}</p>
            <p class="stat-meta">semua tingkat</p>
        </div>
    </div>

    <form method="GET" action="{{ route('prestasi.index') }}" class="control-bar">
        <div class="field grow">
            <label for="q">Cari</label>
            <div class="search-wrap">
                {!! $ic('search') !!}
                <input id="q" class="input" type="text" name="search" value="{{ $search }}" placeholder="Nama siswa, lomba, jenis prestasi, juara">
            </div>
        </div>
        <div class="field">
            <label for="tahun">Tahun</label>
            <select id="tahun" name="tahun" class="select" onchange="this.form.submit()">
                <option value="">Semua tahun</option>
                @foreach ($tahunList as $th)
                    <option value="{{ $th }}" @selected($tahun === $th)>{{ $th }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="select" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\PrestasiSiswa::KATEGORI as $val => $label)
                    <option value="{{ $val }}" @selected($kategori === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="tingkat">Tingkat lomba</label>
            <select id="tingkat" name="tingkat" class="select">
                <option value="">Semua tingkat</option>
                @foreach (\App\Models\PrestasiSiswa::TINGKAT as $val => $label)
                    <option value="{{ $val }}" @selected($tingkat === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="actions">
            <a href="{{ route('prestasi.index') }}" class="btn btn-quiet">Reset</a>
            <button type="submit" class="btn">Cari</button>
        </div>
    </form>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar prestasi</h2>
            <span class="small muted mono">{{ $angka($summary['total']) }} prestasi</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>Belum ada data prestasi siswa</strong>
                Tambahkan lewat tombol Tambah di kanan atas.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:44px">No</th>
                            <th>Nama siswa</th>
                            <th>Lomba</th>
                            <th class="num">Tahun</th>
                            <th>Kategori</th>
                            <th>Tingkat</th>
                            <th>Juara</th>
                            <th>Jenis prestasi</th>
                            <th class="num">Tanggal</th>
                            <th style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td class="num">{{ $data->firstItem() + $loop->index }}</td>
                                <td class="strong">
                                    {{ $item->nama_siswa }}
                                    @if ($item->nisn)<span class="small muted mono" style="display:block">{{ $item->nisn }}</span>@endif
                                </td>
                                <td class="clip" title="{{ $item->nama_lomba }}">{{ $item->nama_lomba ?: '—' }}</td>
                                <td class="num mono">{{ $item->tahun ?: '—' }}</td>
                                <td><span class="chip {{ $item->kategori === 'Akademik' ? 'chip-info' : '' }}">{{ $item->kategori }}</span></td>
                                <td><span class="chip {{ $item->tingkat_lomba === 'Nasional' || $item->tingkat_lomba === 'Internasional' ? 'chip-info' : 'chip-ok' }}">{{ $item->tingkat_lomba }}</span></td>
                                <td class="tight">{{ $item->juara }}</td>
                                <td class="small">{{ $item->jenis_prestasi ?: '—' }}</td>
                                <td class="num mono">{{ $item->tanggal ? \Illuminate\Support\Carbon::parse($item->tanggal)->format('d/m/Y') : '—' }}</td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('prestasi.edit', $item->id) }}" class="row-link">Edit</a>
                                        <form method="POST" action="{{ route('prestasi.destroy', $item->id) }}"
                                              onsubmit="return confirm('Hapus data prestasi ini?')">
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
