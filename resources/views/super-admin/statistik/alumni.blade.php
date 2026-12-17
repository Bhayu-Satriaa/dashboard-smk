@extends('super-admin.layouts.dashboard')

@section('title', 'Statistik Alumni – '.$sekolah->NAMA_SEKOLAH)

@section('content')
@php
    $angka = fn ($v) => number_format((int) $v, 0, ',', '.');
    $kartu = [
        ['label' => 'Total Alumni', 'nilai' => $stats['total'], 'persen' => null, 'bg' => 'linear-gradient(135deg,#2563eb,#1e40af)'],
        ['label' => 'Bekerja', 'nilai' => $stats['bekerja'], 'persen' => $stats['persen_bekerja'], 'bg' => 'linear-gradient(135deg,#047857,#065f46)'],
        ['label' => 'Melanjutkan Studi', 'nilai' => $stats['kuliah'], 'persen' => $stats['persen_kuliah'], 'bg' => 'linear-gradient(135deg,#c2410c,#9a3412)'],
        ['label' => 'Wirausaha', 'nilai' => $stats['wirausaha'], 'persen' => $stats['persen_wirausaha'], 'bg' => 'linear-gradient(135deg,#7c3aed,#5b21b6)'],
        ['label' => 'Pengangguran', 'nilai' => $stats['pengangguran'], 'persen' => $stats['persen_pengangguran'], 'bg' => 'linear-gradient(135deg,#475569,#334155)'],
    ];
    $chartTahun = collect($tahunList)->map(fn ($t) => array_merge(['tahun' => (string) $t], $statsPerTahun[$t]))->values();
    $sekolahJson = [
        'nama' => $sekolah->NAMA_SEKOLAH,
        'npsn' => $sekolah->NPSN,
        'kota' => $sekolah->KAB_KOTA,
        'status' => $sekolah->STATUS,
    ];
@endphp

