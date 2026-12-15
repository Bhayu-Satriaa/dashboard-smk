@extends('layouts.dashboard')

@section('title', 'Peserta Didik Mengulang')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Peserta Didik Mengulang</h1>
            <p class="page-sub">Catatan siswa yang mengulang tingkat, diinput manual oleh operator.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peserta-mengulang.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah
            </a>
        </div>
    </div>

    <div class="stat-row" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr))">
        <div class="stat">
            <p class="stat-label">Mengulang</p>
            <p class="stat-value">{{ number_format($summary['mengulang'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Lulus</p>
            <p class="stat-value">{{ number_format($summary['lulus'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Total</p>
            <p class="stat-value">{{ number_format($summary['total'] ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="control-bar">
        <div class="field">
            <span class="label">Tahun ajaran</span>
            <div class="seg">
                <a href="{{ route('peserta-mengulang.index') }}" class="{{ !$tahunAktif ? 'on' : '' }}">Semua</a>
                @foreach ($tahunList as $thn)
                    <a href="{{ route('peserta-mengulang.index', ['tahun' => $thn]) }}"
                       class="{{ $tahunAktif == $thn ? 'on' : '' }}">{{ $thn }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar siswa mengulang</h2>
            <span class="small muted mono">{{ $data->total() }} baris</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>Belum ada data</strong>
                Tambahkan data siswa mengulang lewat tombol Tambah.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:44px">No</th>
                            <th>Nama peserta</th>
                            <th>Kelas</th>
                            <th>Konsentrasi</th>
                            <th>Alasan</th>
                            <th class="num">Tahun ajaran</th>
                            <th>Status</th>
                            <th style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td class="num">{{ $data->firstItem() + $loop->index }}</td>
                                <td class="strong">{{ $item->nama_peserta }}</td>
                                <td>{{ $item->kelas }}</td>
                                <td>{{ $item->konsentrasi_keahlian }}</td>
                                <td class="small">{{ $item->alasan }}</td>
                                <td class="num">{{ $item->tahun_ajaran }}</td>
                                <td><span class="chip chip-warn">{{ $item->status }}</span></td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('peserta-mengulang.edit', $item->id) }}" class="row-link">Edit</a>
                                        <form method="POST" action="{{ route('peserta-mengulang.destroy', $item->id) }}"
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