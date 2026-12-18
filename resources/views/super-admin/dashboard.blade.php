@extends('super-admin.layouts.dashboard')

@section('title', 'Dashboard Super Admin')

@section('content')
@php
    $pct = fn ($n, $total) => $total > 0 ? round($n / $total * 100, 1) : 0;
    $angka = fn ($v) => number_format((int) $v, 0, ',', '.');
    $kartu = [
        ['key' => 'sekolah', 'label' => 'Sekolah', 'nilai' => $ringkasan['sekolah'], 'sub' => 'terdaftar'],
        ['key' => 'siswa', 'label' => 'Siswa Aktif', 'nilai' => $ringkasan['siswa'], 'sub' => 'peserta didik'],
        ['key' => 'pkl', 'label' => 'Peserta PKL', 'nilai' => $ringkasan['pkl'], 'sub' => 'praktek industri'],
        ['key' => 'ptk', 'label' => 'PTK', 'nilai' => $ringkasan['ptk'], 'sub' => 'pendidik & tenaga kependidikan'],
        ['key' => 'industri', 'label' => 'Industri Mitra', 'nilai' => $ringkasan['industri'], 'sub' => 'relasi DUDI'],
        ['key' => 'mou', 'label' => 'MoU Kerjasama', 'nilai' => $ringkasan['mou'], 'sub' => 'dokumen kerjasama'],
        ['key' => 'alumni', 'label' => 'Responden Alumni', 'nilai' => $ringkasan['alumni'], 'sub' => 'tracer study'],
        ['key' => 'prestasi', 'label' => 'Prestasi Siswa', 'nilai' => $ringkasan['prestasi'] ?? 0, 'sub' => 'dari akun sekolah'],
        ['key' => 'tracer', 'label' => 'Pengisian Tracer', 'nilai' => ($ringkasan['lulusan'] > 0 ? number_format(min(100, round($ringkasan['alumni'] / $ringkasan['lulusan'] * 100, 1)), 1, ',', '.') : '0') . '%', 'sub' => 'dari ' . number_format((int) $ringkasan['lulusan'], 0, ',', '.') . ' lulusan'],
    ];
    $statusLabel = [
        'bekerja' => 'Bekerja',
        'kuliah' => 'Melanjutkan studi',
        'wirausaha' => 'Wirausaha',
        'pengangguran' => 'Pengangguran',
        'lain' => 'Lainnya',
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-blue-600 mb-1">Ringkasan Eksekutif</p>
            <h1 class="text-[26px] font-extrabold tracking-tight text-slate-900">Dashboard Super Admin</h1>
            <p class="text-sm text-slate-500 mt-0.5">Statistik, analitik, dan laporan agregat seluruh sekolah Kalimantan Timur.</p>
        </div>
        <span class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Data live dari akun sekolah
        </span>
    </div>

    <div class="dash-with-filter">
    <div class="dash-main">
    {{-- Filter Kota --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 mb-4">
        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400 mb-2">Filter kab/kota</p>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('super-admin.dashboard', array_filter(['tahun_ajaran' => $taFilter])) }}"
               class="px-3.5 py-1.5 rounded-full text-[13px] font-semibold transition {{ !$kotaFilter ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua
            </a>
            @foreach ($daftarKota as $kota)
                <a href="{{ route('super-admin.dashboard', array_filter(['kota' => $kota, 'tahun_ajaran' => $taFilter])) }}"
                   class="px-3.5 py-1.5 rounded-full text-[13px] font-semibold transition {{ $kotaFilter === $kota ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $kota }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Rentang tahun lulus (untuk alumni, tracer, tren) + Export Excel --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 flex flex-wrap items-end gap-3">
        <form method="GET" action="{{ route('super-admin.dashboard') }}" class="flex flex-wrap items-end gap-3">
            @if ($kotaFilter)
                <input type="hidden" name="kota" value="{{ $kotaFilter }}">
            @endif
            @if ($taFilter)
                <input type="hidden" name="tahun_ajaran" value="{{ $taFilter }}">
            @endif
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
            @if ($adaRentang)
                <a href="{{ route('super-admin.dashboard', array_filter(['kota' => $kotaFilter, 'tahun_ajaran' => $taFilter])) }}"
                   class="px-4 py-2 rounded-md bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">Reset</a>
                <span class="text-xs text-gray-500">Tahun lulus {{ $dari !== '' ? $dari : $semuaTahun->first() }} s.d. {{ $sampai !== '' ? $sampai : $semuaTahun->last() }} — hanya memengaruhi kolom Alumni, Lulusan, Isi tracer, status alumni & tren.</span>
            @endif
        </form>
        <button type="button" onclick="exportDashboardExcel()"
                class="ml-auto px-4 py-2 rounded-md bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800 transition">
            Export Excel
        </button>
    </div>

    {{-- Kartu statistik: berwarna penuh, 4 aksen berulang (biru, emerald, oranye, ungu) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $kpiGrad = [
                'linear-gradient(135deg,#2563eb,#1e40af)',
                'linear-gradient(135deg,#047857,#065f46)',
                'linear-gradient(135deg,#ea580c,#c2410c)',
                'linear-gradient(135deg,#7c3aed,#5b21b6)',
            ];
        @endphp
        @foreach ($kartu as $i => $k)
            <a href="{{ route('super-admin.widget.index', $k['key']) }}"
               class="group relative overflow-hidden rounded-2xl p-4 text-white shadow-lg transition hover:-translate-y-0.5 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-blue-300/50"
               style="background:{{ $kpiGrad[$i % 4] }}"
               title="Klik untuk lihat rincian per kab/kota">
                <span class="absolute -right-8 -bottom-8 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></span>
                <div class="flex items-start justify-between gap-2 relative">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.08em] text-white/90 leading-tight">{{ $k['label'] }}</p>
                    <span class="w-8 h-8 rounded-full bg-white/20 grid place-items-center text-xs font-extrabold">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <p class="mt-2 text-[30px] font-extrabold leading-none tabular-nums relative" data-kpi="{{ $k['key'] }}">{{ is_numeric($k['nilai']) ? $angka($k['nilai']) : $k['nilai'] }}</p>
                <p class="mt-2 text-xs font-semibold text-white/95 relative flex items-center justify-between gap-2">
                    <span data-kpi-sub="{{ $k['key'] }}">{{ $k['sub'] }}</span>
                    <span class="text-white/80 group-hover:text-white group-hover:translate-x-0.5 transition">Lihat detail →</span>
                </p>
            </a>
        @endforeach
    </div>

    {{-- Analitik (Chart.js) --}}
    <p class="text-xs text-slate-500" id="chartAppliedInfo" style="margin-top:2px">
        Chart menampilkan: semua kab/kota · semua tahun lulus · semua tahun ajaran.
    </p>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Sebaran sekolah per kab/kota</h2>
                    <p class="text-xs text-gray-500">Jumlah sekolah terdaftar di tiap wilayah.</p>
                </div>
                <span class="text-xs font-semibold text-slate-500 tabular-nums">{{ $angka($ringkasan['sekolah']) }} sekolah</span>
            </div>
            <div class="relative h-72"><canvas id="chartSebaran"></canvas></div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Status alumni (agregat)</h2>
                    <p class="text-xs text-gray-500">Dari {{ $angka($ringkasan['alumni']) }} responden tracer study.</p>
                </div>
            </div>
            <div class="relative h-72"><canvas id="chartStatus"></canvas></div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Responden per tahun lulus</h2>
                    <p class="text-xs text-gray-500">Urut dari tahun terlama.</p>
                </div>
            </div>
            <div class="relative h-72"><canvas id="chartTren"></canvas></div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Sekolah dengan siswa aktif terbanyak</h2>
                    <p class="text-xs text-gray-500">Diambil dari data peserta didik aktif; sekolah tanpa data tidak ditampilkan.</p>
                </div>
            </div>
            <div class="relative h-72"><canvas id="chartTop"></canvas></div>
        </div>
    </div>

    @php
        $chartKota = $sebaranKota->map(fn ($v, $k) => ['nama' => ($k ?: 'Tidak diketahui'), 'n' => (int) $v])->values();
        $chartStatus = collect($statusLabel)->map(fn ($label, $key) => ['nama' => $label, 'n' => (int) ($statusAlumni[$key] ?? 0)])->values();
        $chartTren = collect($trenTahun)->map(fn ($v, $k) => ['nama' => (string) $k, 'n' => (int) $v])->values();
        $chartTop = $topSekolah->map(fn ($s) => ['nama' => $s['nama'], 'n' => (int) $s['siswa'], 'npsn' => $s['npsn']])->values();
    @endphp

    {{-- Rekap prestasi siswa (dari akun sekolah) --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-800">Rekap prestasi siswa per kab/kota</h2>
            <p class="text-xs text-gray-500">Data ditarik dari input akun sekolah. Total {{ $angka($ringkasan['prestasi'] ?? 0) }} prestasi.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3 text-left">Kab/kota</th>
                        <th class="px-4 py-3 text-right">Negeri</th>
                        <th class="px-4 py-3 text-right">Swasta</th>
                        <th class="px-4 py-3 text-right">Akademik</th>
                        <th class="px-4 py-3 text-right">Non-akademik</th>
                        <th class="px-4 py-3 text-left">Tingkat lomba</th>
                        <th class="px-4 py-3 text-left">Juara</th>
                        <th class="px-4 py-3 text-left">Jenis prestasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($prestasiPerKota as $kota => $r)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2.5 font-medium text-gray-800">{{ $kota ?: 'Tidak diketahui' }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($r['negeri']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($r['swasta']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($r['akademik']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($r['nonakademik']) }}</td>
                            <td class="px-4 py-2.5 text-gray-600">
                                @forelse ($r['tingkat'] as $nama => $n)
                                    <span class="inline-block mr-2 whitespace-nowrap">{{ $nama }} <span class="tabular-nums text-gray-400">{{ $n }}</span></span>
                                @empty — @endforelse
                            </td>
                            <td class="px-4 py-2.5 text-gray-600">
                                @forelse ($r['juara'] as $nama => $n)
                                    <span class="inline-block mr-2 whitespace-nowrap">{{ $nama }} <span class="tabular-nums text-gray-400">{{ $n }}</span></span>
                                @empty — @endforelse
                            </td>
                            <td class="px-4 py-2.5 text-gray-600">
                                @forelse ($r['jenis'] as $nama => $n)
                                    <span class="inline-block mr-2 whitespace-nowrap">{{ $nama }} <span class="tabular-nums text-gray-400">{{ $n }}</span></span>
                                @empty — @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada prestasi siswa yang diinput akun sekolah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Laporan kelengkapan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
        <h2 class="text-base font-semibold text-gray-800">Kelengkapan data sekolah</h2>
        <p class="text-xs text-gray-500 mb-4">Jumlah sekolah yang belum memiliki data pada tiap kategori.</p>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            @foreach (['tanpa_siswa' => 'Belum ada siswa', 'tanpa_pkl' => 'Belum ada PKL', 'tanpa_mou' => 'Belum ada MoU', 'tanpa_alumni' => 'Belum ada alumni'] as $key => $label)
                <div class="rounded-lg border border-gray-200 p-3">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-xl font-bold text-gray-800 tabular-nums">{{ $angka($belumLengkap[$key]) }}</p>
                    <p class="text-xs text-gray-400">dari {{ $angka($ringkasan['sekolah']) }} sekolah</p>
                </div>
            @endforeach
            <a href="{{ route('super-admin.widget.index', 'tracer') }}" class="rounded-lg border border-orange-200 bg-orange-50 p-3 hover:border-orange-400 transition">
                <p class="text-xs text-orange-700 font-semibold">Tracer belum lengkap</p>
                <p class="text-xl font-bold text-orange-700 tabular-nums">{{ $angka($belumLengkap['tracer']) }}</p>
                <p class="text-xs text-orange-600/80">{{ number_format($belumLengkap['persen_tracer'], 1, ',', '.') }}% · dari {{ $angka($ringkasan['sekolah']) }} sekolah →</p>
            </a>
        </div>
    </div>

    {{-- Laporan tabel --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-800">
                Laporan ringkas per sekolah {{ $kotaFilter ? '– '.$kotaFilter : '' }}
            </h2>
            <p class="text-xs text-gray-500">{{ $laporan->count() }} sekolah · klik nama untuk statistik alumni.</p>
        </div>
        <div class="overflow-x-auto">
            <table id="laporanSekolah" class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3 text-left">Sekolah</th>
                        <th class="px-4 py-3 text-left">Kab/Kota</th>
                        <th class="px-4 py-3 text-right">Siswa</th>
                        <th class="px-4 py-3 text-right">PKL</th>
                        <th class="px-4 py-3 text-right">PTK</th>
                        <th class="px-4 py-3 text-right">Industri</th>
                        <th class="px-4 py-3 text-right">MoU</th>
                        <th class="px-4 py-3 text-right">Alumni</th>
                        <th class="px-4 py-3 text-right">Lulusan</th>
                        <th class="px-4 py-3 text-right">Isi tracer</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($laporan->sortByDesc('siswa') as $s)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2.5">
                                <a href="{{ route('super-admin.statistik.alumni', $s['npsn']) }}" class="font-medium text-gray-800 hover:text-blue-600">{{ $s['nama'] }}</a>
                                <div class="text-xs text-gray-400 tabular-nums">{{ $s['npsn'] }}</div>
                            </td>
                            <td class="px-4 py-2.5 text-gray-600">{{ $s['kota'] }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($s['siswa']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($s['pkl']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($s['ptk']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($s['industri']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($s['mou']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($s['alumni']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $angka($s['lulusan']) }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums">{{ $s['tracer'] }}%</td>
                            <td class="px-4 py-2.5 text-right">
                                <a href="{{ route('super-admin.statistik.alumni', $s['npsn']) }}" class="text-blue-600 hover:underline">Statistik</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="px-4 py-6 text-center text-gray-500">Tidak ada sekolah ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div>{{-- /dash-main --}}

    {{-- Panel filter kanan: semua widget & chart bereaksi via fetch JSON --}}
    <aside class="dash-filter" aria-label="Filter dashboard">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400 mb-3">Filter data</h2>
            <div class="space-y-3">
                <div>
                    <label for="saTahunAjaran" class="block text-xs font-semibold text-slate-600 mb-1">Tahun ajaran (siswa, PKL, PTK, MoU, rombel, industri, prestasi)</label>
                    <select id="saTahunAjaran" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white">
                        <option value="">Semua tahun ajaran</option>
                        @foreach ($daftarTahunAjaran as $ta)
                            <option value="{{ $ta }}" @selected($taFilter === $ta)>{{ $ta }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="saDari" class="block text-xs font-semibold text-slate-600 mb-1">Dari tahun lulus (alumni)</label>
                    <select id="saDari" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white">
                        <option value="">Semua</option>
                        @foreach ($semuaTahun as $th)
                            <option value="{{ $th }}" @selected($dari === $th)>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="saSampai" class="block text-xs font-semibold text-slate-600 mb-1">Sampai tahun lulus</label>
                    <select id="saSampai" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white">
                        <option value="">Semua</option>
                        @foreach ($semuaTahun as $th)
                            <option value="{{ $th }}" @selected($sampai === $th)>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kab/kota</label>
                    <select id="saKota" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white">
                        <option value="">Semua kab/kota</option>
                        @foreach ($daftarKota as $kota)
                            <option value="{{ $kota }}" @selected($kotaFilter === $kota)>{{ $kota }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" id="saTerapkan" class="w-full px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">Terapkan filter</button>
                <button type="button" id="saReset" class="w-full px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200 transition">Reset</button>
                <p class="text-[11px] text-slate-400" id="saFilterState">Widget &amp; chart bereaksi tanpa reload halaman.</p>
            </div>
        </div>
    </aside>
    </div>{{-- /dash-with-filter --}}
</div>



@endsection

@push('scripts')
<script src="/js/chart.umd.min.js"></script>
<script src="/js/xlsx.full.min.js"></script>
<script>
const KOTA = @json($kotaFilter ?: 'semua-kota');
const RENTANG = @json(($dari !== '' || $sampai !== '') ? (($dari !== '' ? $dari : ($semuaTahun->first() ?? '')) . '-' . ($sampai !== '' ? $sampai : ($semuaTahun->last() ?? ''))) : 'semua-tahun');
const RINGKASAN = @json($ringkasan);
const LAPORAN = @json($laporan->sortByDesc('siswa')->values());
const SEBARAN = @json($sebaranKota);
const STATUS = @json($statusAlumni);
const TREN = @json($trenTahun);
const PRESTASI = @json($prestasiPerKota);

const KOTA_DATA = @json($chartKota);
const STATUS_DATA = @json($chartStatus);
const TREN_DATA = @json($chartTren);
const TOP_DATA = @json($chartTop);

Chart.defaults.font.family = "ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif";
Chart.defaults.font.size = 11;
Chart.defaults.color = '#475569';

// Plugin: angka di ujung bar (horizontal) atau di atas bar (vertikal)
const valueLabelPlugin = {
    id: 'valueLabel',
    afterDatasetsDraw(chart) {
        const { ctx } = chart;
        const horizontal = chart.options.indexAxis === 'y';
        chart.data.datasets.forEach((ds, i) => {
            const meta = chart.getDatasetMeta(i);
            meta.data.forEach((el, j) => {
                const val = ds.data[j];
                if (val === undefined || val === null) return;
                ctx.save();
                ctx.fillStyle = '#374151';
                ctx.font = '600 11px ui-sans-serif, system-ui, sans-serif';
                if (horizontal) {
                    ctx.textAlign = 'left'; ctx.textBaseline = 'middle';
                    ctx.fillText(Number(val).toLocaleString('id-ID'), el.x + 6, el.y);
                } else {
                    ctx.textAlign = 'center'; ctx.textBaseline = 'bottom';
                    ctx.fillText(Number(val).toLocaleString('id-ID'), el.x, el.y - 4);
                }
                ctx.restore();
            });
        });
    }
};

const PALETTE = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#0ea5e9', '#14b8a6', '#f97316', '#6366f1', '#64748b'];

// Helper: buka URL drill-down saat elemen chart diklik
const bukaDetail = (url) => { if (url) window.location.href = url; };
const pointerOnHover = {
    onHover(event, elements) {
        event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
    }
};
const WIDGET_BASE = @json(url('/super-admin/widget'));

// 1. Sebaran sekolah per kab/kota — horizontal bar -> /super-admin/widget/sekolah?kota=...
if (document.getElementById('chartSebaran')) {
    window.chartSebaranSA = new Chart(document.getElementById('chartSebaran'), {
        type: 'bar',
        data: {
            labels: KOTA_DATA.map(d => d.nama),
            datasets: [{ data: KOTA_DATA.map(d => d.n), backgroundColor: '#3b82f6', hoverBackgroundColor: '#2563eb', borderRadius: 6, barThickness: 15 }]
        },
        plugins: [valueLabelPlugin],
        options: {
            layout: { padding: { right: 32 } },
            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            onHover: pointerOnHover.onHover,
            onClick(event, elements) {
                if (!elements.length) return;
                const d = KOTA_DATA[elements[0].index];
                if (d && d.nama && d.nama !== 'Tidak diketahui') {
                    bukaDetail(WIDGET_BASE + '/sekolah?kota=' + encodeURIComponent(d.nama));
                }
            },
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' ' + c.raw.toLocaleString('id-ID') + ' sekolah', footer: () => 'Klik untuk lihat sekolah di kota ini →' } } },
            scales: {
                x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } },
                y: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });
}

// 2. Status alumni — doughnut + total di tengah -> widget Responden Alumni
if (document.getElementById('chartStatus')) {
    const totalStatus = STATUS_DATA.reduce((a, b) => a + b.n, 0);
    const centerText = {
        id: 'centerText',
        afterDraw(chart) {
            const { ctx, chartArea } = chart;
            const cx = (chartArea.left + chartArea.right) / 2;
            const cy = (chartArea.top + chartArea.bottom) / 2;
            ctx.save();
            ctx.textAlign = 'center';
            ctx.fillStyle = '#111827';
            ctx.font = '700 22px ui-sans-serif, system-ui, sans-serif';
            ctx.fillText(totalStatus.toLocaleString('id-ID'), cx, cy - 2);
            ctx.fillStyle = '#6b7280';
            ctx.font = '500 11px ui-sans-serif, system-ui, sans-serif';
            ctx.fillText('responden', cx, cy + 14);
            ctx.restore();
        }
    };
    window.chartStatusSA = new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: STATUS_DATA.map(d => d.nama),
            datasets: [{
                data: STATUS_DATA.map(d => d.n),
                backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#6b7280', '#ef4444'],
                borderColor: '#fff', borderWidth: 3, hoverOffset: 6,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '58%',
            onHover: pointerOnHover.onHover,
            onClick(event, elements) {
                if (!elements.length) return;
                bukaDetail(WIDGET_BASE + '/alumni');
            },
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true, pointStyle: 'circle', boxWidth: 9, padding: 12, color: '#334155', font: { size: 11.5, weight: '600' },
                        generateLabels(chart) {
                            const d = chart.data;
                            return d.labels.map((label, i) => {
                                const val = d.datasets[0].data[i] || 0;
                                const p = totalStatus ? (val / totalStatus * 100).toFixed(1) : '0';
                                return {
                                    text: label + ' · ' + val.toLocaleString('id-ID') + ' (' + p + '%)',
                                    fillStyle: d.datasets[0].backgroundColor[i],
                                    strokeStyle: d.datasets[0].backgroundColor[i],
                                    pointStyle: 'circle', hidden: !chart.getDataVisibility(i), index: i,
                                };
                            });
                        }
                    }
                },
                tooltip: { callbacks: { label: (c) => ' ' + c.label + ': ' + c.raw.toLocaleString('id-ID') + ' (' + (totalStatus ? (c.raw / totalStatus * 100).toFixed(1) : 0) + '%)', footer: () => 'Klik untuk buka widget Responden Alumni →' } }
            }
        },
        plugins: [centerText]
    });
}

// 3. Responden per tahun lulus — bar vertikal -> widget alumni?tahun=...
if (document.getElementById('chartTren')) {
    window.chartTrenSA = new Chart(document.getElementById('chartTren'), {
        type: 'bar',
        data: {
            labels: TREN_DATA.map(d => d.nama),
            datasets: [{ data: TREN_DATA.map(d => d.n), backgroundColor: '#6366f1', hoverBackgroundColor: '#4f46e5', borderRadius: 8, maxBarThickness: 54 }]
        },
        plugins: [valueLabelPlugin],
        options: {
            layout: { padding: { top: 16 } },
            responsive: true, maintainAspectRatio: false,
            onHover: pointerOnHover.onHover,
            onClick(event, elements) {
                if (!elements.length) return;
                const d = TREN_DATA[elements[0].index];
                if (d && d.nama) bukaDetail(WIDGET_BASE + '/alumni?tahun=' + encodeURIComponent(d.nama));
            },
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (c) => ' ' + c.raw.toLocaleString('id-ID') + ' responden', footer: () => 'Klik untuk lihat responden angkatan ini →' } }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }
            }
        }
    });
}

// 4. Top 10 sekolah — horizontal bar -> detail siswa sekolah
if (document.getElementById('chartTop')) {
    const short = (s, n = 28) => s.length > n ? s.slice(0, n - 1) + '…' : s;
    window.chartTopSA = new Chart(document.getElementById('chartTop'), {
        type: 'bar',
        data: {
            labels: TOP_DATA.map(d => short(d.nama)),
            datasets: [{ data: TOP_DATA.map(d => d.n), backgroundColor: '#10b981', hoverBackgroundColor: '#059669', borderRadius: 6, barThickness: 15 }]
        },
        plugins: [valueLabelPlugin],
        options: {
            layout: { padding: { right: 24 } },
            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            onHover: pointerOnHover.onHover,
            onClick(event, elements) {
                if (!elements.length) return;
                const d = TOP_DATA[elements[0].index];
                if (d && d.npsn) bukaDetail(WIDGET_BASE + '/siswa/' + encodeURIComponent(d.npsn));
            },
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (c) => ' ' + c.raw.toLocaleString('id-ID') + ' siswa aktif', footer: () => 'Klik untuk lihat data siswa sekolah ini →' } }
            },
            scales: {
                x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } },
                y: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });
}

// ---- Panel filter kanan: muat JSON dan perbarui kartu, chart, tabel tanpa reload ----

let DATA_SEBARAN = KOTA_DATA, DATA_STATUS = STATUS_DATA, DATA_TREN = TREN_DATA, DATA_TOP = TOP_DATA;
const fSaTA = document.getElementById('saTahunAjaran');
const fSaDari = document.getElementById('saDari');
const fSaSampai = document.getElementById('saSampai');
const fSaKota = document.getElementById('saKota');
const btnTerapkan = document.getElementById('saTerapkan');
const btnResetSa = document.getElementById('saReset');
const stateSa = document.getElementById('saFilterState');

const shortName = (s, n = 28) => (s && s.length > n) ? s.slice(0, n - 1) + '…' : s;

function gambarUlangCharts() {
    if (window.chartSebaranSA) window.chartSebaranSA.destroy();
    if (window.chartStatusSA) window.chartStatusSA.destroy();
    if (window.chartTrenSA) window.chartTrenSA.destroy();
    if (window.chartTopSA) window.chartTopSA.destroy();

    if (document.getElementById('chartSebaran')) {
        window.chartSebaranSA = new Chart(document.getElementById('chartSebaran'), {
            type: 'bar',
            data: { labels: DATA_SEBARAN.map(d => d.nama), datasets: [{ data: DATA_SEBARAN.map(d => d.n), backgroundColor: '#3b82f6', hoverBackgroundColor: '#2563eb', borderRadius: 6, barThickness: 15 }] },
            plugins: [valueLabelPlugin],
            options: {
                layout: { padding: { right: 32 } }, indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                onHover: pointerOnHover.onHover,
                onClick(event, elements) {
                    if (!elements.length) return;
                    const d = DATA_SEBARAN[elements[0].index];
                    if (d && d.nama && d.nama !== 'Tidak diketahui') bukaDetail(WIDGET_BASE + '/sekolah?kota=' + encodeURIComponent(d.nama));
                },
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' ' + c.raw.toLocaleString('id-ID') + ' sekolah', footer: () => 'Klik untuk lihat sekolah di kota ini →' } } },
                scales: { x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }, y: { grid: { display: false }, ticks: { font: { size: 11 } } } }
            }
        });
    }

    if (document.getElementById('chartStatus')) {
        const totalStatus = DATA_STATUS.reduce((a, b) => a + b.n, 0);
        const center = {
            id: 'centerText',
            afterDraw(chart) {
                const { ctx, chartArea } = chart;
                const cx = (chartArea.left + chartArea.right) / 2;
                const cy = (chartArea.top + chartArea.bottom) / 2;
                ctx.save(); ctx.textAlign = 'center';
                ctx.fillStyle = '#111827'; ctx.font = '700 22px ui-sans-serif, system-ui, sans-serif';
                ctx.fillText(totalStatus.toLocaleString('id-ID'), cx, cy - 2);
                ctx.fillStyle = '#6b7280'; ctx.font = '500 11px ui-sans-serif, system-ui, sans-serif';
                ctx.fillText('responden', cx, cy + 14);
                ctx.restore();
            }
        };
        window.chartStatusSA = new Chart(document.getElementById('chartStatus'), {
            type: 'doughnut',
            data: { labels: DATA_STATUS.map(d => d.nama), datasets: [{ data: DATA_STATUS.map(d => d.n), backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#6b7280', '#ef4444'], borderColor: '#fff', borderWidth: 3, hoverOffset: 6 }] },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '58%',
                onHover: pointerOnHover.onHover,
                onClick(event, elements) { if (elements.length) bukaDetail(WIDGET_BASE + '/alumni'); },
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true, pointStyle: 'circle', boxWidth: 9, padding: 12, color: '#334155', font: { size: 11.5, weight: '600' },
                            generateLabels(chart) {
                                const d = chart.data;
                                return d.labels.map((label, i) => {
                                    const val = d.datasets[0].data[i] || 0;
                                    const p = totalStatus ? (val / totalStatus * 100).toFixed(1) : '0';
                                    return { text: label + ' · ' + val.toLocaleString('id-ID') + ' (' + p + '%)', fillStyle: d.datasets[0].backgroundColor[i], strokeStyle: d.datasets[0].backgroundColor[i], pointStyle: 'circle', hidden: !chart.getDataVisibility(i), index: i };
                                });
                            }
                        }
                    },
                    tooltip: { callbacks: { label: (c) => ' ' + c.label + ': ' + c.raw.toLocaleString('id-ID') + ' (' + (totalStatus ? (c.raw / totalStatus * 100).toFixed(1) : 0) + '%)', footer: () => 'Klik untuk buka widget Responden Alumni →' } }
                }
            },
            plugins: [center]
        });
    }

    if (document.getElementById('chartTren')) {
        window.chartTrenSA = new Chart(document.getElementById('chartTren'), {
            type: 'bar',
            data: { labels: DATA_TREN.map(d => d.nama), datasets: [{ data: DATA_TREN.map(d => d.n), backgroundColor: '#6366f1', hoverBackgroundColor: '#4f46e5', borderRadius: 8, maxBarThickness: 54 }] },
            plugins: [valueLabelPlugin],
            options: {
                layout: { padding: { top: 16 } }, responsive: true, maintainAspectRatio: false,
                onHover: pointerOnHover.onHover,
                onClick(event, elements) {
                    if (!elements.length) return;
                    const d = DATA_TREN[elements[0].index];
                    if (d && d.nama) bukaDetail(WIDGET_BASE + '/alumni?tahun=' + encodeURIComponent(d.nama));
                },
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' ' + c.raw.toLocaleString('id-ID') + ' responden', footer: () => 'Klik untuk lihat responden angkatan ini →' } } },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } } }
            }
        });
    }

    if (document.getElementById('chartTop')) {
        window.chartTopSA = new Chart(document.getElementById('chartTop'), {
            type: 'bar',
            data: { labels: DATA_TOP.map(d => shortName(d.nama)), datasets: [{ data: DATA_TOP.map(d => d.n), backgroundColor: '#10b981', hoverBackgroundColor: '#059669', borderRadius: 6, barThickness: 15 }] },
            plugins: [valueLabelPlugin],
            options: {
                layout: { padding: { right: 24 } }, indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                onHover: pointerOnHover.onHover,
                onClick(event, elements) {
                    if (!elements.length) return;
                    const d = DATA_TOP[elements[0].index];
                    if (d && d.npsn) bukaDetail(WIDGET_BASE + '/siswa/' + encodeURIComponent(d.npsn));
                },
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' ' + c.raw.toLocaleString('id-ID') + ' siswa aktif', footer: () => 'Klik untuk lihat data siswa sekolah ini →' } } },
                scales: { x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } }, y: { grid: { display: false }, ticks: { font: { size: 11 } } } }
            }
        });
    }
}

async function muatSA() {
    const params = new URLSearchParams();
    params.set('format', 'json');
    if (fSaKota && fSaKota.value) params.set('kota', fSaKota.value);
    if (fSaTA && fSaTA.value) params.set('tahun_ajaran', fSaTA.value);
    if (fSaDari && fSaDari.value) params.set('dari', fSaDari.value);
    if (fSaSampai && fSaSampai.value) params.set('sampai', fSaSampai.value);
    try {
        const res = await fetch('{{ route('super-admin.dashboard') }}?' + params.toString(), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
        if (!res.ok) return;
        const d = await res.json();

        (d.kartu || []).forEach(k => {
            document.querySelectorAll('[data-kpi="' + k.key + '"]').forEach(el => {
                el.textContent = (typeof k.nilai === 'string' && k.nilai.includes('%')) ? k.nilai : Number(k.nilai).toLocaleString('id-ID');
            });
            document.querySelectorAll('[data-kpi-sub="' + k.key + '"]').forEach(el => { el.textContent = k.sub || ''; });
        });

        DATA_SEBARAN = d.chartKota || [];
        DATA_STATUS = d.chartStatus || [];
        DATA_TREN = d.chartTren || [];
        DATA_TOP = d.chartTop || [];
        gambarUlangCharts();

        // Perbarui tabel laporan ringkas
        const tbody = document.querySelector('#laporanSekolah tbody');
        if (tbody && Array.isArray(d.laporan)) {
            const fmtN = (n) => Number(n || 0).toLocaleString('id-ID');
            tbody.innerHTML = d.laporan.map((s, i) => '<tr class="hover:bg-gray-50"><td class="px-4 py-2.5"><a href="/super-admin/statistik/alumni/' + s.npsn + '" class="font-medium text-gray-800 hover:text-blue-600">' + (s.nama || '') + '</a><div class="text-xs text-gray-400 tabular-nums">' + s.npsn + '</div></td>'
                + '<td class="px-4 py-2.5 text-gray-600">' + (s.kota || '-') + '</td>'
                + '<td class="px-4 py-2.5 text-right tabular-nums">' + fmtN(s.siswa) + '</td>'
                + '<td class="px-4 py-2.5 text-right tabular-nums">' + fmtN(s.pkl) + '</td>'
                + '<td class="px-4 py-2.5 text-right tabular-nums">' + fmtN(s.ptk) + '</td>'
                + '<td class="px-4 py-2.5 text-right tabular-nums">' + fmtN(s.industri) + '</td>'
                + '<td class="px-4 py-2.5 text-right tabular-nums">' + fmtN(s.mou) + '</td>'
                + '<td class="px-4 py-2.5 text-right tabular-nums">' + fmtN(s.alumni) + '</td>'
                + '<td class="px-4 py-2.5 text-right tabular-nums">' + fmtN(s.lulusan) + '</td>'
                + '<td class="px-4 py-2.5 text-right tabular-nums">' + s.tracer + '%</td>'
                + '<td class="px-4 py-2.5 text-right"><a href="/super-admin/statistik/alumni/' + s.npsn + '" class="text-blue-600 hover:underline">Statistik</a></td></tr>').join('');
        }

        if (stateSa) {
            const a = (fSaKota && fSaKota.value) ? fSaKota.value : 'semua kota';
            const b = (fSaTA && fSaTA.value) ? 'TA ' + fSaTA.value : 'semua TA';
            const c = (fSaDari && fSaDari.value) || (fSaSampai && fSaSampai.value) ? ('lulusan ' + (fSaDari.value || 'awal') + '–' + (fSaSampai.value || 'akhir')) : 'semua lulusan';
            stateSa.textContent = 'Aktif: ' + a + ' · ' + b + ' · ' + c + ' · data diperbarui.';
            const info = document.getElementById('chartAppliedInfo');
            if (info) info.textContent = 'Chart menampilkan: ' + a + ' · ' + c + ' · ' + b + ' (chart diperbarui).';
        }
    } catch (e) { /* biarkan data lama */ }
}
if (btnTerapkan) btnTerapkan.addEventListener('click', muatSA);
if (btnResetSa) btnResetSa.addEventListener('click', () => {
    if (fSaKota) fSaKota.value = '';
    if (fSaTA) fSaTA.value = '';
    if (fSaDari) fSaDari.value = '';
    if (fSaSampai) fSaSampai.value = '';
    muatSA();
});
[fSaKota, fSaTA, fSaDari, fSaSampai].forEach(el => { if (el) el.addEventListener('change', muatSA); });

function exportDashboardExcel() {
    const wb = XLSX.utils.book_new();

    // Sheet 1: laporan per sekolah
    const a1 = [
        ['LAPORAN RINGKAS PER SEKOLAH'],
        ['Filter kota', KOTA],
        ['Rentang tahun lulus', RENTANG],
        ['Dicetak', new Date().toLocaleString('id-ID')],
        [],
        ['No', 'Sekolah', 'NPSN', 'Kab/Kota', 'Status', 'Siswa', 'PKL', 'PTK', 'Industri', 'MoU', 'Alumni', 'Lulusan', 'Isi tracer %'],
    ];
    LAPORAN.forEach((s, i) => a1.push([
        i + 1, s.nama, s.npsn, s.kota || '-', s.status || '-',
        s.siswa, s.pkl, s.ptk, s.industri, s.mou, s.alumni, s.lulusan, s.tracer,
    ]));
    a1.push(['', 'TOTAL', '', '', '', RINGKASAN.siswa, RINGKASAN.pkl, RINGKASAN.ptk, RINGKASAN.industri, RINGKASAN.mou, RINGKASAN.alumni, RINGKASAN.lulusan, '']);
    const ws1 = XLSX.utils.aoa_to_sheet(a1);
    ws1['!cols'] = [{ wch: 5 }, { wch: 38 }, { wch: 11 }, { wch: 16 }, { wch: 9 }, { wch: 8 }, { wch: 7 }, { wch: 7 }, { wch: 9 }, { wch: 7 }, { wch: 8 }, { wch: 9 }, { wch: 11 }];
    XLSX.utils.book_append_sheet(wb, ws1, 'Laporan Sekolah');

    // Sheet 2: ringkasan & analitik
    const a2 = [
        ['RINGKASAN & ANALITIK'],
        ['Filter kota', KOTA], ['Rentang tahun lulus', RENTANG], [],
        ['RINGKASAN', 'Jumlah'],
        ['Sekolah', RINGKASAN.sekolah], ['Siswa aktif', RINGKASAN.siswa], ['Peserta PKL', RINGKASAN.pkl],
        ['PTK', RINGKASAN.ptk], ['Industri mitra', RINGKASAN.industri], ['MoU kerjasama', RINGKASAN.mou],
        ['Responden alumni', RINGKASAN.alumni], ['Total lulusan', RINGKASAN.lulusan], ['Prestasi siswa', RINGKASAN.prestasi || 0],
        ['% pengisian tracer', RINGKASAN.lulusan > 0 ? (RINGKASAN.alumni / RINGKASAN.lulusan * 100).toFixed(1) + '%' : '0%'],
        [],
        ['SEBARAN SEKOLAH PER KAB/KOTA', 'Jumlah sekolah'],
    ];
    Object.entries(SEBARAN).forEach(([k, v]) => a2.push([k || '-', v]));
    a2.push([], ['STATUS ALUMNI (AGREGAT)', 'Jumlah', 'Persen']);
    const totalAlumni = RINGKASAN.alumni || 0;
    const pct = (n) => totalAlumni > 0 ? (n / totalAlumni * 100).toFixed(1) + '%' : '0%';
    a2.push(['Bekerja', STATUS.bekerja, pct(STATUS.bekerja)]);
    a2.push(['Melanjutkan studi', STATUS.kuliah, pct(STATUS.kuliah)]);
    a2.push(['Wirausaha', STATUS.wirausaha, pct(STATUS.wirausaha)]);
    a2.push(['Pengangguran', STATUS.pengangguran, pct(STATUS.pengangguran)]);
    a2.push(['Lainnya', STATUS.lain, pct(STATUS.lain)]);
    a2.push([], ['RESPONDEN PER TAHUN LULUS', 'Jumlah']);
    Object.entries(TREN).forEach(([k, v]) => a2.push([k, v]));
    const ws2 = XLSX.utils.aoa_to_sheet(a2);
    ws2['!cols'] = [{ wch: 30 }, { wch: 14 }, { wch: 10 }];
    XLSX.utils.book_append_sheet(wb, ws2, 'Ringkasan');

    // Sheet 3: rekap prestasi per kota
    const a3 = [['REKAP PRESTASI SISWA PER KAB/KOTA'], ['Filter kota', KOTA], [],
        ['Kab/Kota', 'Negeri', 'Swasta', 'Akademik', 'Non-akademik', 'Tingkat lomba', 'Juara', 'Jenis prestasi']];
    Object.entries(PRESTASI).forEach(([kota, r]) => {
        const fmt = (o) => Object.entries(o).map(([n, c]) => n + ' (' + c + ')').join(', ') || '-';
        a3.push([kota || '-', r.negeri, r.swasta, r.akademik, r.nonakademik, fmt(r.tingkat), fmt(r.juara), fmt(r.jenis)]);
    });
    const ws3 = XLSX.utils.aoa_to_sheet(a3);
    ws3['!cols'] = [{ wch: 18 }, { wch: 8 }, { wch: 8 }, { wch: 10 }, { wch: 13 }, { wch: 40 }, { wch: 40 }, { wch: 32 }];
    XLSX.utils.book_append_sheet(wb, ws3, 'Rekap Prestasi');

    const slug = String(KOTA).toLowerCase().replace(/[^a-z0-9]+/g, '-') + '-' + RENTANG + '-' + new Date().toISOString().slice(0, 10);
    XLSX.writeFile(wb, 'laporan-bkk-' + slug + '.xlsx');
}
</script>
@endpush
