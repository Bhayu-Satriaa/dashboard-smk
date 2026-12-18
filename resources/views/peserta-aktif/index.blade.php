@extends('layouts.dashboard')

@section('title', 'Peserta Didik Aktif')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Peserta Didik Aktif</h1>
            <p class="page-sub">Data induk peserta didik hasil impor dapodik. Kolom yang ditampilkan sama dengan sel bertanda kuning pada file dapodik; sisanya ada di tombol Detail.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('upload.index') }}" class="btn btn-primary">Upload Data</a>
        </div>
    </div>

    <div class="stat-row kpi-grid">
        <div class="stat">
            <p class="stat-label">Total siswa</p>
            <p class="stat-value">{{ number_format($stats['totalSiswa'], 0, ',', '.') }}</p>
            <p class="stat-meta">{{ number_format($stats['totalRombel'], 0, ',', '.') }} rombel</p>
        </div>
    </div>

    @php
        $urlTab = fn (array $q) => request()->fullUrlWithQuery(array_merge($q, ['page' => null]));
    @endphp
    <div class="tab-group" role="group" aria-label="Filter jenis kelamin">
        <span class="tab-label">Jenis kelamin</span>
        <a href="{{ $urlTab(['jk' => null]) }}" class="tab {{ $jkFilter ? '' : 'on' }}">Semua <span class="tab-count">{{ number_format($totalKelompok, 0, ',', '.') }}</span></a>
        <a href="{{ $urlTab(['jk' => 'L']) }}" class="tab {{ $jkFilter === 'L' ? 'on' : '' }}">Laki-laki <span class="tab-count">{{ number_format($perJk['L'] ?? 0, 0, ',', '.') }}</span></a>
        <a href="{{ $urlTab(['jk' => 'P']) }}" class="tab {{ $jkFilter === 'P' ? 'on' : '' }}">Perempuan <span class="tab-count">{{ number_format($perJk['P'] ?? 0, 0, ',', '.') }}</span></a>
    </div>
    <div class="tab-group" role="group" aria-label="Filter tingkat kelas">
        <span class="tab-label">Tingkat kelas</span>
        <a href="{{ $urlTab(['kelas' => null]) }}" class="tab {{ $kelasFilter ? '' : 'on' }}">Semua <span class="tab-count">{{ number_format($totalKelompok, 0, ',', '.') }}</span></a>
        @foreach (['X', 'XI', 'XII'] as $tk)
            <a href="{{ $urlTab(['kelas' => $tk]) }}" class="tab {{ $kelasFilter === $tk ? 'on' : '' }}">Kelas {{ $tk }} <span class="tab-count">{{ number_format($perKelas[$tk] ?? 0, 0, ',', '.') }}</span></a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('peserta-aktif.index') }}" class="control-bar">
        <div class="field grow">
            <label for="q">Cari</label>
            <div class="search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input id="q" class="input" type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nama atau NISN">
            </div>
        </div>
        <div class="field">
            <label for="konsentrasi">Konsentrasi keahlian</label>
            <select id="konsentrasi" name="konsentrasi" class="select">
                <option value="">Semua</option>
                @foreach ($kompetensiList as $komp)
                    <option value="{{ $komp }}" {{ $kompetensiFilter === $komp ? 'selected' : '' }}>{{ $komp }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="jk">Jenis kelamin</label>
            <select id="jk" name="jk" class="select">
                <option value="">Semua</option>
                <option value="L" @selected($jkFilter === 'L')>Laki-laki</option>
                <option value="P" @selected($jkFilter === 'P')>Perempuan</option>
            </select>
        </div>
        <div class="field">
            <label for="kelas">Tingkat kelas</label>
            <select id="kelas" name="kelas" class="select" onchange="this.form.submit()">
                <option value="">Semua</option>
                @foreach ($kelasList as $kls)
                    <option value="{{ $kls }}" @selected($kelasFilter === $kls)>{{ $kls }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="rombel">Rombel</label>
            <select id="rombel" name="rombel" class="select">
                <option value="">Semua rombel</option>
                @foreach ($rombelList as $rmb)
                    <option value="{{ $rmb }}" @selected($rombelFilter === $rmb)>{{ $rmb }}</option>
                @endforeach
            </select>
        </div>
        @if (!empty($tahunList))
            <div class="field">
                <label for="tahun_ajaran">Tahun ajaran</label>
                <select id="tahun_ajaran" name="tahun_ajaran" class="select">
                    @foreach ($tahunList as $ta)
                        <option value="{{ $ta }}" @selected($ta === $tahun)>{{ $ta }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="actions">
            <a href="{{ route('peserta-aktif.index') }}" class="btn btn-quiet">Reset</a>
            <button type="submit" class="btn">Terapkan</button>
        </div>
    </form>

    @php
        $angka = fn ($v) => number_format((int) $v, 0, ',', '.');
        $kelasAda = ['X', 'XI', 'XII'];
    @endphp

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar siswa</h2>
            <span class="small muted mono">{{ $data->total() }} baris</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>Belum ada data peserta didik</strong>
                Impor file "Daftar Peserta Didik" dari dapodik.
            </div>
        @else
            <div class="table-wrap">
                <table class="data wide">
                    <thead>
                        <tr>
                            <th style="width:44px">No</th>
                            <th>Nama</th>
                            <th class="tight" style="width:118px">NISN</th>
                            <th class="tight" style="width:42px">JK</th>
                            <th class="tight" style="width:120px">Rombel</th>
                            <th class="tight col-md">Tempat lahir</th>
                            <th class="tight col-md">Tanggal lahir</th>
                            <th class="tight col-md">HP</th>
                            <th class="tight col-lg">NIK</th>
                            <th class="tight col-lg">Agama</th>
                            <th class="col-lg">Alamat</th>
                            <th class="tight col-lg">Kelurahan</th>
                            <th class="tight col-lg">Kecamatan</th>
                            <th style="width:74px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            @php
                                $tgl = $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y') : null;
                                $rtRw = trim(($item->rt ?? '') . '/' . ($item->rw ?? ''), '/');
                            @endphp
                            <tr>
                                <td class="num">{{ $data->firstItem() + $loop->index }}</td>
                                <td class="strong clip" title="{{ $item->nama }}">{{ $item->nama }}</td>
                                <td class="mono small tight">{{ $item->nisn ?: '—' }}</td>
                                <td class="tight">{{ $item->jk ?: '—' }}</td>
                                <td class="tight small">{{ $item->rombel ?: '—' }}</td>
                                <td class="tight small col-md">{{ $item->tempat_lahir ? mb_convert_case(mb_strtolower($item->tempat_lahir), MB_CASE_TITLE, 'UTF-8') : '—' }}</td>
                                <td class="mono small tight col-md">{{ $tgl ?: '—' }}</td>
                                <td class="mono small tight col-md">{{ $item->hp ?: '—' }}</td>
                                <td class="mono small tight col-lg">{{ $item->nik ?: '—' }}</td>
                                <td class="tight small col-lg">{{ $item->agama ?: '—' }}</td>
                                <td class="small col-lg" title="{{ $item->alamat }}">
                                    {{ $item->alamat ?: '—' }}
                                    @php
                                        $detailAlamat = array_filter([
                                            $rtRw !== '' ? 'RT/RW ' . $rtRw : null,
                                            $item->dusun ?: null,
                                            $item->kode_pos ?: null,
                                        ]);
                                    @endphp
                                    @if ($detailAlamat !== [])
                                        <span class="muted mono small" style="display:block">{{ implode(', ', $detailAlamat) }}</span>
                                    @endif
                                </td>
                                <td class="tight small col-lg">{{ $item->kelurahan ?: '—' }}</td>
                                <td class="tight small col-lg">{{ $item->kecamatan ?: '—' }}</td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('peserta-aktif.show', $item->id) }}" class="row-link">Detail</a>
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