@extends('layouts.dashboard')

@section('title', 'Peserta Didik PKL')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Peserta Didik PKL</h1>
            <p class="page-sub">Praktik kerja lapangan per industri, pembimbing, dan status pelaksanaan.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('upload.index') }}" class="btn">Upload Data</a>
            <a href="{{ route('peserta-pkl.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah
            </a>
        </div>
    </div>

    <div class="stat-row">
        <div class="stat">
            <p class="stat-label">Total peserta PKL</p>
            <p class="stat-value">{{ number_format($summary['total'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Sedang berjalan</p>
            <p class="stat-value">{{ number_format($summary['sedang_berjalan'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Belum mulai</p>
            <p class="stat-value">{{ number_format($summary['belum_mulai'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="stat">
            <p class="stat-label">Selesai</p>
            <p class="stat-value">{{ number_format($summary['selesai'] ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('peserta-pkl.index') }}" class="control-bar">
        <div class="field grow">
            <label for="q">Cari</label>
            <div class="search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input id="q" class="input" type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Nama peserta, industri, pembimbing">
            </div>
        </div>
        @if (!empty($tahunAjaranList))
            <div class="field">
                <label for="tahun_ajaran">Tahun ajaran</label>
                <select id="tahun_ajaran" name="tahun_ajaran" class="select">
                    @foreach ($tahunAjaranList as $ta)
                        <option value="{{ $ta }}" @selected($ta === $tahunAjaran)>{{ $ta }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="field">
            <label for="konsentrasi">Konsentrasi</label>
            <select id="konsentrasi" name="konsentrasi" class="select">
                <option value="">Semua</option>
                @foreach ($konsentrasiList as $kons)
                    <option value="{{ $kons }}" {{ ($konsentrasiFilter ?? '') === $kons ? 'selected' : '' }}>{{ $kons }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua</option>
                @foreach (['Belum Mulai', 'Sedang Berjalan', 'Selesai'] as $st)
                    <option value="{{ $st }}" {{ ($statusFilter ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="actions">
            <a href="{{ route('peserta-pkl.index') }}" class="btn btn-quiet">Reset</a>
            <button type="submit" class="btn">Terapkan</button>
        </div>
    </form>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar PKL</h2>
            <span class="small muted mono">{{ $peserta->total() }} baris</span>
        </div>

        @if (!$peserta->isEmpty())
            <form id="pklBulkForm" method="POST" action="{{ route('peserta-pkl.bulk-update') }}" class="bulk-panel">
                @csrf
                <div class="bulk-head">
                    <strong>Update data sekaligus</strong>
                    <span class="small muted">Terpilih: <span id="pklSelectedCount">0</span> baris · kolom kosong tidak diubah</span>
                </div>
                @error('bulk')<p class="field-error" style="margin-bottom:8px">{{ $message }}</p>@enderror
                @if (is_array($errors->get('ids'))) @foreach ($errors->get('ids') as $e) <p class="field-error">{{ $e }}</p> @endforeach @endif
                <div class="bulk-grid">
                    <div class="field">
                        <label for="bulk_status">Status</label>
                        <select id="bulk_status" name="status" class="select">
                            <option value="">Tidak diubah</option>
                            @foreach (['Belum Mulai', 'Sedang Berjalan', 'Selesai'] as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="bulk_tanggal_mulai">Tanggal mulai</label>
                        <input id="bulk_tanggal_mulai" name="tanggal_mulai" type="date" class="input">
                        @error('tanggal_mulai')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="bulk_tanggal_selesai">Tanggal selesai</label>
                        <input id="bulk_tanggal_selesai" name="tanggal_selesai" type="date" class="input">
                        @error('tanggal_selesai')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="bulk_industri">Industri</label>
                        <select id="bulk_industri" name="data_industri_id" class="select">
                            <option value="">Tidak diubah</option>
                            @foreach ($industriList as $industri)
                                <option value="{{ $industri->id }}">{{ $industri->nama_industri }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="bulk_pembimbing_1">Pembimbing I</label>
                        <input id="bulk_pembimbing_1" name="nama_pembimbing_1" class="input" placeholder="Kosongkan = tidak diubah">
                    </div>
                    <div class="field">
                        <label for="bulk_pembimbing_2">Pembimbing II</label>
                        <input id="bulk_pembimbing_2" name="nama_pembimbing_2" class="input" placeholder="Kosongkan = tidak diubah">
                    </div>
                    <div class="field">
                        <label for="bulk_tahun">Tahun pelajaran</label>
                        <select id="bulk_tahun" name="tahun_pelajaran" class="select">
                            <option value="">Tidak diubah</option>
                            @foreach (['2023', '2024', '2025', '2026'] as $thn)
                                <option value="{{ $thn }}">{{ $thn }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field bulk-action">
                        <button type="submit" class="btn btn-primary">Update data terpilih</button>
                    </div>
                </div>
            </form>
        @endif

        @if ($peserta->isEmpty())
            <div class="empty">
                <strong>Belum ada data PKL</strong>
                Impor dari dapodik atau tambahkan satu per satu.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:34px"><input type="checkbox" id="pklCheckAll" form="pklBulkForm" aria-label="Pilih semua baris di halaman ini"></th>
                            <th class="col-xs" style="width:40px">No</th>
                            <th>Nama peserta</th>
                            <th class="tight" style="width:130px">Kelas</th>
                            <th class="col-md col-sm">Industri</th>
                            <th>Pembimbing</th>
                            <th class="tight col-lg" style="width:190px">Periode</th>
                            <th class="tight" style="width:104px">Status</th>
                            <th style="width:104px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peserta as $item)
                            <tr>
                                <td><input type="checkbox" name="ids[]" value="{{ $item->id }}" form="pklBulkForm" class="pkl-check" aria-label="Pilih {{ $item->nama_peserta }}"></td>
                                <td class="num col-xs">{{ $peserta->firstItem() + $loop->index }}</td>
                                <td class="strong clip" title="{{ $item->nama_peserta }}">
                                    @php $siswaId = $item->peserta_didik_id ?? ($siswaMap[$item->nama_peserta] ?? null); @endphp
                                    @if ($siswaId)
                                        <a href="{{ route('peserta-aktif.show', $siswaId) }}" class="row-link"
                                           title="Buka data siswa">{{ $item->nama_peserta }}</a>
                                    @else
                                        {{ $item->nama_peserta }}
                                        <span class="chip chip-warn" title="Nama tidak ada di data peserta didik">tanpa siswa</span>
                                    @endif
                                    @if (!empty($item->nisn))
                                        <span class="muted mono small" style="display:block">{{ $item->nisn }}</span>
                                    @endif
                                </td>
                                <td class="tight">
                                    {{ $item->kelas }}
                                    <span class="muted small">{{ $item->konsentrasi_keahlian }}</span>
                                </td>
                                <td class="clip col-md col-sm" title="{{ $item->nama_industri }}">{{ $item->nama_industri }}</td>
                                <td class="clip-sm" title="{{ trim(($item->nama_pembimbing_1 ?? '') . ' / ' . ($item->nama_pembimbing_2 ?? ''), ' /') }}">
                                    {{ $item->nama_pembimbing_1 ?: '—' }}
                                    @if ($item->nama_pembimbing_2)
                                        <span class="muted"> / {{ $item->nama_pembimbing_2 }}</span>
                                    @endif
                                </td>
                                <td class="mono small tight col-lg">
                                    {{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') : '—' }}
                                    @if ($item->tanggal_selesai)
                                        <span class="muted">– {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') }}</span>
                                    @endif
                                </td>
                                <td class="tight">
                                    <span class="chip {{ $item->status === 'Selesai' ? 'chip-ok' : ($item->status === 'Sedang Berjalan' ? 'chip-info' : 'chip-warn') }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('peserta-pkl.edit', $item->id) }}" class="row-link">Edit</a>
                                        <form method="POST" action="{{ route('peserta-pkl.destroy', $item->id) }}"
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
            <div class="pagination">{{ $peserta->links() }}</div>
        @endif
    </div>
@push('scripts')
<script>
(() => {
    const form = document.getElementById('pklBulkForm');
    if (!form) return;
    const checks = Array.from(document.querySelectorAll('.pkl-check'));
    const all = document.getElementById('pklCheckAll');
    const count = document.getElementById('pklSelectedCount');
    const sync = () => {
        const n = checks.filter(c => c.checked).length;
        if (count) count.textContent = n;
        if (all) {
            all.checked = n > 0 && n === checks.length;
            all.indeterminate = n > 0 && n < checks.length;
        }
    };
    if (all) all.addEventListener('change', () => {
        checks.forEach(c => { c.checked = all.checked; });
        sync();
    });
    checks.forEach(c => c.addEventListener('change', sync));
    form.addEventListener('submit', (e) => {
        const n = checks.filter(c => c.checked).length;
        if (n === 0) {
            e.preventDefault();
            alert('Centang minimal satu data PKL yang mau diubah.');
            return;
        }
        const fields = Array.from(form.querySelectorAll('select, input')).filter(el => el.name && el.type !== 'hidden' && el.value !== '' && el.name !== 'status');
        if (!confirm('Update ' + n + ' data PKL sekaligus?')) e.preventDefault();
    });
    sync();
})();
</script>
@endpush
@endsection