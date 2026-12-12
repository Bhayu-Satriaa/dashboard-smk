@extends('layouts.dashboard')

@section('title', 'Detail Lulusan')

@section('content')
    @php
        $bekerja = in_array($item->status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja'], true);
        $usaha = in_array($item->status, ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha'], true);
        $tone = match (true) {
            str_contains($item->status ?? '', 'Wirausaha') => 'chip-ok',
            str_contains($item->status ?? '', 'Studi') => 'chip-info',
            ($item->status ?? '') === 'Bekerja' => 'chip-ok',
            ($item->status ?? '') === 'Pengangguran' => 'chip-danger',
            default => '',
        };
        $rows = [
            ['NISN', $item->nisn],
            ['Tahun lulus', $item->tahun_lulus],
            ['Jenis kelamin', $item->jenis_kelamin === 'L' ? 'Laki-laki' : ($item->jenis_kelamin === 'P' ? 'Perempuan' : null)],
            ['Kompetensi keahlian', $item->kompetensi_keahlian],
            ['Program keahlian', $item->program_keahlian],
            ['Bidang keahlian', $item->bidang_keahlian],
        ];
        $kerja = [
            ['Perusahaan', $item->nama_perusahaan],
            ['Posisi', $item->posisi],
            ['Masa tunggu', $item->masa_tunggu_bulan !== null ? $item->masa_tunggu_bulan . ' bulan' : null],
            ['Keselarasan keahlian', $item->sesuai_keahlian],
            ['Penghasilan vs UMP', $item->penghasilan_diatas_umr],
            ['Lokasi', trim(implode(', ', array_filter([$item->kota_kerja, $item->provinsi_kerja, $item->negara_kerja])))],
        ];
        $kuliah = [
            ['Perguruan tinggi', $item->nama_pt],
            ['Jurusan', $item->jurusan],
            ['Keselarasan studi', $item->keselarasan_studi],
        ];
        $wirausaha = [
            ['Produk / usaha', $item->nama_produk_usaha],
            ['Bidang usaha', $item->bidang_usaha],
            ['Jenis usaha', $item->jenis_usaha],
            ['Lokasi', trim(implode(', ', array_filter([$item->kota_usaha, $item->provinsi_usaha, $item->negara_usaha])))],
        ];
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $item->nama_alumni }}</h1>
            <p class="page-sub">
                Lulus {{ $item->tahun_lulus }} · {{ $item->kompetensi_keahlian ?: 'kompetensi belum diisi' }}
                <span class="chip {{ $tone }}" style="margin-left:8px">{{ $item->status ?: '—' }}</span>
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('alumni-bekerja.edit', $item->id) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('alumni-bekerja.index') }}" class="btn btn-quiet">Kembali</a>
        </div>
    </div>

    <div class="card-grid card-grid-2">
        <div class="card">
            <div class="card-head"><h2 class="card-title">Identitas</h2></div>
            <div class="table-wrap">
                <table class="data">
                    <tbody>
                        @foreach ($rows as [$label, $value])
                            <tr>
                                <td class="muted small" style="width:45%">{{ $label }}</td>
                                <td class="strong">{{ $value ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <h2 class="card-title">{{ $usaha ? 'Wirausaha' : ($bekerja ? 'Pekerjaan' : 'Keterangan') }}</h2>
            </div>
            <div class="table-wrap">
                <table class="data">
                    <tbody>
                        @foreach (($usaha ? $wirausaha : $kerja) as [$label, $value])
                            <tr>
                                <td class="muted small" style="width:45%">{{ $label }}</td>
                                <td class="strong">{{ $value ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:14px">
        <div class="card-head"><h2 class="card-title">Pendidikan lanjut</h2></div>
        <div class="table-wrap">
            <table class="data">
                <tbody>
                    @foreach ($kuliah as [$label, $value])
                        <tr>
                            <td class="muted small" style="width:30%">{{ $label }}</td>
                            <td class="strong">{{ $value ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection