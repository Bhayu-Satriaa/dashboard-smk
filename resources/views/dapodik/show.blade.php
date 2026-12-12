@extends('layouts.dashboard')

@section('title', 'Detail ' . $def['label'])

@section('content')
    @php
        $ic = fn (string $name) => \App\Support\Icons::svg($name);
        $judul = $item->{$def['list'][array_key_first($def['list'])]} ?? 'Detail';

    @endphp

    <div class="page-head">
        <div class="min-w-0">
            <p class="page-eyebrow">
                <a href="{{ route('dapodik.index', $slug) }}" class="row-link">{{ $def['label'] }}</a>
                <span class="muted"> / Detail</span>
            </p>
            <h1 class="page-title">{{ $judul ?: 'Detail' }}</h1>
            @if ($meta !== [])
                <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-[12.5px] text-ink-3">
                    @foreach ($meta as $m)
                        @unless ($loop->first)
                            <span class="text-line-strong">·</span>
                        @endunless
                        <span class="font-mono">{{ $m }}</span>
                    @endforeach
                </p>
            @endif
        </div>
        <div class="page-actions">
            @if (!empty($related))
                <a href="{{ $related['url'] }}" class="btn btn-quiet" title="Buka {{ $related['label'] }}: {{ $related['text'] }}">
                    {!! $ic('building') !!} {{ $related['label'] }}
                </a>
            @endif
            <a href="{{ route('dapodik.index', $slug) }}" class="btn btn-quiet">
                {!! $ic('chevron-left') !!} Kembali
            </a>
        </div>
    </div>

    @if ($groups !== [])
        <div class="grid gap-3.5 sm:grid-cols-2">
            @foreach ($groups as $groupTitle => $rows)
                <section class="rounded-md border border-line bg-surface">
                    <header class="flex items-center justify-between gap-3 border-b border-line px-4 py-3">
                        <h2 class="text-[11px] font-semibold uppercase tracking-[0.07em] text-ink-3">
                            {{ $groupTitle }}
                        </h2>
                    </header>

                    <dl class="divide-y divide-line">
                        @foreach ($rows as $row)
                            <div class="grid grid-cols-1 gap-0.5 px-4 py-2.5 sm:grid-cols-[116px_minmax(0,1fr)] sm:gap-3">
                                <dt class="m-0 pt-px text-[11.5px] leading-5 text-ink-3">{{ $row['label'] }}</dt>

                                <dd class="m-0 min-w-0 text-[12.8px] leading-5 text-ink">
                                    @if ($row['chips'] !== [])
                                        <span class="flex flex-wrap items-start gap-1">
                                            @foreach ($row['chips'] as $chip)
                                                <span class="inline-flex w-fit max-w-full rounded-xs bg-surface-3 px-1.5 py-0.5 text-[11.5px] leading-[1.5] text-ink-2">{{ $chip }}</span>
                                            @endforeach
                                        </span>
                                    @else
                                        <span class="{{ $row['mono'] ? 'font-mono tabular-nums text-[12px]' : '' }}">{{ $row['value'] }}</span>
                                    @endif
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach
        </div>
    @elseif ($raw === [])
        <div class="rounded-md border border-line bg-surface px-4 py-10 text-center text-[12.8px] text-ink-3">
            Tidak ada data yang bisa ditampilkan untuk baris ini.
        </div>
    @endif

    @if ($slug === 'mou-kerjasama')
        <section class="mt-3.5 rounded-md border border-line bg-surface">
            <header class="flex items-center justify-between gap-3 border-b border-line px-4 py-3">
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.07em] text-ink-3">
                    Dokumen MoU
                </h2>
                <span class="font-mono text-[11px] text-ink-3">{{ $dokumenMou->count() }} berkas</span>
            </header>

            @if (session('success'))
                <p class="border-b border-line bg-ok-soft px-4 py-2 text-[12px] text-ok">{{ session('success') }}</p>
            @endif

            <div class="px-4 py-3">
                @if ($dokumenMou->isNotEmpty())
                    <ul class="mb-3 flex flex-col gap-1.5">
                        @foreach ($dokumenMou as $doc)
                            <li class="flex items-center justify-between gap-3 text-[12.5px]">
                                <a href="{{ \App\Support\Berkas::url($doc->dokumen) }}" target="_blank"
                                   class="text-accent underline decoration-line-strong underline-offset-2 hover:decoration-accent">
                                    {{ $doc->nama_asli ?: 'Dokumen MoU' }}
                                </a>
                                <span class="font-mono text-[11px] text-ink-3">
                                    {{ \Carbon\Carbon::parse($doc->created_at)->format('d/m/Y') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mb-3 text-[12.5px] text-ink-3">
                        Belum ada dokumen. Unggah scan/foto MoU DUDI di bawah.
                    </p>
                @endif

                <form method="POST" action="{{ route('mou.dokumen.upload', $item->id) }}"
                      enctype="multipart/form-data" class="flex flex-wrap items-end gap-2">
                    @csrf
                    <label class="flex min-w-0 flex-1 flex-col gap-1">
                        <span class="text-[11px] font-semibold uppercase tracking-[0.05em] text-ink-3">Unggah dokumen</span>
                        <input type="file" name="dokumen" accept=".pdf,.jpg,.jpeg,.png" required
                               class="w-full rounded-sm border border-line bg-surface px-2 py-1.5 text-[12px]">
                    </label>
                    <button type="submit" class="btn btn-primary">Unggah</button>
                </form>
                @error('dokumen')
                    <p class="mt-2 text-[12px] text-danger">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-[11px] text-ink-3">PDF / JPG / PNG, maks 10 MB. Dokumen tidak hilang saat file dapodik diimpor ulang.</p>
            </div>
        </section>
    @endif

    @if ($raw !== [])
        <details class="group mt-3.5 rounded-md border border-line bg-surface" {{ $groups === [] ? 'open' : '' }}>
            <summary class="flex cursor-pointer items-center justify-between gap-3 px-4 py-3 text-[12.5px] font-semibold text-ink-2 marker:content-[''] hover:bg-surface-2">
                <span class="flex items-center gap-2">
                    <svg class="h-3.5 w-3.5 text-ink-3 transition-transform group-open:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 5l7 7-7 7"/>
                    </svg>
                    Data mentah dari Excel
                </span>
                <span class="font-mono text-[11px] font-normal text-ink-3">{{ count($raw) }} kolom</span>
            </summary>

            <div class="max-h-[420px] overflow-y-auto border-t border-line">
                <table class="w-full border-collapse text-[12px]">
                    <tbody>
                        @foreach ($raw as $label => $value)
                            <tr class="border-b border-line last:border-0">
                                <th class="w-[38%] px-4 py-2 text-left align-top font-normal text-ink-3">{{ $label }}</th>
                                <td class="px-4 py-2 align-top text-ink-2">
                                    {{ is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @endif
@endsection