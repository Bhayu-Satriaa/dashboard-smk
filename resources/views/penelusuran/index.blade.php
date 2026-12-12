@extends('layouts.dashboard')

@section('title', 'Penelusuran Lulusan')

@section('content')
    @php
        $ic = fn (string $name) => \App\Support\Icons::svg($name);
        $angka = fn ($v) => number_format((int) $v, 0, ',', '.');
    @endphp

    <div class="page-head">
        <div>
            <h1 class="page-title">Penelusuran Lulusan</h1>
            <p class="page-sub">
                Rekap tracer study per tahun lulus, mengikuti format pendataan provinsi.
                Isi angka sesuai hasil penelusuran sekolah — satu baris per tahun kelulusan.
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('alumni-bekerja.index') }}" class="btn btn-quiet">
                {!! $ic('chart') !!} Data responden
            </a>
            <form method="POST" action="{{ route('penelusuran.hitung') }}">
                @csrf
                <button type="submit" class="btn">
                    {!! $ic('repeat') !!} Hitung dari responden
                </button>
            </form>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-warn">
            {!! $ic('alert') !!}
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-ok">
            {!! $ic('check') !!}
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="stat-row">
        <div class="stat">
            <p class="stat-label">Total lulusan</p>
            <p class="stat-value">{{ $angka($ringkas['lulusan']) }}</p>
            <p class="stat-meta">dari {{ $tersimpan->count() }} tahun terisi</p>
        </div>
        <div class="stat">
            <p class="stat-label">Bekerja</p>
            <p class="stat-value">{{ $angka($ringkas['bekerja']) }}</p>
            <p class="stat-meta">{{ $ringkas['persen_bekerja'] }}% dari lulusan</p>
        </div>
        <div class="stat">
            <p class="stat-label">Melanjutkan studi</p>
            <p class="stat-value">{{ $angka($ringkas['melanjutkan']) }}</p>
            <p class="stat-meta">{{ $ringkas['persen_melanjutkan'] }}% dari lulusan</p>
        </div>
        <div class="stat">
            <p class="stat-label">Wirausaha</p>
            <p class="stat-value">{{ $angka($ringkas['wirausaha']) }}</p>
            <p class="stat-meta">{{ $ringkas['persen_wirausaha'] }}% dari lulusan</p>
        </div>
    </div>

    <form method="POST" action="{{ route('penelusuran.store') }}">
        @csrf

        <div class="card">
            <div class="card-head">
                <h2 class="card-title">Rekap per tahun lulus</h2>
                <span class="small muted">angka boleh 0 bila belum ada</span>
            </div>

            <div class="table-wrap">
                <table class="data matrix">
                    <thead>
                        <tr>
                            <th style="width:78px">Tahun</th>
                            <th class="num" title="Jumlah alumni yang mengisi tracer">Responden</th>
                            <th class="num">Jumlah<br>lulusan</th>
                            <th class="num">Bekerja</th>
                            <th class="num">Masa tunggu<br>&lt; 3 bulan</th>
                            <th class="num">Sesuai<br>konsentrasi</th>
                            <th class="num">Penghasilan<br>&ge; UMP</th>
                            <th class="num">Melanjutkan</th>
                            <th class="num">Wirausaha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tahunList as $tahun)
                            @php $row = $tersimpan[$tahun] ?? null; @endphp
                            <tr>
                                <td class="strong mono">
                                    {{ $tahun }}
                                    <input type="hidden" name="tahun[{{ $loop->index }}]" value="{{ $tahun }}">
                                </td>
                                <td class="num mono muted">{{ number_format((int) ($responden[$tahun] ?? 0), 0, ',', '.') }}</td>
                                @foreach ([
                                    'jumlah_lulusan' => 'Jumlah lulusan',
                                    'bekerja' => 'Bekerja',
                                    'masa_tunggu_kurang_3bulan' => 'Masa tunggu kurang 3 bulan',
                                    'sesuai_konsentrasi' => 'Sesuai konsentrasi',
                                    'diatas_ump' => 'Penghasilan di atas UMP',
                                    'melanjutkan' => 'Melanjutkan studi',
                                    'wirausaha' => 'Wirausaha',
                                ] as $field => $label)
                                    <td class="num">
                                        <input type="number" min="0" step="1"
                                               name="{{ $field }}[{{ $loop->parent->index }}]"
                                               value="{{ old($field . '.' . $loop->parent->index, $row->{$field} ?? 0) }}"
                                               class="input matrix-input"
                                               aria-label="{{ $label }} {{ $tahun }}">
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="mono">Total</th>
                            <th class="num mono muted">{{ number_format(array_sum($responden), 0, ',', '.') }}</th>
                            <th class="num mono">{{ $angka($ringkas['lulusan']) }}</th>
                            <th class="num mono">{{ $angka($ringkas['bekerja']) }}</th>
                            <th class="num mono">{{ $angka($ringkas['masa_tunggu']) }}</th>
                            <th class="num mono">{{ $angka($ringkas['sesuai_konsentrasi']) }}</th>
                            <th class="num mono">{{ $angka($ringkas['diatas_ump']) }}</th>
                            <th class="num mono">{{ $angka($ringkas['melanjutkan']) }}</th>
                            <th class="num mono">{{ $angka($ringkas['wirausaha']) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="card-foot">
                <a href="{{ route('penelusuran.index') }}" class="btn btn-quiet">Muat ulang</a>
                <button type="submit" class="btn btn-primary">
                    {!! $ic('check') !!} Simpan rekap
                </button>
            </div>
        </div>
    </form>

    <div class="card" style="margin-top:14px">
        <div class="card-head">
            <h2 class="card-title">Arti tiap kolom</h2>
            <span class="small muted mono">format pendataan provinsi</span>
        </div>
        <div class="card-body">
            <dl class="definisi">
                <div><dt>Responden</dt><dd>Jumlah alumni yang mengisi tracer study (otomatis dari file export).</dd></div>
                <div><dt>Jumlah lulusan</dt><dd>Total siswa yang lulus pada tahun tersebut — diisi manual, file tracer hanya memuat yang menjawab.</dd></div>
                <div><dt>Bekerja</dt><dd>Lulusan yang bekerja, termasuk bekerja sambil kuliah.</dd></div>
                <div><dt>Masa tunggu &lt; 3 bulan</dt><dd>Dari lulus sampai dapat pekerjaan pertama, kurang dari 3 bulan.</dd></div>
                <div><dt>Sesuai konsentrasi</dt><dd>Pekerjaan yang sesuai dengan kompetensi keahlian yang diambil.</dd></div>
                <div><dt>Penghasilan &ge; UMP</dt><dd>Lulusan bekerja dengan upah minimal setara UMP provinsi.</dd></div>
                <div><dt>Melanjutkan</dt><dd>Lulusan yang melanjutkan ke perguruan tinggi atau pendidikan lanjutan.</dd></div>
                <div><dt>Wirausaha</dt><dd>Lulusan yang membuka usaha sendiri.</dd></div>
            </dl>
        </div>
    </div>
@endsection