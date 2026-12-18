@extends('layouts.dashboard')

@section('title', 'Riwayat Upload Data')

@section('content')
    @php
        $ic = fn (string $name) => \App\Support\Icons::svg($name);
        $angka = fn ($v) => number_format((int) $v, 0, ',', '.');
        $statusChip = [
            'berhasil' => ['chip-ok', 'Berhasil'],
            'sebagian' => ['chip-warn', 'Sebagian (cut off)'],
            'duplikat' => ['chip-danger', 'Ditolak (duplikat)'],
            'gagal' => ['chip-danger', 'Gagal'],
        ];
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">Riwayat Upload Data</h1>
            <p class="page-sub">
                Semua unggahan data sekolah — termasuk yang ditolak karena <strong>cut off</strong> (identik dengan data lama).
                Data yang salah masuk / salah tahun ajaran bisa disembunyikan lewat toggle <em>Tampilkan</em> tanpa dihapus.
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('upload.index') }}" class="btn">{!! $ic('upload') !!} Upload Data</a>
        </div>
    </div>

    <div class="stat-row" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr))">
        <div class="stat">
            <p class="stat-label">Total upload</p>
            <p class="stat-value">{{ $angka($ringkasan['total_upload']) }}</p>
            <p class="stat-meta">semua percobaan unggah</p>
        </div>
        <div class="stat">
            <p class="stat-label">Baris tersimpan</p>
            <p class="stat-value">{{ $angka($ringkasan['total_baris']) }}</p>
            <p class="stat-meta">dari unggahan berhasil</p>
        </div>
        <div class="stat">
            <p class="stat-label">Duplikat cut off</p>
            <p class="stat-value">{{ $angka($ringkasan['total_duplikat']) }}</p>
            <p class="stat-meta">baris identik dilewati</p>
        </div>
        <div class="stat">
            <p class="stat-label">Upload ditolak</p>
            <p class="stat-value">{{ $angka($ringkasan['total_ditolak']) }}</p>
            <p class="stat-meta">file / data identik</p>
        </div>
        <div class="stat">
            <p class="stat-label">Batch disembunyikan</p>
            <p class="stat-value">{{ $angka($ringkasan['jumlah_sembunyi']) }}</p>
            <p class="stat-meta">tidak tampil di dashboard</p>
        </div>
    </div>

    <div class="alert alert-warn">
        {!! $ic('info') !!}
        <span>
            <strong>Cut off otomatis:</strong> file yang sama persis dengan unggahan lama ditolak; baris yang identik dengan data lama
            di tahun ajaran yang sama dilewati otomatis (tidak dobel). Kalau salah memilih tahun ajaran, sembunyikan batch-nya lewat toggle.
        </span>
    </div>

    <div class="card">
        <div class="card-head" style="flex-wrap:wrap;gap:10px">
            <div>
                <p class="card-title">Daftar riwayat unggahan</p>
                <p class="text-muted" style="font-size:12px">{{ $riwayat->total() }} catatan</p>
            </div>
            <form method="GET" action="{{ route('riwayat-upload.index') }}" class="filter-bar" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                <select name="jenis" class="input" onchange="this.form.submit()">
                    <option value="">Semua jenis</option>
                    @foreach ($jenisList as $key => $label)
                        <option value="{{ $key }}" @selected($jenis === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" class="input" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    <option value="berhasil" @selected($status === 'berhasil')>Berhasil</option>
                    <option value="sebagian" @selected($status === 'sebagian')>Sebagian (cut off)</option>
                    <option value="duplikat" @selected($status === 'duplikat')>Ditolak (duplikat)</option>
                    <option value="gagal" @selected($status === 'gagal')>Gagal</option>
                </select>
                <select name="tahun" class="input" onchange="this.form.submit()">
                    <option value="">Semua tahun</option>
                    @foreach ($ringkasan['tahun'] as $th)
                        <option value="{{ $th }}" @selected($tahun === $th)>{{ $th }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama file / catatan…" class="input" style="min-width:190px">
                <button type="submit" class="btn">Cari</button>
                @if ($jenis !== '' || $status !== '' || $tahun !== '' || $search !== '')
                    <a href="{{ route('riwayat-upload.index') }}" class="btn btn-quiet">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body-tight" style="overflow-x:auto">
            @if ($riwayat->isEmpty())
                <p class="text-muted" style="padding:18px">Belum ada riwayat unggahan{{ ($jenis || $status || $tahun || $search) ? ' yang cocok dengan filter' : '' }}.</p>
            @else
                <table class="data compact" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <th>Jenis</th>
                            <th>File</th>
                            <th>Tahun ajaran</th>
                            <th style="text-align:right">Baris</th>
                            <th style="text-align:right">Duplikat</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th style="text-align:center">Tampilkan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $i => $r)
                            @php
                                $chip = $statusChip[$r->status] ?? ['chip-info', $r->status];
                                $jenisLabel = $jenisList[$r->jenis] ?? $r->jenis;
                            @endphp
                            <tr>
                                <td class="tabular-nums">{{ $riwayat->firstItem() + $i }}</td>
                                <td style="white-space:nowrap">
                                    {{ \Illuminate\Support\Carbon::parse($r->created_at)->format('d/m/Y H:i') }}
                                    @if ((int) $r->ditampilkan === 0)
                                        <div><span class="chip chip-warn">disembunyikan</span></div>
                                    @endif
                                </td>
                                <td>{{ $jenisLabel }}</td>
                                <td title="{{ $r->nama_file }}" style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                    {{ $r->nama_file ?: '-' }}
                                </td>
                                <td style="white-space:nowrap">{{ $r->tahun_ajaran ?: '-' }}</td>
                                <td class="tabular-nums" style="text-align:right">{{ $angka($r->jumlah_baris) }}</td>
                                <td class="tabular-nums" style="text-align:right">{{ $angka($r->jumlah_duplikat) }}</td>
                                <td><span class="chip {{ $chip[0] }}">{{ $chip[1] }}</span></td>
                                <td style="max-width:280px;white-space:normal;font-size:12px">{{ $r->catatan ?: '-' }}</td>
                                <td style="text-align:center">
                                    <form method="POST" action="{{ route('riwayat-upload.toggle', $r->id) }}">
                                        @csrf
                                        <button type="submit"
                                                class="chip {{ (int) $r->ditampilkan === 1 ? 'chip-ok' : 'chip-danger' }}"
                                                style="border:0;cursor:pointer"
                                                title="{{ (int) $r->ditampilkan === 1 ? 'Klik untuk menyembunyikan data batch ini' : 'Klik untuk menampilkan kembali data batch ini' }}">
                                            {{ (int) $r->ditampilkan === 1 ? 'Tampil' : 'Sembunyi' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">{{ $riwayat->links() }}</div>
            @endif
        </div>
    </div>
@endsection