<div class="max-w-7xl mx-auto">
    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
        <a href="{{ route('super-admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
        <span>›</span>
        <a href="{{ route('super-admin.dashboard', ['kota' => $sekolah->KAB_KOTA]) }}" class="hover:text-blue-600">{{ $sekolah->KAB_KOTA }}</a>
        <span>›</span>
        <span class="text-gray-800">{{ $sekolah->NAMA_SEKOLAH }}</span>
    </div>

    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-1">{{ $sekolah->NAMA_SEKOLAH }}</h1>
            <p class="text-gray-500 text-sm">NPSN: {{ $sekolah->NPSN }} · {{ $sekolah->KAB_KOTA }} · {{ $sekolah->STATUS }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" onclick="exportExcel()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800 transition">
                Export Excel
            </button>
            <button type="button" onclick="exportPdf()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition">
                Export PDF
            </button>
            <a href="{{ route('super-admin.dashboard') }}"
               class="inline-flex items-center px-4 py-2 rounded-md bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                Kembali
            </a>
        </div>
    </div>

    {{-- Filter rentang tahun lulus (ikon dipakai export juga) --}}
    <form method="GET" action="{{ route('super-admin.statistik.alumni', $sekolah->NPSN) }}"
          class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 mb-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="dari" class="block text-xs font-medium uppercase tracking-wide text-gray-500 mb-1">Dari tahun lulus</label>
            <select id="dari" name="dari" class="border border-gray-300 rounded-md px-3 py-2 text-sm bg-white">
                <option value="">Semua</option>
                @foreach ($semuaTahun as $th)
                    <option value="{{ $th }}" @selected($dari === $th)>{{ $th }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="sampai" class="block text-xs font-medium uppercase tracking-wide text-gray-500 mb-1">Sampai tahun lulus</label>
            <select id="sampai" name="sampai" class="border border-gray-300 rounded-md px-3 py-2 text-sm bg-white">
                <option value="">Semua</option>
                @foreach ($semuaTahun as $th)
                    <option value="{{ $th }}" @selected($sampai === $th)>{{ $th }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition">Terapkan</button>
        @if ($dari !== '' || $sampai !== '')
            <a href="{{ route('super-admin.statistik.alumni', $sekolah->NPSN) }}" class="px-4 py-2 rounded-md bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">Reset</a>
            <span class="text-xs text-gray-500 ml-auto">Filter aktif: {{ $dari !== '' ? $dari : ($semuaTahun->first() ?? '-') }} s.d. {{ $sampai !== '' ? $sampai : ($semuaTahun->last() ?? '-') }}</span>
        @endif
    </form>

    {{-- Kartu ringkasan --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        @foreach ($kartu as $k)
            <div class="relative overflow-hidden rounded-2xl p-4 text-white shadow-lg" style="background:{{ $k['bg'] }}">
                <span class="absolute -right-8 -bottom-8 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></span>
                <p class="text-[10.5px] font-bold uppercase tracking-[0.08em] text-white/90 relative leading-tight">{{ $k['label'] }}</p>
                @if ($k['persen'] !== null)
                    <p class="mt-2 text-[30px] font-extrabold leading-none tabular-nums relative">{{ $k['persen'] }}%</p>
                    <p class="mt-2 text-xs font-medium text-white/90 relative">{{ $angka($k['nilai']) }} alumni</p>
                @else
                    <p class="mt-2 text-[30px] font-extrabold leading-none tabular-nums relative">{{ $angka($k['nilai']) }}</p>
                    <p class="mt-2 text-xs font-medium text-white/90 relative">responden tracer study</p>
                @endif
            </div>
        @endforeach
    </div>

    @if ($stats['total'] === 0)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 text-center">
            <p class="text-gray-500">Belum ada data alumni untuk sekolah ini.</p>
        </div>
    @else
        {{-- Chart keseluruhan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h2 class="text-base font-semibold text-gray-800 mb-1">Distribusi status alumni</h2>
                <p class="text-xs text-gray-500 mb-4">Seluruh tahun lulus digabung. Alumni berstatus gabungan (mis. kuliah sambil bekerja) dihitung di tiap kategori yang dijalaninya.</p>
                <div class="relative h-72">
                    <canvas id="chartDistribusi"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h2 class="text-base font-semibold text-gray-800 mb-1">Jumlah alumni per tahun lulus</h2>
                <p class="text-xs text-gray-500 mb-4">Total responden tracer study tiap angkatan.</p>
                <div class="relative h-72">
                    <canvas id="chartTren"></canvas>
                </div>
            </div>
        </div>

        {{-- Chart per tahun (stacked) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 mb-6">
            <h2 class="text-base font-semibold text-gray-800 mb-1">Komposisi status per tahun lulus</h2>
            <p class="text-xs text-gray-500 mb-4">Jumlah alumni per kategori (bukan persen). Satu alumni bisa tercatat di lebih dari satu kategori.</p>
            <div class="relative h-80">
                <canvas id="chartPerTahun"></canvas>
            </div>
        </div>

        {{-- Tabel per tahun --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-800">Rekap per tahun lulus</h2>
                <p class="text-xs text-gray-500">Angka diambil dari responden tracer study sekolah ini.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-3 text-left">Tahun</th>
                            <th class="px-4 py-3 text-right">Responden</th>
                            <th class="px-4 py-3 text-right">Bekerja</th>
                            <th class="px-4 py-3 text-right">Melanjutkan</th>
                            <th class="px-4 py-3 text-right">Wirausaha</th>
                            <th class="px-4 py-3 text-right">Menganggur</th>
                            <th class="px-4 py-3 text-right">% Bekerja</th>
                            <th class="px-4 py-3 text-right">% Melanjutkan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($tahunList as $tahun)
                            @php $ts = $statsPerTahun[$tahun]; @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2.5 font-medium tabular-nums">{{ $tahun }}</td>
                                <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($ts['total']) }}</td>
                                <td class="px-4 py-2.5 text-right tabular-nums text-blue-700">{{ $angka($ts['bekerja']) }}</td>
                                <td class="px-4 py-2.5 text-right tabular-nums text-amber-700">{{ $angka($ts['kuliah']) }}</td>
                                <td class="px-4 py-2.5 text-right tabular-nums text-emerald-700">{{ $angka($ts['wirausaha']) }}</td>
                                <td class="px-4 py-2.5 text-right tabular-nums text-gray-600">{{ $angka($ts['pengangguran']) }}</td>
                                <td class="px-4 py-2.5 text-right tabular-nums">{{ $ts['persen_bekerja'] }}%</td>
                                <td class="px-4 py-2.5 text-right tabular-nums">{{ $ts['persen_kuliah'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td class="px-4 py-3">Total</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $angka($stats['total']) }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $angka($stats['bekerja']) }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $angka($stats['kuliah']) }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $angka($stats['wirausaha']) }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $angka($stats['pengangguran']) }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $stats['persen_bekerja'] }}%</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $stats['persen_kuliah'] }}%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>
<script>
const SEKOLAH = @json($sekolahJson);
const STATS = @json($stats);
const DATA_TAHUN = @json($chartTahun);
const DETAIL = @json($detail);
const RENTANG = @json(($dari !== '' || $sampai !== '') ? (($dari !== '' ? $dari : ($semuaTahun->first() ?? '')) . '-' . ($sampai !== '' ? $sampai : ($semuaTahun->last() ?? ''))) : 'semua-tahun');

const fmt = (n) => Number(n || 0).toLocaleString('id-ID');
const WARNA = { bekerja: '#3B82F6', kuliah: '#F59E0B', wirausaha: '#10B981', pengangguran: '#9CA3AF' };

@if ($stats['total'] > 0)
// 1. Doughnut distribusi
new Chart(document.getElementById('chartDistribusi'), {
    type: 'doughnut',
    data: {
        labels: ['Bekerja', 'Melanjutkan Studi', 'Wirausaha', 'Pengangguran'],
        datasets: [{
            data: [STATS.bekerja, STATS.kuliah, STATS.wirausaha, STATS.pengangguran],
            backgroundColor: [WARNA.bekerja, WARNA.kuliah, WARNA.wirausaha, WARNA.pengangguran],
            borderWidth: 2, borderColor: '#fff',
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '55%',
        plugins: {
            legend: { position: 'bottom', labels: { padding: 14, usePointStyle: true } },
            tooltip: { callbacks: { label: (ctx) => {
                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                return ctx.label + ': ' + fmt(ctx.raw) + ' (' + (total ? (ctx.raw / total * 100).toFixed(1) : 0) + '%)';
            } } }
        }
    }
});

// 2. Bar total per tahun
new Chart(document.getElementById('chartTren'), {
    type: 'bar',
    data: {
        labels: DATA_TAHUN.map(d => d.tahun),
        datasets: [{ label: 'Responden', data: DATA_TAHUN.map(d => d.total), backgroundColor: '#6366F1', borderRadius: 6, maxBarThickness: 46 }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});

// 3. Stacked bar per tahun
new Chart(document.getElementById('chartPerTahun'), {
    type: 'bar',
    data: {
        labels: DATA_TAHUN.map(d => d.tahun),
        datasets: [
            { label: 'Bekerja', data: DATA_TAHUN.map(d => d.bekerja), backgroundColor: WARNA.bekerja },
            { label: 'Melanjutkan', data: DATA_TAHUN.map(d => d.kuliah), backgroundColor: WARNA.kuliah },
            { label: 'Wirausaha', data: DATA_TAHUN.map(d => d.wirausaha), backgroundColor: WARNA.wirausaha },
            { label: 'Pengangguran', data: DATA_TAHUN.map(d => d.pengangguran), backgroundColor: WARNA.pengangguran },
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
        scales: { x: { stacked: false }, y: { stacked: false, beginAtZero: true, ticks: { precision: 0 } } }
    }
});
@endif

function barisRekapTahun() {
    const rows = DATA_TAHUN.map(d => [
        d.tahun, d.total, d.bekerja, d.kuliah, d.wirausaha, d.pengangguran,
        d.persen_bekerja + '%', d.persen_kuliah + '%', d.persen_wirausaha + '%', d.persen_pengangguran + '%'
    ]);
    rows.push([
        'Total', STATS.total, STATS.bekerja, STATS.kuliah, STATS.wirausaha, STATS.pengangguran,
        STATS.persen_bekerja + '%', STATS.persen_kuliah + '%', STATS.persen_wirausaha + '%', STATS.persen_pengangguran + '%'
    ]);
    return rows;
}
const HEADER_TAHUN = ['Tahun', 'Responden', 'Bekerja', 'Melanjutkan', 'Wirausaha', 'Menganggur', '% Bekerja', '% Melanjutkan', '% Wirausaha', '% Menganggur'];

function exportExcel() {
    const aoa = [
        ['STATISTIK ALUMNI (TRACER STUDY)'],
        ['Sekolah', SEKOLAH.nama],
        ['NPSN', SEKOLAH.npsn],
        ['Kab/Kota', SEKOLAH.kota],
        ['Status', SEKOLAH.status],
        ['Rentang tahun lulus', RENTANG],
        [],
        ['RINGKASAN'],
        ['Kategori', 'Jumlah', 'Persen'],
        ['Total Responden', STATS.total, '100%'],
        ['Bekerja', STATS.bekerja, STATS.persen_bekerja + '%'],
        ['Melanjutkan Studi', STATS.kuliah, STATS.persen_kuliah + '%'],
        ['Wirausaha', STATS.wirausaha, STATS.persen_wirausaha + '%'],
        ['Pengangguran', STATS.pengangguran, STATS.persen_pengangguran + '%'],
        [],
        ['REKAP PER TAHUN LULUS'],
        HEADER_TAHUN,
        ...barisRekapTahun(),
    ];
    const ws = XLSX.utils.aoa_to_sheet(aoa);
    ws['!cols'] = [{ wch: 22 }, { wch: 14 }, { wch: 12 }, { wch: 12 }, { wch: 12 }, { wch: 12 }, { wch: 11 }, { wch: 13 }, { wch: 12 }, { wch: 12 }];
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Statistik Alumni');

    // Sheet 2: daftar responden pada rentang tahun yang dipilih
    const aoaDetail = [['No', 'Nama alumni', 'Tahun lulus', 'Status', 'Perusahaan / PT', 'Posisi / Jurusan']];
    DETAIL.forEach((r, i) => aoaDetail.push([i + 1, ...r]));
    const ws2 = XLSX.utils.aoa_to_sheet(aoaDetail);
    ws2['!cols'] = [{ wch: 6 }, { wch: 32 }, { wch: 12 }, { wch: 30 }, { wch: 32 }, { wch: 26 }];
    XLSX.utils.book_append_sheet(wb, ws2, 'Responden');

    XLSX.writeFile(wb, 'statistik-alumni-' + SEKOLAH.npsn + '-' + RENTANG + '.xlsx');
}

function exportPdf() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });
    const lebar = doc.internal.pageSize.getWidth();

    doc.setFontSize(14);
    doc.setFont(undefined, 'bold');
    doc.text('Statistik Alumni (Tracer Study)', 40, 40);
    doc.setFontSize(10);
    doc.setFont(undefined, 'normal');
    doc.text(SEKOLAH.nama + '  |  NPSN ' + SEKOLAH.npsn + '  |  ' + SEKOLAH.kota + '  |  ' + SEKOLAH.status + '  |  Tahun lulus: ' + RENTANG, 40, 56);

    doc.autoTable({
        startY: 72,
        head: [['Ringkasan', 'Jumlah', 'Persen']],
        body: [
            ['Total Responden', fmt(STATS.total), '100%'],
            ['Bekerja', fmt(STATS.bekerja), STATS.persen_bekerja + '%'],
            ['Melanjutkan Studi', fmt(STATS.kuliah), STATS.persen_kuliah + '%'],
            ['Wirausaha', fmt(STATS.wirausaha), STATS.persen_wirausaha + '%'],
            ['Pengangguran', fmt(STATS.pengangguran), STATS.persen_pengangguran + '%'],
        ],
        styles: { fontSize: 9, cellPadding: 5 },
        headStyles: { fillColor: [59, 130, 246] },
        margin: { left: 40, right: 40 },
        tableWidth: lebar - 80,
    });

    doc.autoTable({
        startY: doc.lastAutoTable.finalY + 16,
        head: [HEADER_TAHUN],
        body: barisRekapTahun().map(r => r.map((c, i) => (i === 0 ? String(c) : (typeof c === 'number' ? fmt(c) : String(c))))),
        styles: { fontSize: 8, cellPadding: 4 },
        headStyles: { fillColor: [99, 102, 241] },
        footStyles: { fillColor: [243, 244, 246], textColor: [17, 24, 39], fontStyle: 'bold' },
        margin: { left: 40, right: 40 },
    });

    doc.save('statistik-alumni-' + SEKOLAH.npsn + '-' + RENTANG + '.pdf');
}
</script>
@endpush
