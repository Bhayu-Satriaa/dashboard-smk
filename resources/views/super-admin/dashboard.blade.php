@extends('super-admin.layouts.dashboard')

@section('title', 'Dashboard Super Admin')

@section('content')
@php
    $pct = fn ($n, $total) => $total > 0 ? round($n / $total * 100, 1) : 0;
    $angka = fn ($v) => number_format((int) $v, 0, ',', '.');
    $kartu = [
        ['label' => 'Sekolah', 'nilai' => $ringkasan['sekolah'], 'sub' => 'terdaftar'],
        ['label' => 'Siswa Aktif', 'nilai' => $ringkasan['siswa'], 'sub' => 'peserta didik'],
        ['label' => 'Peserta PKL', 'nilai' => $ringkasan['pkl'], 'sub' => 'praktek industri'],
        ['label' => 'Guru (PTK)', 'nilai' => $ringkasan['ptk'], 'sub' => 'tenaga kependidikan'],
        ['label' => 'Industri Mitra', 'nilai' => $ringkasan['industri'], 'sub' => 'relasi DUDI'],
        ['label' => 'MoU Kerjasama', 'nilai' => $ringkasan['mou'], 'sub' => 'dokumen kerjasama'],
        ['label' => 'Responden Alumni', 'nilai' => $ringkasan['alumni'], 'sub' => 'tracer study'],
        ['label' => 'Prestasi Siswa', 'nilai' => $ringkasan['prestasi'] ?? 0, 'sub' => 'dari akun sekolah'],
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
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Super Admin</h1>
            <p class="text-sm text-gray-500">Statistik, analitik, dan laporan agregat seluruh sekolah.</p>
        </div>
    </div>

    {{-- Filter Kota --}}
    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('super-admin.dashboard') }}"
               class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ !$kotaFilter ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua
            </a>
            @foreach ($daftarKota as $kota)
                <a href="{{ route('super-admin.dashboard', ['kota' => $kota]) }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ $kotaFilter === $kota ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    {{ $kota }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Rentang tahun lulus (untuk alumni, tracer, tren) + Export Excel --}}
    <div class="bg-white rounded-lg shadow-sm p-4 flex flex-wrap items-end gap-3">
        <form method="GET" action="{{ route('super-admin.dashboard') }}" class="flex flex-wrap items-end gap-3">
            @if ($kotaFilter)
                <input type="hidden" name="kota" value="{{ $kotaFilter }}">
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
                <a href="{{ route('super-admin.dashboard', array_filter(['kota' => $kotaFilter])) }}"
                   class="px-4 py-2 rounded-md bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">Reset</a>
                <span class="text-xs text-gray-500">Tahun lulus {{ $dari !== '' ? $dari : $semuaTahun->first() }} s.d. {{ $sampai !== '' ? $sampai : $semuaTahun->last() }} — hanya memengaruhi kolom Alumni, Lulusan, Isi tracer, status alumni & tren.</span>
            @endif
        </form>
        <button type="button" onclick="exportDashboardExcel()"
                class="ml-auto px-4 py-2 rounded-md bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">
            Export Excel
        </button>
    </div>

    {{-- Kartu statistik --}}
    <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-7 gap-3">
        @foreach ($kartu as $k)
            <div class="bg-white rounded-lg shadow-sm p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">{{ $k['label'] }}</p>
                <p class="mt-1 text-2xl font-bold text-gray-800 tabular-nums">{{ $angka($k['nilai']) }}</p>
                <p class="text-xs text-gray-400">{{ $k['sub'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Analitik --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Sebaran sekolah per kota --}}
        <div class="bg-white rounded-lg shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-800">Sebaran sekolah per kab/kota</h2>
            <p class="text-xs text-gray-500 mb-4">Jumlah sekolah terdaftar.</p>
            @forelse ($sebaranKota as $kota => $jumlah)
                <div class="mb-3 last:mb-0">
                    <div class="flex justify-between text-sm text-gray-700">
                        <span class="truncate pr-2">{{ $kota ?: 'Tidak diketahui' }}</span>
                        <span class="tabular-nums text-gray-500">{{ $jumlah }} sekolah · {{ $pct($jumlah, $ringkasan['sekolah']) }}%</span>
                    </div>
                    <div class="mt-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500" style="width: {{ $pct($jumlah, $ringkasan['sekolah']) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada data sekolah.</p>
            @endforelse
        </div>

        {{-- Status alumni --}}
        <div class="bg-white rounded-lg shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-800">Status alumni (agregat)</h2>
            <p class="text-xs text-gray-500 mb-4">Total {{ $angka($ringkasan['alumni']) }} responden tracer study.</p>
            @foreach ($statusLabel as $key => $label)
                <div class="mb-3 last:mb-0">
                    <div class="flex justify-between text-sm text-gray-700">
                        <span>{{ $label }}</span>
                        <span class="tabular-nums text-gray-500">{{ $angka($statusAlumni[$key]) }} · {{ $pct($statusAlumni[$key], $ringkasan['alumni']) }}%</span>
                    </div>
                    <div class="mt-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500" style="width: {{ $pct($statusAlumni[$key], $ringkasan['alumni']) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tren per tahun lulus --}}
        <div class="bg-white rounded-lg shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-800">Responden per tahun lulus</h2>
            <p class="text-xs text-gray-500 mb-4">Urut dari tahun terlama.</p>
            @php $maxTahun = $trenTahun->max() ?: 1; @endphp
            @forelse ($trenTahun as $tahun => $jumlah)
                <div class="mb-3 last:mb-0">
                    <div class="flex justify-between text-sm text-gray-700">
                        <span class="tabular-nums">{{ $tahun }}</span>
                        <span class="tabular-nums text-gray-500">{{ $angka($jumlah) }}</span>
                    </div>
                    <div class="mt-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500" style="width: {{ $pct($jumlah, $maxTahun) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada responden.</p>
            @endforelse
        </div>

        {{-- Top sekolah --}}
        <div class="bg-white rounded-lg shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-800">10 sekolah, siswa aktif terbanyak</h2>
            <p class="text-xs text-gray-500 mb-4">Berdasarkan data peserta didik aktif.</p>
            <ol class="divide-y divide-gray-100">
                @forelse ($topSekolah as $i => $s)
                    <li class="py-2 flex items-center gap-3">
                        <span class="w-6 text-sm font-semibold text-gray-400 tabular-nums">{{ $i + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('super-admin.statistik.alumni', $s['npsn']) }}" class="text-sm font-medium text-gray-800 hover:text-blue-600 truncate block">{{ $s['nama'] }}</a>
                            <span class="text-xs text-gray-500">{{ $s['kota'] }}</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-700 tabular-nums">{{ $angka($s['siswa']) }}</span>
                    </li>
                @empty
                    <li class="py-2 text-sm text-gray-500">Belum ada data.</li>
                @endforelse
            </ol>
        </div>
    </div>

    {{-- Rekap prestasi siswa (dari akun sekolah) --}}
    <div class="bg-white rounded-lg shadow-sm">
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
    <div class="bg-white rounded-lg shadow-sm p-5">
        <h2 class="text-base font-semibold text-gray-800">Kelengkapan data sekolah</h2>
        <p class="text-xs text-gray-500 mb-4">Jumlah sekolah yang belum memiliki data pada tiap kategori.</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach (['tanpa_siswa' => 'Belum ada siswa', 'tanpa_pkl' => 'Belum ada PKL', 'tanpa_mou' => 'Belum ada MoU', 'tanpa_alumni' => 'Belum ada alumni'] as $key => $label)
                <div class="rounded-lg border border-gray-200 p-3">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-xl font-bold text-gray-800 tabular-nums">{{ $angka($belumLengkap[$key]) }}</p>
                    <p class="text-xs text-gray-400">dari {{ $angka($ringkasan['sekolah']) }} sekolah</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Laporan tabel --}}
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-800">
                Laporan ringkas per sekolah {{ $kotaFilter ? '– '.$kotaFilter : '' }}
            </h2>
            <p class="text-xs text-gray-500">{{ $laporan->count() }} sekolah · klik nama untuk statistik alumni.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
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
</div>



@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
const KOTA = @json($kotaFilter ?: 'semua-kota');
const RENTANG = @json(($dari !== '' || $sampai !== '') ? (($dari !== '' ? $dari : ($semuaTahun->first() ?? '')) . '-' . ($sampai !== '' ? $sampai : ($semuaTahun->last() ?? ''))) : 'semua-tahun');
const RINGKASAN = @json($ringkasan);
const LAPORAN = @json($laporan->sortByDesc('siswa')->values());
const SEBARAN = @json($sebaranKota);
const STATUS = @json($statusAlumni);
const TREN = @json($trenTahun);
const PRESTASI = @json($prestasiPerKota);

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
        ['Guru (PTK)', RINGKASAN.ptk], ['Industri mitra', RINGKASAN.industri], ['MoU kerjasama', RINGKASAN.mou],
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
