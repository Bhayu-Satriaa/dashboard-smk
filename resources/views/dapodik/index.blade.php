@extends('layouts.dashboard')

@section('title', $def['label'])

@section('content')
    @php
        $ic = fn (string $name) => \App\Support\Icons::svg($name);
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $def['label'] }}</h1>
            <p class="page-sub">
                Data dari sheet <span class="mono">{{ $def['sheet'][0] }}</span> dapodik.
                Semua kolom asli tersimpan; tabel ini menampilkan yang dipakai.
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('upload.index') }}" class="btn">{!! $ic('upload') !!} Upload Data</a>
        </div>
    </div>

    @if (!empty($widgetPtk))
        @php
            $act = fn (string $st, string $jn): string => (($statusFilter ?? '') === $st && ($jenisFilter ?? '') === $jn) ? ' is-on' : '';
            $ta = ['tahun' => $tahun];
            $fig = fn (int $n) => number_format($n, 0, ',', '.');
        @endphp
        <div class="stat-row" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr))">
            <a href="{{ route('dapodik.index', array_merge(['data-guru'], $ta)) }}" class="stat stat-link{{ $act('', '') }}" title="Semua PTK">
                <p class="stat-label">Total PTK <span class="stat-go">→</span></p>
                <p class="stat-value">{{ $fig($widgetPtk['total']) }}</p>
                <p class="stat-meta">semua status · {{ $tahun }}</p>
            </a>
            <a href="{{ route('dapodik.index', array_merge(['data-guru'], $ta, ['jenis' => 'guru'])) }}" class="stat stat-link{{ $act('', 'guru') }}" title="Filter Guru">
                <p class="stat-label">Guru <span class="stat-go">→</span></p>
                <p class="stat-value">{{ $fig($widgetPtk['guru']) }}</p>
                <p class="stat-meta">jenis PTK Guru</p>
            </a>
            <a href="{{ route('dapodik.index', array_merge(['data-guru'], $ta, ['jenis' => 'tendik'])) }}" class="stat stat-link{{ $act('', 'tendik') }}" title="Filter Tenaga Kependidikan">
                <p class="stat-label">Tenaga kependidikan <span class="stat-go">→</span></p>
                <p class="stat-value">{{ $fig($widgetPtk['tendik']) }}</p>
                <p class="stat-meta">jenis PTK tendik</p>
            </a>
            <a href="{{ route('dapodik.index', array_merge(['data-guru'], $ta, ['status' => 'pppk'])) }}" class="stat stat-link{{ $act('pppk', '') }}" title="Filter PPPK">
                <p class="stat-label">PPPK <span class="stat-go">→</span></p>
                <p class="stat-value">{{ $fig($widgetPtk['pppk']) }}</p>
                <p class="stat-meta">status kepegawaian</p>
            </a>
            <a href="{{ route('dapodik.index', array_merge(['data-guru'], $ta, ['status' => 'pppk-paruh'])) }}" class="stat stat-link{{ $act('pppk-paruh', '') }}" title="Filter PPPK Paruh Waktu">
                <p class="stat-label">PPPK paruh waktu <span class="stat-go">→</span></p>
                <p class="stat-value">{{ $fig($widgetPtk['pppk_paruh']) }}</p>
                <p class="stat-meta">status kepegawaian</p>
            </a>
            <a href="{{ route('dapodik.index', array_merge(['data-guru'], $ta, ['status' => 'asn'])) }}" class="stat stat-link{{ $act('asn', '') }}" title="Filter ASN / PNS">
                <p class="stat-label">ASN / PNS <span class="stat-go">→</span></p>
                <p class="stat-value">{{ $fig($widgetPtk['asn']) }}</p>
                <p class="stat-meta">status kepegawaian</p>
            </a>
            <a href="{{ route('dapodik.index', array_merge(['data-guru'], $ta, ['status' => 'honor'])) }}" class="stat stat-link{{ $act('honor', '') }}" title="Filter Honor">
                <p class="stat-label">Honor <span class="stat-go">→</span></p>
                <p class="stat-value">{{ $fig($widgetPtk['honor']) }}</p>
                <p class="stat-meta">guru/tenaga honor</p>
            </a>
        </div>
    @endif

    <form method="GET" action="{{ route('dapodik.index', $slug) }}" class="control-bar">
        @if ($slug === 'mou-kerjasama')
            <input type="hidden" name="mou" value="{{ $modeMou ?? 'ada' }}">
        @endif
        @if (!empty($jenisFilter))
            <input type="hidden" name="jenis" value="{{ $jenisFilter }}">
        @endif
        <div class="field grow">
            <label for="q">Cari</label>
            <div class="search-wrap">
                {!! $ic('search') !!}
                <input id="q" class="input" type="text" name="search" value="{{ $search }}"
                       placeholder="Kata kunci pada {{ strtolower(implode(', ', array_slice(array_keys($def['list']), 0, 3))) }}">
            </div>
        </div>
        @if (!empty($statusOpsi))
            <div class="field">
                <label for="status">Status PTK</label>
                <select id="status" name="status" class="select" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    @foreach ($statusOpsi as $val => $label)
                        <option value="{{ $val }}" @selected($statusFilter === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        @if (!empty($tahunList))
            <div class="field">
                <label for="tahun">Tahun ajaran</label>
                <select id="tahun" name="tahun" class="input" onchange="this.form.submit()">
                    @foreach ($tahunList as $t)
                        <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="actions">
            <a href="{{ route('dapodik.index', $slug) }}" class="btn btn-quiet">Reset</a>
            <button type="submit" class="btn">Cari</button>
        </div>
    </form>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar {{ $slug === 'data-guru' ? 'PTK' : strtolower($def['label']) }}</h2>
            <div class="head-actions">
                @if (!empty($ringkasDokumen))
                    <form method="GET" action="{{ route('dapodik.index', $slug) }}" class="mou-filter">
                        @foreach (request()->except(['mou', 'page']) as $k => $v)
                            @if (is_scalar($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                        @endforeach
                        <label for="mou" class="small muted">Tampilkan</label>
                        <select id="mou" name="mou" class="select select-sm" onchange="this.form.submit()">
                            <option value="ada" @selected(($modeMou ?? 'ada') === 'ada')>Punya nomor MoU ({{ number_format($ringkasDokumen['punya'], 0, ',', '.') }})</option>
                            <option value="belum" @selected(($modeMou ?? 'ada') === 'belum')>Belum punya nomor ({{ number_format($ringkasDokumen['belum'], 0, ',', '.') }})</option>
                            <option value="semua" @selected(($modeMou ?? 'ada') === 'semua')>Semua ({{ number_format($ringkasDokumen['total'], 0, ',', '.') }})</option>
                        </select>
                        <noscript><button type="submit" class="btn btn-quiet btn-sm">Terapkan</button></noscript>
                    </form>
                    <span class="chip chip-ok">punya {{ number_format($ringkasDokumen['punya'], 0, ',', '.') }}</span>
                    <span class="chip chip-warn">belum {{ number_format($ringkasDokumen['belum'], 0, ',', '.') }}</span>
                    @if (($ringkasDokumen['berkas'] ?? 0) > 0)
                        <span class="chip chip-info">{{ number_format($ringkasDokumen['berkas'], 0, ',', '.') }} berkas</span>
                    @endif
                @endif
                @if (!empty($jenisFilter) || !empty($statusFilter))
                    <span class="chip chip-info">Filter: {{ $jenisFilter ?: 'semua jenis' }} · {{ $statusFilter ?: 'semua status' }}</span>
                @endif
                <span class="small muted mono">
                    @if (!empty($tahunList)){{ $tahun }} · @endif{{ number_format($data->total(), 0, ',', '.') }} {{ $def['unit'] }}
                </span>
            </div>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>{{ $search !== '' ? 'Tidak ada hasil untuk "' . $search . '"' : 'Belum ada data' }}</strong>
                {{ $search !== '' ? 'Ubah kata kunci atau reset filter.' : 'Belum ada data untuk tahun ajaran ' . $tahun . '. Unggah file dapodik di halaman Upload Data.' }}
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:52px">No</th>
                            @foreach (array_keys($def['list']) as $label)
                                <th>{{ $label }}</th>
                            @endforeach
                            @if ($slug === 'mou-kerjasama')
                                <th style="width:104px">Dokumen</th>
                            @endif
                            <th style="width:80px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $i => $item)
                            <tr>
                                <td class="mono muted">{{ $data->firstItem() + $i }}</td>
                                @foreach ($def['list'] as $field)
                                    @php $value = $item->{$field} ?? null; @endphp
                                    @if ($loop->first)
                                        <td class="strong">{{ $value ?: '—' }}</td>
                                    @elseif ($field === 'tanggal_mulai' || $field === 'tgl_mulai')
                                        <td class="mono small">
                                            {{ $value ? date('d/m/Y', strtotime($value)) : '—' }}
                                            @if (!empty($item->tanggal_selesai))
                                                <span class="muted">– {{ date('d/m/Y', strtotime($item->tanggal_selesai)) }}</span>
                                            @elseif (!empty($item->tgl_selesai))
                                                <span class="muted">– {{ date('d/m/Y', strtotime($item->tgl_selesai)) }}</span>
                                            @endif
                                        </td>
                                    @elseif ($field === 'besar_bantuan')
                                        <td class="mono small">{{ $value !== null ? 'Rp ' . number_format((float) $value, 0, ',', '.') : '—' }}</td>
                                    @else
                                        <td class="small">{{ $value !== null && $value !== '' ? $value : '—' }}</td>
                                    @endif
                                @endforeach
                                @if ($slug === 'mou-kerjasama')
                                    <td class="small">
                                        @php $jml = $dokumenPerMitra[$item->nama_dudi] ?? 0; @endphp
                                        @if ($jml > 0)
                                            <span class="chip chip-ok">{{ $jml }} berkas</span>
                                        @else
                                            <span class="muted">belum</span>
                                        @endif
                                    </td>
                                @endif
                                <td class="actions">
                                    <a href="{{ route('dapodik.show', [$slug, $item->id]) }}" class="row-link">Detail</a>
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