@extends('layouts.dashboard')

@section('title', 'Data Industri')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Data Industri</h1>
            <p class="page-sub">Mitra dunia usaha dan dunia industri (DUDI). Kolom yang ditampilkan sama dengan sel bertanda kuning pada sheet Relasi DUDI.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('upload.index', ['tahun' => $tahun ?? \App\Support\TahunAjaran::berjalan()]) }}" class="btn">Upload Data</a>
            <a href="{{ route('data-industri.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('data-industri.index') }}" class="control-bar">
        <div class="field grow">
            <label for="q">Cari industri</label>
            <div class="search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input id="q" class="input" type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Nama, bidang usaha, alamat, kab/kota, email, telepon">
            </div>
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
            <a href="{{ route('data-industri.index') }}" class="btn btn-quiet">Reset</a>
            <button type="submit" class="btn">Cari</button>
        </div>
    </form>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar mitra</h2>
            <span class="small muted mono">@if (!empty($tahunList)){{ $tahun }} · @endif{{ $data->total() }} industri</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>{{ ($search ?? '') ? 'Tidak ada hasil untuk "' . $search . '"' : 'Belum ada data industri' }}</strong>
                {{ ($search ?? '') ? 'Ubah kata kunci atau reset filter.' : 'Impor dari dapodik (sheet Relasi DUDI) untuk mengisi massal.' }}
            </div>
        @else
            <div class="table-wrap">
                <table class="data wide industry">
                    <thead>
                        <tr>
                            <th style="width:16%">Nama industri</th>
                            <th style="width:13%">Bidang usaha</th>
                            <th style="width:24%">Alamat</th>
                            <th class="tight" style="width:10%">No telpon</th>
                            <th style="width:12%">Email</th>
                            <th style="width:10%">Website</th>
                            <th class="tight" style="width:7%">Lintang</th>
                            <th class="tight" style="width:8%">Bujur</th>
                            <th style="width:108px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td class="strong" title="{{ $item->nama_industri }}">{{ $item->nama_industri }}</td>
                                <td class="small" title="{{ $item->bidang_usaha }}">{{ $item->bidang_usaha ?: '—' }}</td>
                                <td class="small" title="{{ $item->alamat_industri }}">{{ $item->alamat_industri ?: '—' }}</td>
                                <td class="mono small tight">{{ $item->no_telepon_industri ?: '—' }}</td>
                                <td class="small" title="{{ $item->email_industri }}">{{ $item->email_industri ?: '—' }}</td>
                                <td class="small" title="{{ $item->website }}">
                                    @if ($item->website && preg_match('~^https?://~i', $item->website))
                                        <a href="{{ $item->website }}" target="_blank" rel="noopener" class="row-link">{{ parse_url($item->website, PHP_URL_HOST) ?: $item->website }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="mono small tight">{{ $item->lintang ?: '—' }}</td>
                                <td class="mono small tight">{{ $item->bujur ?: '—' }}</td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('data-industri.edit', $item->id) }}" class="row-link">Edit</a>
                                        <form method="POST" action="{{ route('data-industri.destroy', $item->id) }}"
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