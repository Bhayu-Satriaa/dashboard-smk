@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    @php
        $totalAlumni = $alumniStats['total'] ?? 0;
        $pct = fn ($n) => $totalAlumni > 0 ? round($n / $totalAlumni * 100, 1) : 0;
        $pctFmt = fn ($n) => number_format($pct($n), 1, ',', '.');
        $pklTotal = ($pklStats['belum_mulai'] ?? 0) + ($pklStats['sedang_berjalan'] ?? 0) + ($pklStats['selesai'] ?? 0);
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">Ringkasan Bursa Kerja Khusus</h1>
            <p class="page-sub">Rekap data pokok sekolah: peserta didik, PKL, mitra industri, dan penelusuran lulusan.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('alumni-bekerja.export') }}" class="btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><path d="M7 11l5 5 5-5"/><path d="M12 16V4"/></svg>
                Unduh Data Lulusan
            </a>
            <a href="{{ route('peserta-aktif.index') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><path d="M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Lihat Data Peserta Didik
            </a>
        </div>
    </div>

    <div class="stat-row" style="grid-template-columns:repeat(auto-fit,minmax(190px,1fr))">
        <a href="{{ route('peserta-aktif.index') }}" class="stat stat-link" title="Buka Peserta Didik Aktif">
            <p class="stat-label">Peserta didik aktif <span class="stat-go">→</span></p>
            <p class="stat-value">{{ number_format($countAktif, 0, ',', '.') }}</p>
            @php
                $totalDapodik = (int) (optional(optional($statistik ?? collect())->get('Jenis kelamin'))->firstWhere('label', 'Total')->total ?? 0);
            @endphp
            <p class="stat-meta">Mengulang {{ number_format($countMengulang, 0, ',', '.') }} · berhenti {{ number_format($countBerhenti, 0, ',', '.') }}</p>
        </a>
        <a href="{{ route('peserta-pkl.index') }}" class="stat stat-link" title="Buka Peserta PKL">
            <p class="stat-label">Peserta PKL <span class="stat-go">→</span></p>
            <p class="stat-value">{{ number_format($countPkl, 0, ',', '.') }}</p>
            <p class="stat-meta">{{ number_format($pklStats['selesai'] ?? 0, 0, ',', '.') }} selesai · {{ number_format($pklStats['sedang_berjalan'] ?? 0, 0, ',', '.') }} berjalan</p>
        </a>
        <a href="{{ route('data-industri.index') }}" class="stat stat-link" title="Buka Data Industri">
            <p class="stat-label">Mitra industri <span class="stat-go">→</span></p>
            <p class="stat-value">{{ number_format($countIndustri, 0, ',', '.') }}</p>
            <p class="stat-meta">{{ number_format($dapodik['mou'] ?? 0, 0, ',', '.') }} dokumen MoU</p>
        </a>
        <a href="{{ route('alumni-bekerja.index') }}" class="stat stat-link" title="Buka Responden Lulusan">
            <p class="stat-label">Responden terlacak <span class="stat-go">→</span></p>
            <p class="stat-value">{{ number_format($totalAlumni, 0, ',', '.') }}</p>
            <p class="stat-meta">{{ $pctFmt($alumniStats['bekerja'] ?? 0) }}% bekerja · {{ $pctFmt($alumniStats['kuliah'] ?? 0) }}% kuliah</p>
        </a>
        <a href="{{ route('penelusuran.index') }}" class="stat stat-link" title="Buka Rekap Penelusuran">
            <p class="stat-label">Pengisian tracer <span class="stat-go">→</span></p>
            <p class="stat-value">{{ $tracerPersen ?? 0 }}%</p>
            <p class="stat-meta">{{ number_format($totalAlumni, 0, ',', '.') }} dari {{ number_format($lulusan ?? 0, 0, ',', '.') }} lulusan</p>
        </a>
    </div>


    {{-- Ringkasan hasil impor dapodik --}}
    <div class="card" style="margin-bottom:14px">
        <div class="card-head">
            <h2 class="card-title">Data pokok dari dapodik</h2>
            <span class="small muted mono">tahun ajaran {{ $tahun ?? \App\Support\TahunAjaran::berjalan() }}</span>
        </div>
        <div class="card-body">
            <div class="stat-row stat-row-tight">
                <a href="{{ route('dapodik.index', ['data-guru']) }}" class="stat stat-flat stat-link" title="Buka Data Guru (PTK)">
                    <p class="stat-label">Guru & tenaga kependidikan <span class="stat-go">→</span></p>
                    <p class="stat-value">{{ number_format($dapodik['guru'] ?? 0, 0, ',', '.') }}</p>
                </a>
                <a href="{{ route('dapodik.index', ['mou-kerjasama']) }}" class="stat stat-flat stat-link" title="Buka MoU Kerjasama">
                    <p class="stat-label">MoU kerjasama <span class="stat-go">→</span></p>
                    <p class="stat-value">{{ number_format($dapodik['mou'] ?? 0, 0, ',', '.') }}</p>
                </a>
                <a href="{{ route('dapodik.index', ['rombel']) }}" class="stat stat-flat stat-link" title="Buka Rombongan Belajar">
                    <p class="stat-label">Rombongan belajar <span class="stat-go">→</span></p>
                    <p class="stat-value">{{ number_format($dapodik['rombel'] ?? 0, 0, ',', '.') }}</p>
                </a>
                <a href="{{ route('dapodik.index', ['kompetensi-keahlian']) }}" class="stat stat-flat stat-link" title="Buka Kompetensi Keahlian">
                    <p class="stat-label">Kompetensi keahlian <span class="stat-go">→</span></p>
                    <p class="stat-value">{{ number_format($dapodik['jurusan'] ?? 0, 0, ',', '.') }}</p>
                </a>
            </div>

            @if (!empty($statistik) && $statistik->isNotEmpty())
                <div class="bar-section" style="border-top:1px solid var(--line);margin-top:14px;padding-top:14px">
                    <p class="bar-section-title">Sebaran peserta didik menurut dapodik</p>
                    <p class="small muted" style="margin:-2px 0 10px">
                        Sumber: sheet "Peserta Didik" pada file profil dapodik. Angkanya bisa berbeda
                        satu-dua siswa dengan daftar peserta didik (file <span class="mono">daftar_pd</span>)
                        bila kedua file diunduh pada tanggal berbeda.
                    </p>

                    @foreach ($statistik as $kelompok => $butir)
                        @php
                            // Blok tanpa baris "Total" (mis. penghasilan) dijumlahkan.
                            $totalRow = $butir->firstWhere('label', 'Total');
                            $total = (int) ($totalRow->total ?? $butir->sum(fn ($r) => (int) $r->total));
                        @endphp
                        <div class="stat-block">
                            <p class="stat-block-title">{{ $kelompok }}{{ $total ? ' · ' . number_format($total, 0, ',', '.') : '' }}</p>
                            <div class="bar-list">
                                @foreach ($butir->where('label', '!=', 'Total') as $row)
                                    <div class="bar-item">
                                        <span>{{ $row->label }}</span>
                                        <span class="bar-value">{{ number_format((int) $row->total, 0, ',', '.') }}@if ($total) · {{ number_format($total > 0 ? (int) $row->total / $total * 100 : 0, 1, ',', '.') }}%@endif</span>
                                        <span class="bar-track">
                                            <span class="bar-fill" style="width: {{ $total > 0 ? min(100, (int) $row->total / $total * 100) : 0 }}%"></span>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="small muted" style="margin-top:12px">
                    Statistik belum ada. Unggah file profil dapodik di halaman Upload Data.
                </p>
            @endif
        </div>
    </div>

    <div class="split split-70-30">
        <div class="card">
            <div class="card-head">
                <h2 class="card-title">Status lulusan</h2>
                <a href="{{ route('alumni-bekerja.index') }}" class="link-quiet">Buka penelusuran</a>
            </div>
            <div class="card-body">
                @if ($totalAlumni > 0)
                    <div class="bar-head">
                        <span>Status setelah lulus</span>
                        <span style="text-align:right">Jumlah · % dari {{ number_format($totalAlumni, 0, ',', '.') }} (multi-jawab)</span>
                    </div>
                    <div class="bar-list">
                        @foreach ([
                            ['Bekerja', $alumniStats['bekerja'] ?? 0, 'ok'],
                            ['Melanjutkan studi', $alumniStats['kuliah'] ?? 0, 'info'],
                            ['Wirausaha', $alumniStats['wirausaha'] ?? 0, ''],
                            ['Belum bekerja', $alumniStats['pengangguran'] ?? 0, 'warn'],
                        ] as [$label, $value, $tone])
                            <div class="bar-item">
                                <span>{{ $label }}</span>
                                <span class="bar-value">{{ number_format($value, 0, ',', '.') }} · {{ $pctFmt($value) }}%</span>
                                <span class="bar-track">
                                    <span class="bar-fill {{ $tone }}" style="width: {{ min(100, $pct($value)) }}%"></span>
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="bar-section">
                        <p class="bar-section-title">Status PKL</p>
                        <div class="bar-item">
                            <span>Selesai</span>
                            <span class="bar-value">{{ number_format($pklStats['selesai'] ?? 0, 0, ',', '.') }} · {{ number_format($pklTotal > 0 ? ($pklStats['selesai'] ?? 0) / $pklTotal * 100 : 0, 1, ',', '.') }}%</span>
                            <span class="bar-track">
                                @php $done = $pklTotal > 0 ? round(($pklStats['selesai'] ?? 0) / $pklTotal * 100, 1) : 0; @endphp
                                <span class="bar-fill" style="width: {{ $done }}%"></span>
                            </span>
                        </div>
                        <p class="hint" style="margin-top:8px">
                            {{ number_format($pklTotal, 0, ',', '.') }} peserta PKL:
                            {{ number_format($pklStats['sedang_berjalan'] ?? 0, 0, ',', '.') }} berjalan,
                            {{ number_format($pklStats['belum_mulai'] ?? 0, 0, ',', '.') }} belum mulai
                        </p>
                    </div>

                    <p class="hint" style="margin-top:14px">
                        Kategori bisa bertumpang tindih — alumni yang kuliah sambil bekerja masuk hitungan
                        "bekerja" dan "melanjutkan studi". Karena itu jumlah baris melebihi {{ number_format($totalAlumni, 0, ',', '.') }} responden
                        dan total persen melebihi 100%.
                    </p>
                @else
                    <div class="empty">
                        <strong>Belum ada data lulusan</strong>
                        Impor data penelusuran alumni untuk melihat sebaran status.
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <h2 class="card-title">Mitra industri terbaru</h2>
                <a href="{{ route('data-industri.index') }}" class="link-quiet">Semua</a>
            </div>
            @if ($recentIndustri->isEmpty())
                <div class="empty">Belum ada data industri.</div>
            @else
                <div class="rank-list">
                    @foreach ($recentIndustri as $i => $industri)
                        <div class="rank-item">
                            <span class="idx">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="name" title="{{ $industri->nama_industri }}">{{ $industri->nama_industri }}</span>
                            <span class="meta">{{ $industri->kab_kota ?: '-' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="split split-70-30" style="margin-top:14px">
        <div class="card">
            <div class="card-head">
                <h2 class="card-title">PKL terbaru</h2>
                <a href="{{ route('peserta-pkl.index') }}" class="link-quiet">Semua</a>
            </div>
            @if ($recentPkl->isEmpty())
                <div class="empty">Belum ada data PKL.</div>
            @else
                <div class="table-wrap">
                    <table class="data compact">
                        <thead>
                            <tr>
                                <th>Nama peserta</th>
                                <th>Kelas</th>
                                <th>Industri</th>
                                <th>Mulai</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentPkl as $pkl)
                                <tr>
                                    <td class="strong">{{ $pkl->nama_peserta }}</td>
                                    <td>{{ $pkl->kelas }}</td>
                                    <td>{{ $pkl->nama_industri }}</td>
                                    <td class="num">{{ $pkl->tanggal_mulai }}</td>
                                    <td>
                                        <span class="chip {{ $pkl->status === 'Selesai' ? 'chip-ok' : ($pkl->status === 'Sedang Berjalan' ? 'chip-info' : 'chip-warn') }}">
                                            {{ $pkl->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card">
            <div class="card-head">
                <h2 class="card-title">Lulusan terbaru</h2>
                <a href="{{ route('alumni-bekerja.index') }}" class="link-quiet">Semua</a>
            </div>
            @if ($recentAlumni->isEmpty())
                <div class="empty">Belum ada data lulusan.</div>
            @else
                <div class="rank-list">
                    @foreach ($recentAlumni as $alumni)
                        <div class="rank-item">
                            <span class="name">{{ $alumni->nama_alumni }}</span>
                            <span class="meta">{{ $alumni->tahun_lulus }} · {{ $alumni->status ?: '-' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection