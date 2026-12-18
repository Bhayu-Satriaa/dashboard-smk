@extends('super-admin.layouts.dashboard')

@section('title', $judul.' – '.$sekolah->NAMA_SEKOLAH)

@section('content')
@php
    $angka = fn ($v) => number_format((int) $v, 0, ',', '.');
@endphp

<nav class="flex flex-wrap items-center gap-2 text-sm text-slate-500 mb-4">
    <a href="{{ route('super-admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span>›</span>
    <a href="{{ route('super-admin.widget.index', $def['key']) }}" class="hover:text-blue-600">{{ $def['label'] }}</a>
    <span>›</span>
    <a href="{{ route('super-admin.widget.index', ['widget' => $def['key'], 'kota' => $sekolah->KAB_KOTA]) }}" class="hover:text-blue-600">{{ $sekolah->KAB_KOTA }}</a>
    <span>›</span>
    <span class="text-slate-800 font-medium">{{ $sekolah->NAMA_SEKOLAH }}</span>
</nav>

<div class="flex flex-wrap items-end justify-between gap-3 mb-5">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-blue-600 mb-1">{{ $def['label'] }} · Detail sekolah</p>
        <h1 class="text-[24px] font-extrabold tracking-tight text-slate-900">{{ $sekolah->NAMA_SEKOLAH }}</h1>
        <p class="text-sm text-slate-500 mt-0.5">
            NPSN {{ $sekolah->NPSN }} · {{ $sekolah->KAB_KOTA }} · {{ $sekolah->STATUS }}
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('super-admin.widget.index', ['widget' => $def['key'], 'kota' => $sekolah->KAB_KOTA]) }}"
           class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">← {{ $sekolah->KAB_KOTA }}</a>
        <a href="{{ route('super-admin.widget.sekolah.export', array_merge(['widget' => $def['key'], 'npsn' => $sekolah->NPSN], request()->except('page'))) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-md shadow-emerald-600/20">Download Excel</a>
        <a href="{{ route('super-admin.statistik.alumni', $sekolah->NPSN) }}"
           class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-md shadow-blue-600/25">Statistik alumni</a>
    </div>
</div>

{{-- Ringkasan status (khusus PTK) --}}
@if (!empty($ringkasStatus))
    <div class="grid grid-cols-2 sm:grid-cols-3 {{ count($ringkasStatus) === 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-6' }} gap-3 mb-5">
        @foreach ($ringkasStatus as $status => $n)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm px-4 py-3 flex flex-col">
                <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-tight min-h-[2.5em]">{{ $status ?: 'Tidak diketahui' }}</p>
                <p class="mt-auto text-2xl font-extrabold tabular-nums text-slate-900">{{ is_numeric($n) ? $angka($n) : $n }}</p>
            </div>
        @endforeach
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100">
        <h2 class="text-base font-semibold text-slate-800">{{ $judul }}</h2>
        <p class="text-xs text-slate-500">{{ $angka($total) }} baris{{ $search !== '' ? ' · pencarian "' . $search . '"' : '' }}</p>
    </div>

    {{-- Filter chips --}}
    @if (!empty($chips))
        <div class="px-5 py-3 border-b border-slate-100 flex flex-wrap items-center gap-2">
            @foreach ($chips as $c)
                <a href="{{ $c['url'] }}"
                   class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[12.5px] font-semibold transition {{ $c['active'] ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $c['label'] }}
                    <span class="tabular-nums text-[11px] {{ $c['active'] ? 'text-white/80' : 'text-slate-400' }}">{{ $angka($c['count']) }}</span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- Cari --}}
    <form method="GET" action="{{ route('super-admin.widget.sekolah', ['widget' => $def['key'], 'npsn' => $sekolah->NPSN]) }}"
          class="px-5 py-3 border-b border-slate-100 flex flex-wrap gap-2">
        @foreach (request()->except('search', 'page') as $k => $v)
            @if (!is_array($v))
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endif
        @endforeach
        <input type="text" name="search" value="{{ $search }}" placeholder="{{ $def['key'] === 'tracer' ? 'Cari tahun lulus…' : 'Cari nama / NIP / NISN / nomor…' }}"
               class="flex-1 min-w-[180px] px-3 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Cari</button>
        @if ($search !== '')
            <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200">Reset</a>
        @endif
    </form>

    @if ($rows->isEmpty())
        <p class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada data untuk filter ini.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3 text-left w-10">No</th>
                        @foreach (array_keys($columns) as $label)
                            <th class="px-4 py-3 text-left whitespace-nowrap">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($rows as $i => $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-2.5 text-slate-400 tabular-nums">{{ $rows->firstItem() + $i }}</td>
                            @foreach ($columns as $fn)
                                <td class="px-4 py-2.5 text-slate-700 tabular-nums">{{ $fn($row) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $rows->links() }}
        </div>
    @endif
</div>
@endsection
