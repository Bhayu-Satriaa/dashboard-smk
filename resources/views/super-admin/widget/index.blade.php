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
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('super-admin.widget.export', array_filter(['widget' => $def['key'], 'kota' => $kotaAktif !== '' ? $kotaAktif : null, 'search' => $search !== '' ? $search : null])) }}"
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
                        <div class="mt-2 h-2 rounded-full bg-slate-100 overflow-hidden max-w-md">
                            <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-blue-700" style="width:{{ round($r['jumlah'] / $maks * 100, 1) }}%"></div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-xl font-extrabold tabular-nums text-slate-900">{{ $angka($r['jumlah']) }}</p>
                        <p class="text-[11px] text-slate-400">{{ $unit }}</p>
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
                            <th class="px-4 py-3 text-right">{{ ucfirst($unit) }}</th>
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
                                <td class="px-4 py-2.5 text-right font-bold tabular-nums text-slate-800">{{ $angka($s['jumlah']) }}</td>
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
