@extends('layouts.dashboard')

@section('title', 'Peserta Didik Aktif')

@section('content')
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <p class="text-xs text-gray-500">Total Siswa</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['totalSiswa'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-cyan-500">
            <p class="text-xs text-gray-500">Laki-laki</p>
            <p class="text-2xl font-bold text-cyan-700">{{ $stats['totalLaki'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-pink-500">
            <p class="text-xs text-gray-500">Perempuan</p>
            <p class="text-2xl font-bold text-pink-700">{{ $stats['totalPerempuan'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <p class="text-xs text-gray-500">Kelas X</p>
            <p class="text-2xl font-bold text-green-700">{{ $stats['totalKelasX'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <p class="text-xs text-gray-500">Kelas XI</p>
            <p class="text-2xl font-bold text-yellow-700">{{ $stats['totalKelasXI'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
            <p class="text-xs text-gray-500">Kelas XII</p>
            <p class="text-2xl font-bold text-red-700">{{ $stats['totalKelasXII'] }}</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <span class="text-sm font-medium text-gray-600">Menampilkan {{ $data->firstItem() ?? 0 }}-{{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} siswa</span>
        <a href="{{ route('peserta-aktif.import-excel.form') }}"
           class="bg-green-600 text-white px-4 py-2 rounded-md text-sm hover:bg-green-700 transition">
            Upload Excel Dapodik
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('peserta-aktif.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Cari</label>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Cari nama, NISN, atau NIPD..."
                       class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Konsentrasi Keahlian</label>
                <select name="konsentrasi"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach ($kompetensiList as $komp)
                        <option value="{{ $komp }}" {{ $kompetensiFilter === $komp ? 'selected' : '' }}>{{ $komp }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Kelas</label>
                <select name="kelas"
                        class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach ($kelasList as $kls)
                        <option value="{{ $kls }}" {{ $kelasFilter === $kls ? 'selected' : '' }}>{{ $kls }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Filter
                </button>
                <a href="{{ route('peserta-aktif.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    @if ($data->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
            Belum ada data peserta didik aktif.
        </div>
    @else
        @php
            $columns = [
                'nisn' => 'NISN',
                'nipd' => 'NIPD',
                'nama' => 'Nama',
                'jk' => 'JK',
                'agama' => 'Agama',
                'kelas' => 'Kelas',
                'konsentrasi_keahlian' => 'Konsentrasi',
            ];
        @endphp
        <div class="bg-white rounded-lg shadow-md overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-3 py-3 font-medium text-gray-600">No</th>
                        @foreach ($columns as $field => $label)
                            @php
                                $newDir = ($sortField === $field && $sortDir === 'asc') ? 'desc' : 'asc';
                                $arrow = '';
                                if ($sortField === $field) {
                                    $arrow = $sortDir === 'asc' ? ' ▲' : ' ▼';
                                }
                            @endphp
                            <th class="px-3 py-3 font-medium text-gray-600">
                                <a href="{{ route('peserta-aktif.index', array_merge(request()->except(['sort','dir','page']), ['sort' => $field, 'dir' => $newDir])) }}"
                                   class="hover:text-blue-600 inline-flex items-center gap-1">
                                    {{ $label }}{!! $arrow !!}
                                </a>
                            </th>
                        @endforeach
                        <th class="px-3 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">{{ $data->firstItem() + $loop->index }}</td>
                            <td class="px-3 py-3">{{ $item->nisn }}</td>
                            <td class="px-3 py-3">{{ $item->nipd }}</td>
                            <td class="px-3 py-3 font-medium">{{ $item->nama }}</td>
                            <td class="px-3 py-3">{{ $item->jk === 'L' ? 'L' : ($item->jk === 'P' ? 'P' : '-') }}</td>
                            <td class="px-3 py-3">{{ $item->agama ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $item->kelas }}</td>
                            <td class="px-3 py-3">{{ $item->konsentrasi_keahlian }}</td>
                            <td class="px-3 py-3">
                                <div class="flex gap-2">
                                    <button type="button"
                                            class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                                            onclick="toggleDetail('detail-{{ $item->id }}')">
                                        Detail
                                    </button>
                                    <form method="POST" action="{{ route('peserta-aktif.destroy', $item->id) }}"
                                          onsubmit="return confirm('Hapus data {{ $item->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="detail-{{ $item->id }}" class="hidden bg-gray-50">
                            <td colspan="9" class="px-6 py-4">
                                <div class="space-y-4 text-sm">
                                    <div>
                                        <h4 class="font-semibold text-gray-700 mb-2">Data Pribadi</h4>
                                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                            <div><span class="text-gray-500">Tempat, Tgl Lahir:</span><p class="font-medium">{{ $item->tempat_lahir ?? '-' }}, {{ $item->tanggal_lahir ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">NIK:</span><p class="font-medium">{{ $item->nik ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">SKHUN:</span><p class="font-medium">{{ $item->skhun ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">No Peserta UN:</span><p class="font-medium">{{ $item->no_peserta_un ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">No Seri Ijazah:</span><p class="font-medium">{{ $item->no_seri_ijazah ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Rombel:</span><p class="font-medium">{{ $item->rombel ?? '-' }}</p></div>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-700 mb-2">Alamat</h4>
                                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                            <div class="col-span-2"><span class="text-gray-500">Alamat:</span><p class="font-medium">{{ $item->alamat ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">RT/RW:</span><p class="font-medium">{{ $item->rt ?? '-' }}/{{ $item->rw ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Dusun:</span><p class="font-medium">{{ $item->dusun ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Kelurahan:</span><p class="font-medium">{{ $item->kelurahan ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Kecamatan:</span><p class="font-medium">{{ $item->kecamatan ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Kode Pos:</span><p class="font-medium">{{ $item->kode_pos ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Jenis Tinggal:</span><p class="font-medium">{{ $item->jenis_tinggal ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Alat Transportasi:</span><p class="font-medium">{{ $item->alat_transportasi ?? '-' }}</p></div>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-700 mb-2">Kontak</h4>
                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                            <div><span class="text-gray-500">Telepon:</span><p class="font-medium">{{ $item->telepon ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">HP:</span><p class="font-medium">{{ $item->hp ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Email:</span><p class="font-medium">{{ $item->email ?? '-' }}</p></div>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-700 mb-2">Data Orang Tua / Wali</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div class="bg-blue-50 rounded p-3">
                                                <p class="font-semibold text-blue-800 mb-1">Ayah</p>
                                                <p>{{ $item->ayah_nama ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">NIK: {{ $item->ayah_nik ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Tahun Lahir: {{ $item->ayah_tahun_lahir ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Pendidikan: {{ $item->ayah_jenjang_pendidikan ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Pekerjaan: {{ $item->ayah_pekerjaan ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Penghasilan: {{ $item->ayah_penghasilan ?? '-' }}</p>
                                            </div>
                                            <div class="bg-pink-50 rounded p-3">
                                                <p class="font-semibold text-pink-800 mb-1">Ibu</p>
                                                <p>{{ $item->ibu_nama ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">NIK: {{ $item->ibu_nik ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Tahun Lahir: {{ $item->ibu_tahun_lahir ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Pendidikan: {{ $item->ibu_jenjang_pendidikan ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Pekerjaan: {{ $item->ibu_pekerjaan ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Penghasilan: {{ $item->ibu_penghasilan ?? '-' }}</p>
                                            </div>
                                            <div class="bg-gray-100 rounded p-3">
                                                <p class="font-semibold text-gray-800 mb-1">Wali</p>
                                                <p>{{ $item->wali_nama ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">NIK: {{ $item->wali_nik ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Tahun Lahir: {{ $item->wali_tahun_lahir ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Pendidikan: {{ $item->wali_jenjang_pendidikan ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Pekerjaan: {{ $item->wali_pekerjaan ?? '-' }}</p>
                                                <p class="text-xs text-gray-500">Penghasilan: {{ $item->wali_penghasilan ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-700 mb-2">KPS / KIP / Bank</h4>
                                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                            <div><span class="text-gray-500">Penerima KPS:</span><p class="font-medium">{{ $item->penerima_kps ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">No. KPS:</span><p class="font-medium">{{ $item->no_kps ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Penerima KIP:</span><p class="font-medium">{{ $item->penerima_kip ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Nomor KIP:</span><p class="font-medium">{{ $item->nomor_kip ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Nama di KIP:</span><p class="font-medium">{{ $item->nama_di_kip ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Nomor KKS:</span><p class="font-medium">{{ $item->nomor_kks ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">No Reg Akta Lahir:</span><p class="font-medium">{{ $item->no_reg_akta_lahir ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Bank:</span><p class="font-medium">{{ $item->bank ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">No Rekening:</span><p class="font-medium">{{ $item->no_rekening ?? '-' }}</p></div>
                                            <div><span class="text-gray-500">Atas Nama:</span><p class="font-medium">{{ $item->rekening_atas_nama ?? '-' }}</p></div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $data->links() }}
        </div>
    @endif

    <script>
        function toggleDetail(id) {
            const el = document.getElementById(id);
            el.classList.toggle('hidden');
        }
    </script>
@endsection
