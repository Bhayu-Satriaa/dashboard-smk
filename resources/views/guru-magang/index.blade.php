@extends('layouts.dashboard')

@section('title', 'Guru Magang Industri')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Guru Magang Industri</h1>
            <p class="page-sub">Penempatan guru produktif untuk magang di industri mitra.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('guru-magang.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Daftar guru magang</h2>
            <span class="small muted mono">{{ $data->count() }} baris</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty">
                <strong>Belum ada data guru magang</strong>
                Dapodik tidak menyediakan sheet guru — isi manual lewat tombol Tambah.
            </div>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Nama guru</th>
                            <th>Perusahaan</th>
                            <th>Kab/Kota</th>
                            <th>Provinsi</th>
                            <th>Durasi</th>
                            <th>Periode magang</th>
                            <th>Berkas</th>
                            <th style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td class="strong">{{ $item->nama_guru }}</td>
                                <td>{{ $item->nama_perusahaan }}</td>
                                <td>{{ $item->kab_kota_perusahaan }}</td>
                                <td>{{ $item->provinsi_perusahaan }}</td>
                                <td class="mono small">{{ $item->durasi_magang ?: '—' }}</td>
                                <td class="mono small">
                                    @if ($item->tanggal_mulai)
                                        {{ $item->tanggal_mulai->format('d/m/Y') }}
                                        @if ($item->tanggal_selesai) – {{ $item->tanggal_selesai->format('d/m/Y') }} @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($item->surat_tugas)
                                        <a href="{{ \App\Support\Berkas::url($item->surat_tugas) }}" target="_blank" class="row-link">Surat tugas</a>
                                    @else
                                        <span class="muted">surat —</span>
                                    @endif
                                    @if ($item->sertifikat)
                                        <a href="{{ \App\Support\Berkas::url($item->sertifikat) }}" target="_blank" class="row-link">Sertifikat</a>
                                    @else
                                        <span class="muted">· sertifikat —</span>
                                    @endif
                                </td>
                                <td class="actions">
                                    <span class="row-actions">
                                        <a href="{{ route('guru-magang.edit', $item->id) }}" class="row-link">Edit</a>
                                        <form method="POST" action="{{ route('guru-magang.destroy', $item->id) }}"
                                              onsubmit="return confirm('Hapus data ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="row-link danger">Hapus</button>
                                        </form>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
        @endif
    </div>
@endsection