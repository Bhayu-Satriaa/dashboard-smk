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

            @if (empty($statistik) || $statistik->isEmpty())
                <p class="small muted" style="margin-top:12px">
                    Statistik belum ada. Unggah file profil dapodik di halaman Upload Data.
                </p>
            @endif
        </div>
    </div>

    {{-- Sebaran peserta didik menurut dapodik: widget Chart.js + tab kategori --}}
    @if (!empty($statistik) && $statistik->isNotEmpty())
        @php
            $sebaran = [];
            foreach ($statistik as $kelompok => $butir) {
                $totalRow = $butir->firstWhere('label', 'Total');
                $totalKel = (int) ($totalRow->total ?? $butir->sum(fn ($r) => (int) $r->total));
                $rows = $butir->where('label', '!=', 'Total')
                    ->map(fn ($r) => ['label' => (string) $r->label, 'n' => (int) $r->total])
                    ->values()->all();
                $sebaran[] = ['kelompok' => (string) $kelompok, 'total' => $totalKel, 'rows' => $rows];
            }
        @endphp
        <div class="card" style="margin-bottom:14px">
            <div class="card-head">
                <div>
                    <h2 class="card-title">Sebaran peserta didik menurut dapodik</h2>
                    <p class="small muted" style="margin-top:2px">
                        Sumber: sheet "Peserta Didik" pada file profil dapodik. Angkanya bisa berbeda satu-dua siswa
                        dengan daftar peserta didik (<span class="mono">daftar_pd</span>) bila diunduh pada tanggal berbeda.
                    </p>
                </div>
                <span class="chip chip-info">Widget</span>
            </div>
            <div class="card-body">
                <div class="seg" id="sebaranTabs" style="margin-bottom:14px">
                    @foreach ($sebaran as $i => $sb)
                        <button type="button" class="{{ $i === 0 ? 'on' : '' }}" data-idx="{{ $i }}">{{ $sb['kelompok'] }}</button>
                    @endforeach
                </div>
                <div class="chart-split">
                    <div class="chart-box"><canvas id="chartSebaran"></canvas></div>
                    <div class="chart-legend" id="sebaranLegend"></div>
                </div>
            </div>
        </div>
    @endif

    <div class="split split-70-30">
        <div class="card">
            <div class="card-head">
                <h2 class="card-title">Status lulusan</h2>
                <a href="{{ route('alumni-bekerja.index') }}" class="link-quiet">Buka penelusuran</a>
            </div>
            <div class="card-body">
                @if ($totalAlumni > 0)
                    <div class="chart-box" style="height:210px"><canvas id="chartStatusLulusan"></canvas></div>

                    <div class="bar-section">
                        <p class="bar-section-title">Status PKL · {{ number_format($pklTotal, 0, ',', '.') }} peserta</p>
                        <div class="pill-row">
                            <span class="chip chip-ok">Selesai {{ number_format($pklStats['selesai'] ?? 0, 0, ',', '.') }}</span>
                            <span class="chip chip-info">Sedang berjalan {{ number_format($pklStats['sedang_berjalan'] ?? 0, 0, ',', '.') }}</span>
                            <span class="chip chip-warn">Belum mulai {{ number_format($pklStats['belum_mulai'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <p class="hint" style="margin-top:12px">
                        Status alumni bisa bertumpang tindih (mis. kuliah sambil bekerja), jadi total persen bisa melebihi 100%
                        dari {{ number_format($totalAlumni, 0, ',', '.') }} responden.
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
                <h2 class="card-title">Mitra industri punya nomor MoU</h2>
                <a href="{{ route('dapodik.index', ['mou-kerjasama']) }}" class="link-quiet">Semua</a>
            </div>
            @if ($recentIndustri->isEmpty())
                <div class="empty">Belum ada mitra industri dengan nomor MoU.</div>
            @else
                <div class="rank-list">
                    @foreach ($recentIndustri as $i => $industri)
                        <div class="rank-item">
                            <span class="idx">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="name" title="{{ $industri->nama_industri }}">{{ $industri->nama_industri }}</span>
                            <span class="meta mono" title="Nomor MoU">{{ $industri->nomor_mou ?: '-' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Prestasi siswa terbaru (menggantikan PKL terbaru & lulusan terbaru) --}}
    <div class="card" style="margin-top:14px">
        <div class="card-head">
            <h2 class="card-title">Prestasi siswa terbaru</h2>
            <a href="{{ route('prestasi.index') }}" class="link-quiet">Semua</a>
        </div>
        @if ($recentPrestasi->isEmpty())
            <div class="empty">
                <strong>Belum ada data prestasi</strong>
                Input prestasi siswa dari menu Prestasi Siswa.
            </div>
        @else
            <div class="table-wrap">
                <table class="data compact">
                    <thead>
                        <tr>
                            <th>Nama siswa</th>
                            <th>Lomba</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Tingkat</th>
                            <th>Juara</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentPrestasi as $pr)
                            <tr>
                                <td class="strong">{{ $pr->nama_siswa }}</td>
                                <td>{{ $pr->nama_lomba }}</td>
                                <td class="num">{{ $pr->tahun }}</td>
                                <td>
                                    <span class="chip {{ ($pr->kategori ?? '') === 'Akademik' ? 'chip-info' : 'chip-warn' }}">{{ $pr->kategori ?: '-' }}</span>
                                </td>
                                <td>{{ $pr->tingkat_lomba ?: '-' }}</td>
                                <td>{{ $pr->juara ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
(function () {
    if (!window.Chart) return;

    const PALETTE = ['#2563eb', '#f59e0b', '#10b981', '#7c3aed', '#ef4444', '#0ea5e9', '#14b8a6', '#f97316', '#6366f1', '#64748b', '#84cc16', '#a855f7'];
    const fmt = (n) => Number(n || 0).toLocaleString('id-ID');
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    function legendHtml(rows, total) {
        return rows.filter(r => r.n > 0).map((r, i) => {
            const pct = total > 0 ? (r.n / total * 100).toFixed(1).replace('.', ',') : '0';
            return '<div class="legend-row"><span class="legend-dot" style="background:' + PALETTE[i % PALETTE.length] + '"></span>'
                + '<span class="legend-label">' + esc(r.label) + '</span>'
                + '<span class="legend-val">' + fmt(r.n) + ' · ' + pct + '%</span></div>';
        }).join('') || '<p class="small muted">Tidak ada data.</p>';
    }

    const centerText = {
        id: 'centerText',
        afterDraw(chart) {
            const txt = chart.$centerText;
            if (!txt) return;
            const { ctx, chartArea } = chart;
            const cx = (chartArea.left + chartArea.right) / 2;
            const cy = (chartArea.top + chartArea.bottom) / 2;
            ctx.save();
            ctx.textAlign = 'center';
            ctx.fillStyle = '#0f172a';
            ctx.font = '800 22px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(txt.value, cx, cy - 2);
            ctx.fillStyle = '#64748b';
            ctx.font = '600 11px "Plus Jakarta Sans", system-ui, sans-serif';
            ctx.fillText(txt.label, cx, cy + 14);
            ctx.restore();
        }
    };

    // ---- Status lulusan: horizontal bar (multi-jawab, jadi bukan doughnut) ----
    const statusEl = document.getElementById('chartStatusLulusan');
    if (statusEl) {
        const rows = [
            { label: 'Bekerja', n: @json((int) ($alumniStats['bekerja'] ?? 0)), color: '#10b981' },
            { label: 'Melanjutkan studi', n: @json((int) ($alumniStats['kuliah'] ?? 0)), color: '#3b82f6' },
            { label: 'Wirausaha', n: @json((int) ($alumniStats['wirausaha'] ?? 0)), color: '#f59e0b' },
            { label: 'Belum bekerja', n: @json((int) ($alumniStats['pengangguran'] ?? 0)), color: '#94a3b8' },
        ];
        const total = @json((int) $totalAlumni);

        const barLabel = {
            id: 'barLabel',
            afterDatasetsDraw(chart) {
                const { ctx } = chart;
                const meta = chart.getDatasetMeta(0);
                meta.data.forEach((el, i) => {
                    const val = chart.data.datasets[0].data[i] || 0;
                    const pct = total ? (val / total * 100).toFixed(1).replace('.', ',') : '0';
                    ctx.save();
                    ctx.fillStyle = '#334155';
                    ctx.font = '700 11.5px "Plus Jakarta Sans", system-ui, sans-serif';
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(fmt(val) + ' · ' + pct + '%', el.x + 8, el.y);
                    ctx.restore();
                });
            }
        };

        new Chart(statusEl, {
            type: 'bar',
            data: {
                labels: rows.map(r => r.label),
                datasets: [{ data: rows.map(r => r.n), backgroundColor: rows.map(r => r.color), borderRadius: 7, barThickness: 20 }]
            },
            plugins: [barLabel],
            options: {
                layout: { padding: { right: 86 } },
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (c) => ' ' + fmt(c.raw) + ' alumni (' + (total ? (c.raw / total * 100).toFixed(1) : 0) + '%)' } }
                },
                scales: {
                    x: { beginAtZero: true, grace: '18%', grid: { color: '#f1f5f9' }, ticks: { precision: 0 } },
                    y: { grid: { display: false }, ticks: { font: { size: 11.5, weight: '600' }, color: '#334155' } }
                }
            }
        });
    }

    // ---- Sebaran peserta didik (doughnut + tab kategori) ----
    const sebaranEl = document.getElementById('chartSebaran');
    const SEBARAN = @json($sebaran ?? []);
    if (sebaranEl && SEBARAN.length) {
        let chartSebaran = null;
        const render = (idx) => {
            const s = SEBARAN[idx];
            const rows = s.rows.filter(r => r.n > 0);
            const legend = document.getElementById('sebaranLegend');
            if (legend) legend.innerHTML = legendHtml(s.rows.map((r, i) => r), s.total);
            if (chartSebaran) chartSebaran.destroy();
            chartSebaran = new Chart(sebaranEl, {
                type: 'doughnut',
                data: {
                    labels: rows.map(r => r.label),
                    datasets: [{ data: rows.map(r => r.n), backgroundColor: rows.map((r, i) => PALETTE[i % PALETTE.length]), borderColor: '#fff', borderWidth: 3, hoverOffset: 6 }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '62%',
                    plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' ' + c.label + ': ' + fmt(c.raw) + ' (' + (s.total ? (c.raw / s.total * 100).toFixed(1) : 0) + '%)' } } }
                },
                plugins: [centerText]
            });
            chartSebaran.$centerText = { value: fmt(s.total), label: 'siswa' };
            chartSebaran.update();
        };

        document.querySelectorAll('#sebaranTabs button').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#sebaranTabs button').forEach(b => b.classList.remove('on'));
                btn.classList.add('on');
                render(Number(btn.dataset.idx));
            });
        });
        render(0);
    }
})();
</script>
@endpush
