@extends('layouts.dashboard')

@section('title', 'Peserta Didik Mutasi')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Peserta Didik Mutasi</h1>
            <p class="page-sub">Siswa masuk dan keluar sekolah, diinput manual oleh operator.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peserta-mutasi.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah
            </a>
        </div>
    </div>

    <div class="stat-row" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr))">
        <div class="stat">
            <p class="stat-label">Mutasi masuk</p>
            <p class="stat-value">{{ number_format($summary['masuk'], 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Mutasi keluar</p>
            <p class="stat-value">{{ number_format($summary['keluar'], 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Total</p>
            <p class="stat-value">{{ number_format($summary['total'], 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('peserta-mutasi.index') }}" class="control-bar">
        <div class="field">
            <label for="tahun">Tahun ajaran</label>
            <select id="tahun" name="tahun" class="select">
                <option value="">Semua</option>
                @foreach ($tahunList as $thn)
                    <option value="{{ $thn }}" {{ $tahunAktif == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <span class="label">Jenis</span>
            <div class="seg">
                @foreach (['' => 'Semua', 'Masuk' => 'Masuk', 'Keluar' => 'Keluar'] as $val => $label)
                    <a href="{{ route('peserta-mutasi.index', ['tahun' => $tahunAktif, 'jenis' => $val]) }}"
                       class="{{ ($jenisFilter ?? '') === $val ? 'on' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
        <div class="actions">
            <a href="{{ route('peserta-mutasi.index') }}" class="btn btn-quiet">Reset</a>
            <button type="submit" class="btn">Terapkan</button>
        </div>
    </form>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar mutasi</h2>
            <span class="small muted mono">{{ $data->total() }} baris</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>Belum ada data mutasi</strong>
                Tambahkan data siswa masuk atau keluar lewat tombol Tambah.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:44px">No</th>
                            <th>Nama peserta</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Konsentrasi</th>
                            <th>Jenis</th>
                            <th class="num">Tanggal</th>
                            <th>Sekolah asal/tujuan</th>
                            <th class="num">Tahun</th>
                            <th style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td class="num">{{ $data->firstItem() + $loop->index }}</td>
                                <td class="strong">{{ $item->nama_peserta }}</td>
                                <td class="mono small">{{ $item->nisn ?: '—' }}</td>
                                <td>{{ $item->kelas }}</td>
                                <td>{{ $item->konsentrasi_keahlian ?: '—' }}</td>
                                <td>
                                    <span class="chip {{ $item->jenis_mutasi === 'Masuk' ? 'chip-ok' : 'chip-danger' }}">{{ $item->jenis_mutasi }}</span>
                                </td>
                                <td class="num">{{ $item->tanggal_mutasi ? $item->tanggal_mutasi->format('d/m/Y') : '—' }}</td>
                                <td class="small">{{ $item->sekolah_asal_tujuan ?: '—' }}</td>
                                <td class="num">{{ $item->tahun_ajaran ?: '—' }}</td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('peserta-mutasi.edit', $item->id) }}" class="row-link">Edit</a>
                                        <form method="POST" action="{{ route('peserta-mutasi.destroy', $item->id) }}"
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