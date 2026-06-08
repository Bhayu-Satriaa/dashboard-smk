@extends('layouts.dashboard')

@section('title', 'Upload Data Alumni Bekerja')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Upload Data Alumni Bekerja via CSV</h1>
    <p class="text-gray-600 mb-6">Import data alumni yang sudah bekerja menggunakan file CSV.</p>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mb-6">
        <h2 class="text-lg font-semibold mb-3">Panduan Format CSV</h2>
        <div class="overflow-x-auto mb-4">
            <table class="w-full text-sm text-left border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 border font-medium text-gray-600">Kolom</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Wajib</th>
                        <th class="px-3 py-2 border font-medium text-gray-600">Format / Aturan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-3 py-2 border">nama_alumni</td>
                        <td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td>
                        <td class="px-3 py-2 border">Nama lengkap alumni</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">tahun_lulus</td>
                        <td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td>
                        <td class="px-3 py-2 border">YYYY (contoh: 2023)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">nama_perusahaan</td>
                        <td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td>
                        <td class="px-3 py-2 border">Nama perusahaan/tempat kerja</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">posisi</td>
                        <td class="px-3 py-2 border text-gray-500">Tidak</td>
                        <td class="px-3 py-2 border">Jabatan/posisi (bisa dikosongkan)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">status</td>
                        <td class="px-3 py-2 border"><span class="text-red-600 font-medium">Ya</span></td>
                        <td class="px-3 py-2 border">bekerja / kuliah / wirausaha</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">masa_tunggu_bulan</td>
                        <td class="px-3 py-2 border text-gray-500">Jika bekerja</td>
                        <td class="px-3 py-2 border">Angka bulan masa tunggu (wajib jika status=bekerja)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">sesuai_keahlian</td>
                        <td class="px-3 py-2 border text-gray-500">Tidak</td>
                        <td class="px-3 py-2 border">Ya / Tidak (default Tidak)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">penghasilan_diatas_umr</td>
                        <td class="px-3 py-2 border text-gray-500">Tidak</td>
                        <td class="px-3 py-2 border">Ya / Tidak (default Tidak)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">nama_pt</td>
                        <td class="px-3 py-2 border text-gray-500">Jika kuliah</td>
                        <td class="px-3 py-2 border">Nama PT/Universitas (wajib jika status=kuliah)</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 border">jurusan</td>
                        <td class="px-3 py-2 border text-gray-500">Tidak</td>
                        <td class="px-3 py-2 border">Jurusan/prodi (khusus kuliah)</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <a href="{{ asset('templates/template_alumni_bekerja.csv') }}" download
           class="inline-block bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-300 transition">
            Download Template CSV
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <h2 class="text-lg font-semibold mb-3">Upload File</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $errors->first('file') }}
            </div>
        @endif

        <form method="POST" action="{{ route('alumni-bekerja.import.preview') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <input type="file" name="file" accept=".csv"
                       class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <p class="text-xs text-gray-500 mb-4">
                Maksimal 2MB. Simpan file sebagai CSV UTF-8.
            </p>

            <div class="flex items-center gap-3">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                    Upload & Preview
                </button>
                <a href="{{ route('alumni-bekerja.index') }}"
                   class="text-gray-600 hover:text-gray-800 text-sm">Kembali</a>
            </div>
        </form>
    </div>
@endsection
