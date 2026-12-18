@extends('super-admin.layouts.dashboard')

@section('title', $def['label'].' – Super Admin')

@section('content')
@php
    $angka = fn ($v) => number_format((int) $v, 0, ',', '.');
    $unit = $def['unit'];
@endphp

<nav class="flex flex-wrap items-center gap-2 text-sm text-slate-500 mb-4">
    <a href="{{ route('super-admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span>›</span>
    <span class="text-slate-800 font-medium">{{ $def['label'] }}</span>
    @if ($kotaAktif !== '')
        <span>›</span>
        <span class="text-slate-800 font-medium">{{ $kotaAktif }}</span>
    @endif
</nav>

<div class="flex flex-wrap items-end justify-between gap-3 mb-5">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-blue-600 mb-1">Detail Widget</p>
        <h1 class="text-[26px] font-extrabold tracking-tight text-slate-900">{{ $def['label'] }}</h1>
        <p class="text-sm text-slate-500 mt-0.5">
            @if ($kotaAktif === '')
                Data seluruh sekolah Kalimantan Timur. Pilih kab/kota untuk melihat rincian per sekolah.
            @else
                Kab/kota <strong class="text-slate-700">{{ $kotaAktif }}</strong> — pilih sekolah untuk melihat tabel datanya.
            @endif
            @if (($tahunWidget ?? '') !== '')
                <span class="ml-1 inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700">
                    Angkatan {{ $tahunWidget }}
                    <a href="{{ route('super-admin.widget.index', array_filter(['widget' => $def['key'], 'kota' => $kotaAktif !== '' ? $kotaAktif : null])) }}" class="hover:text-blue-900">✕</a>
                </span>
            @endif
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('super-admin.widget.export', array_filter(['widget' => $def['key'], 'kota' => $kotaAktif !== '' ? $kotaAktif : null, 'search' => $search !== '' ? $search : null, 'tahun' => ($tahunWidget ?? '') !== '' ? $tahunWidget : null])) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-md shadow-emerald-600/20">
            Download Excel {{ $kotaAktif !== '' ? $kotaAktif : 'semua kab/kota' }}
        </a>
        @if ($kotaAktif !== '')
            <a href="{{ route('super-admin.widget.index', $def['key']) }}"
               class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Semua kab/kota
            </a>
        @endif
    </div>
</div>

<form method="GET" action="{{ route('super-admin.widget.index', $def['key']) }}" class="mb-5 flex flex-wrap gap-2">
    @if ($kotaAktif !== '')
        <input type="hidden" name="kota" value="{{ $kotaAktif }}">
    @endif
    <input type="text" name="search" value="{{ $search }}"
           placeholder="{{ $kotaAktif === '' ? 'Cari kab/kota…' : 'Cari nama sekolah / NPSN…' }}"
           class="flex-1 min-w-[200px] px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-md shadow-blue-600/20">Cari</button>
    @if ($search !== '')
        <a href="{{ route('super-admin.widget.index', array_filter(['widget' => $def['key'], 'kota' => $kotaAktif !== '' ? $kotaAktif : null])) }}"
           class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200">Reset</a>
    @endif
</form>

{{-- Ringkasan angka: berubah mengikuti filter --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="relative overflow-hidden rounded-2xl p-4 text-white shadow-lg" style="background:linear-gradient(135deg,#2563eb,#1e40af)">
        <span class="absolute -right-8 -bottom-8 w-24 h-24 rounded-full bg-white/10"></span>
        <p class="text-[10.5px] font-bold uppercase tracking-[0.08em] text-white/90 relative">Total provinsi</p>
        <p class="mt-2 text-[30px] font-extrabold leading-none tabular-nums relative">{{ $angka($totalProvinsi) }}</p>
        <p class="mt-2 text-xs font-semibold text-white/95 relative">{{ $unit }} · {{ $perKota->sum('sekolah') }} sekolah</p>
    </div>
    <div class="relative overflow-hidden rounded-2xl p-4 text-white shadow-lg" style="background:linear-gradient(135deg,#047857,#065f46)">
        <span class="absolute -right-8 -bottom-8 w-24 h-24 rounded-full bg-white/10"></span>
        <p class="text-[10.5px] font-bold uppercase tracking-[0.08em] text-white/90 relative">Sedang ditampilkan</p>
        <p class="mt-2 text-[30px] font-extrabold leading-none tabular-nums relative">{{ $angka($totalTampil) }}</p>
        <p class="mt-2 text-xs font-semibold text-white/95 relative">
            @if ($kotaAktif !== '')
                {{ $unit }} · {{ $kotaAktif }} · {{ $sekolahKota->count() }} sekolah
            @else
                {{ $unit }} · semua kab/kota · {{ $perKota->sum('sekolah') }} sekolah
            @endif
        </p>
    </div>
    <div class="relative overflow-hidden rounded-2xl p-4 text-white shadow-lg" style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">
        <span class="absolute -right-8 -bottom-8 w-24 h-24 rounded-full bg-white/10"></span>
        <p class="text-[10.5px] font-bold uppercase tracking-[0.08em] text-white/90 relative">Kab/kota terdata</p>
        <p class="mt-2 text-[30px] font-extrabold leading-none tabular-nums relative">{{ $angka($perKota->count()) }} <span class="text-base font-bold">kab/kota</span></p>
        <p class="mt-2 text-xs font-semibold text-white/95 relative">{{ $perKota->sum('sekolah') }} sekolah tersebar</p>
    </div>
</div>

@if ($def['key'] === 'tracer')
    @php
        $sumberTracer = $kotaAktif === '' ? $perKota : $sekolahKota;
        $aggLulusan = (int) collect($sumberTracer)->sum('lulusan');
        $aggIsi = (int) collect($sumberTracer)->sum('jumlah');
        $aggBelum = max(0, $aggLulusan - $aggIsi);
        $aggPersen = $aggLulusan > 0 ? round(min(100, $aggIsi / $aggLulusan * 100), 1) : 0;
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">Total lulusan</p>
            <p class="mt-2 text-[28px] font-extrabold leading-none tabular-nums text-slate-900">{{ $angka($aggLulusan) }}</p>
            <p class="mt-2 text-xs text-slate-500">dari data penelusuran lulusan</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-emerald-700">Sudah mengisi tracer</p>
            <p class="mt-2 text-[28px] font-extrabold leading-none tabular-nums text-emerald-700">{{ $angka($aggIsi) }}</p>
            <p class="mt-2 text-xs text-slate-500">responden alumni</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-orange-700">Belum mengisi</p>
            <p class="mt-2 text-[28px] font-extrabold leading-none tabular-nums text-orange-700">{{ $angka($aggBelum) }}</p>
            <p class="mt-2 text-xs text-slate-500">lulusan belum terdata</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-blue-700">Persentase pengisian</p>
            <p class="mt-2 text-[28px] font-extrabold leading-none tabular-nums text-blue-700">{{ number_format($aggPersen, 1, ',', '.') }}%</p>
            <p class="mt-2 text-xs text-slate-500">{{ $angka($aggIsi) }} dari {{ $angka($aggLulusan) }} lulusan</p>
        </div>
    </div>
@endif

@if ($def['key'] === 'tracer' && $tracerSummary)
    @php
        $belumTampil = collect($tracerBelum);
        if ($kotaAktif !== '') {
            $belumTampil = $belumTampil->where('kota', $kotaAktif)->values();
        }
        $dist = $tracerSummary['dist'];
    @endphp
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 mb-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Kelengkapan data tracer sekolah</h2>
                <p class="text-xs text-slate-500 mt-0.5">Sekolah dengan pengisian tracer belum 100% — klik sekolah untuk rincian per angkatan.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                    {{ number_format($tracerSummary['persen_belum'], 1, ',', '.') }}% sekolah belum lengkap
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                    {{ $tracerSummary['belum'] }} dari {{ $tracerSummary['total'] }} sekolah
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">Belum mulai (0%)</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-slate-900">{{ $angka($dist['nol']) }}</p>
                <p class="text-xs text-slate-500">sekolah</p>
            </div>
            <div class="rounded-xl border border-red-200 bg-red-50 p-3">
                <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-red-700">Baru 1–49%</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-red-700">{{ $angka($dist['bawah_50']) }}</p>
                <p class="text-xs text-red-600/80">sekolah</p>
            </div>
            <div class="rounded-xl border border-orange-200 bg-orange-50 p-3">
                <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-orange-700">50–99%</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-orange-700">{{ $angka($dist['lima_puluh']) }}</p>
                <p class="text-xs text-orange-600/80">sekolah</p>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3">
                <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-emerald-700">Lengkap 100%</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-emerald-700">{{ $angka($dist['lengkap']) }}</p>
                <p class="text-xs text-emerald-600/80">sekolah</p>
            </div>
        </div>

        <div class="mt-5 overflow-x-auto max-h-80 overflow-y-auto rounded-xl border border-slate-200">
            @if ($belumTampil->isEmpty())
                <p class="px-4 py-5 text-sm text-slate-500">Semua sekolah di wilayah ini tracer-nya sudah lengkap 100%.</p>
            @else
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wide sticky top-0">
                        <tr>
                            <th class="px-3 py-2.5 text-left w-10">No</th>
                            <th class="px-3 py-2.5 text-left">Sekolah</th>
                            <th class="px-3 py-2.5 text-left">Kab/Kota</th>
                            <th class="px-3 py-2.5 text-right">Lulusan</th>
                            <th class="px-3 py-2.5 text-right">Sudah isi</th>
                            <th class="px-3 py-2.5 text-right">Belum isi</th>
                            <th class="px-3 py-2.5 text-right">Persen</th>
                            <th class="px-3 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($belumTampil as $sb)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2 text-slate-400 tabular-nums">{{ $loop->iteration }}</td>
                                <td class="px-3 py-2">
                                    <span class="font-medium text-slate-800">{{ $sb['nama'] }}</span>
                                    <div class="text-[11px] text-slate-400 tabular-nums">{{ $sb['npsn'] }}</div>
                                </td>
                                <td class="px-3 py-2 text-slate-600">{{ $sb['kota'] }}</td>
                                <td class="px-3 py-2 text-right tabular-nums">{{ $angka($sb['lulusan']) }}</td>
                                <td class="px-3 py-2 text-right tabular-nums text-emerald-700 font-semibold">{{ $angka($sb['isi']) }}</td>
                                <td class="px-3 py-2 text-right tabular-nums text-orange-700 font-semibold">{{ $angka($sb['belum']) }}</td>
                                <td class="px-3 py-2 text-right tabular-nums font-bold {{ $sb['persen'] < 50 ? 'text-red-600' : 'text-orange-600' }}">{{ number_format($sb['persen'], 1, ',', '.') }}%</td>
                                <td class="px-3 py-2 text-right">
                                    <a href="{{ route('super-admin.widget.sekolah', ['widget' => 'tracer', 'npsn' => $sb['npsn']]) }}" class="text-blue-600 hover:underline font-medium">Rincian →</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endif

@if ($kotaAktif === '')
    {{-- Daftar kab/kota --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-base font-semibold text-slate-800">{{ $search !== '' ? 'Hasil pencarian kab/kota' : 'Pilih kab/kota' }}</h2>
            <p class="text-xs text-slate-500">
                @if ($search !== '')
                    {{ $perKota->count() }} kab/kota cocok dengan "{{ $search }}" · klik untuk melihat sebaran {{ $unit }} per sekolah.
                @else
                    Klik satu wilayah untuk melihat sebaran {{ $unit }} per sekolah di wilayah tersebut.
                @endif
            </p>
        </div>
        @if ($perKota->isEmpty())
            <p class="px-5 py-6 text-sm text-slate-500">Tidak ada kab/kota yang cocok dengan "{{ $search }}".</p>
        @endif
        <div class="divide-y divide-slate-100">
            @php $maks = max(1, (int) $perKota->max('jumlah')); @endphp
            @foreach ($perKota as $kota => $r)
                <a href="{{ route('super-admin.widget.index', ['widget' => $def['key'], 'kota' => $kota]) }}"
                   class="flex items-center gap-4 px-5 py-3.5 hover:bg-slate-50 transition group">
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-slate-800 group-hover:text-blue-600 text-sm">{{ $kota ?: 'Tidak diketahui' }}</p>
                        <p class="text-xs text-slate-400">{{ $r['sekolah'] }} sekolah</p>
                        @if ($def['key'] === 'tracer')
                            <p class="text-xs text-slate-500 mt-0.5">{{ $angka($r['lulusan']) }} lulusan · {{ $angka($r['belum']) }} belum mengisi · <strong>{{ number_format($r['persen'], 1, ',', '.') }}%</strong></p>
                        @endif
                        <div class="mt-2 h-2 rounded-full bg-slate-100 overflow-hidden max-w-md">
                            <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-blue-700" style="width:{{ round($r['jumlah'] / $maks * 100, 1) }}%"></div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-xl font-extrabold tabular-nums text-slate-900">{{ $angka($r['jumlah']) }}</p>
                        <p class="text-[11px] text-slate-400">{{ $def['key'] === 'tracer' ? number_format($r['persen'], 1, ',', '.') . '%' : $unit }}</p>
                    </div>
                    <span class="text-slate-300 group-hover:text-blue-600 text-lg">›</span>
                </a>
            @endforeach
        </div>
    </div>
@else
    {{-- Daftar sekolah dalam kota terpilih --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Sekolah di {{ $kotaAktif }}</h2>
                <p class="text-xs text-slate-500">{{ $sekolahKota->count() }} sekolah{{ $search !== '' ? ' cocok dengan "' . $search . '"' : '' }} · klik untuk membuka tabel {{ $unit }}.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500">{{ $angka($totalTampil) }} {{ $unit }}</span>
        </div>
        @if ($sekolahKota->isEmpty())
            <p class="px-5 py-6 text-sm text-slate-500">{{ $search !== '' ? 'Tidak ada sekolah yang cocok dengan "' . $search . '".' : 'Tidak ada sekolah di kab/kota ini.' }}</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-3 text-left w-10">No</th>
                            <th class="px-4 py-3 text-left">Sekolah</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            @if ($def['key'] === 'tracer')
                                <th class="px-4 py-3 text-right">Lulusan</th>
                                <th class="px-4 py-3 text-right">Sudah mengisi</th>
                                <th class="px-4 py-3 text-right">Belum mengisi</th>
                                <th class="px-4 py-3 text-right">Persen</th>
                            @else
                                <th class="px-4 py-3 text-right">{{ ucfirst($unit) }}</th>
                            @endif
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($sekolahKota as $s)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-2.5 text-slate-400 tabular-nums">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2.5">
                                    <span class="font-medium text-slate-800">{{ $s['nama'] }}</span>
                                    <div class="text-xs text-slate-400 tabular-nums">{{ $s['npsn'] }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $s['status'] ?: '-' }}</td>
                                @if ($def['key'] === 'tracer')
                                    <td class="px-4 py-2.5 text-right tabular-nums text-slate-700">{{ $angka($s['lulusan']) }}</td>
                                    <td class="px-4 py-2.5 text-right font-bold tabular-nums text-slate-800">{{ $angka($s['jumlah']) }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums text-orange-700">{{ $angka($s['belum']) }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums font-semibold text-slate-800">{{ number_format($s['persen'], 1, ',', '.') }}%</td>
                                @else
                                    <td class="px-4 py-2.5 text-right font-bold tabular-nums text-slate-800">{{ $angka($s['jumlah']) }}</td>
                                @endif
                                <td class="px-4 py-2.5 text-right">
                                    @if ($def['key'] === 'sekolah')
                                        <a href="{{ route('super-admin.statistik.alumni', $s['npsn']) }}" class="text-blue-600 hover:underline font-medium">Statistik alumni</a>
                                    @else
                                        <a href="{{ route('super-admin.widget.sekolah', ['widget' => $def['key'], 'npsn' => $s['npsn']]) }}" class="text-blue-600 hover:underline font-medium">Lihat detail →</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endif
@endsection
