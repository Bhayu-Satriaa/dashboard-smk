@extends('layouts.dashboard')

@section('title', 'Guru Tamu')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Guru Tamu</h1>
            <p class="page-sub">Pengajar praktisi dari industri yang mengisi pembelajaran produktif.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('guru-tamu.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('guru-tamu.index') }}" class="control-bar">
        <div class="field">
            <label for="tahun">Tahun</label>
            <select id="tahun" name="tahun" class="select" onchange="this.form.submit()">
                <option value="">Semua tahun</option>
                @foreach ($tahunList as $t)
                    <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar guru tamu</h2>
            <span class="small muted mono">{{ $data->count() }} baris</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>Belum ada data guru tamu</strong>
                Tambahkan manual — dapodik tidak menyediakan data guru tamu.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Nama guru tamu</th>
                            <th class="num">Tahun</th>
                            <th>Kebutuhan</th>
                            <th class="num">Jumlah guru</th>
                            <th class="num">Capaian pembelajaran</th>
                            <th class="num">Jam pelajaran</th>
                            <th>Materi pembahasan</th>
                            <th class="small">Dokumentasi</th>
                            <th style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td class="strong">{{ $item->nama_guru_tamu }}</td>
                                <td class="num">{{ $item->tahun }}</td>
                                <td class="small">{{ $item->kebutuhan_guru_tamu }}</td>
                                <td class="num">{{ $item->jumlah_guru_tamu }}</td>
                                <td class="num">{{ $item->jumlah_capaian_pembelajaran }}</td>
                                <td class="num">{{ $item->jumlah_jam_pelajaran }}</td>
                                <td class="small clip" title="{{ $item->materi_pembahasan }}">{{ $item->materi_pembahasan ?: '—' }}</td>
                                <td class="small">
                                    @if ($item->dokumentasi)
                                        <a href="{{ \App\Support\Berkas::url($item->dokumentasi) }}" target="_blank" class="row-link">Lihat</a>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('guru-tamu.edit', $item->id) }}" class="row-link">Edit</a>
                                        <form method="POST" action="{{ route('guru-tamu.destroy', $item->id) }}"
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
            
        @endif
    </div>
@endsection