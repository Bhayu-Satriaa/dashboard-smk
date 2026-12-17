<?php

namespace App\Http\Controllers;

use App\Models\AlumniBekerja;
use App\Models\GuruMagangIndustri;
use App\Models\GuruTamu;
use App\Models\PesertaDidikAktif;
use App\Support\DapodikSheetRegistry;
use App\Support\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pusat unggah data. Empat file excel yang perlu diunggah, urutannya penting:
 * peserta didik dulu karena PKL dicocokkan ke daftar siswa.
 */
class UploadController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;
        $tahun = TahunAjaran::normal((string) $request->query('tahun', '')) ?? TahunAjaran::berjalan();

        $count = function (string $table) use ($npsn, $tahun) {
            $q = DB::table($table)->where('npsn', $npsn);

            return Schema::hasColumn($table, 'tahun_ajaran')
                ? $q->where('tahun_ajaran', $tahun)->count()
                : $q->count();
        };

        $sheetsOf = function (string $kind) use ($count) {
            return array_map(function ($slug) use ($count) {
                $def = DapodikSheetRegistry::get($slug);

                return [
                    'slug' => $slug,
                    'label' => $def['label'],
                    'sheet' => $def['sheet'][0],
                    'count' => $count($def['table']),
                    'unit' => $def['unit'],
                    'shown' => $def['shown'] ?? true,
                ];
            }, DapodikSheetRegistry::forFile($kind));
        };

        $files = [
            [
                'n' => 1,
                'title' => 'Daftar Peserta Didik',
                'file_name' => 'daftar_pd-<NAMA SEKOLAH>-<tanggal unduh>.xlsx',
                'file_example' => 'daftar_pd-SMK NEGERI 7 SAMARINDA-2026-12-10 17_44_10.xlsx',
                'source' => 'Dapodik → menu Peserta Didik → tombol Unduh → pilih Daftar PD',
                'desc' => 'Induk data siswa. Wajib diunggah lebih dulu: nama siswa pada sheet Praktek Industri dicocokkan ke daftar ini untuk mengambil NISN, kelas, dan konsentrasi.',
                'icon' => 'user-check',
                'route' => 'peserta-aktif.import-excel.form',
                'sheets' => [[
                    'sheet' => 'Daftar Peserta Didik',
                    'label' => 'Peserta Didik Aktif',
                    'count' => $count('peserta_didik_aktif'),
                    'unit' => 'siswa',
                    'shown' => true,
                ]],
            ],
            [
                'n' => 2,
                'title' => 'Data Sekolah',
                'file_name' => 'sekolah_smk_-<NAMA SEKOLAH>-<tanggal unduh>.xlsx',
                'file_example' => 'sekolah_smk_-SMK NEGERI 7 SAMARINDA-2026-09-26 19_20_42.xlsx',
                'source' => 'Dapodik → Pusat Unduhan → tab Manajemen → Unduh "Profil Detail"',
                'desc' => 'Berisi 5 sheet: industri mitra, MoU kerjasama, penempatan PKL, unit produksi, dan kompetensi keahlian.',
                'icon' => 'building',
                'route' => 'dapodik.import.form',
                'route_params' => ['kind' => 'sekolah', 'tahun' => $tahun],
                'sheets' => $sheetsOf('sekolah'),
            ],
            [
                'n' => 3,
                'title' => 'Data Profil Sekolah',
                'file_name' => 'profil-<NAMA SEKOLAH>-<tanggal unduh>.xlsx',
                'file_example' => 'profil-SMK_NEGERI_7_SAMARINDA-2026-09-26 19_20_22.xlsx',
                'source' => 'Dapodik → Pusat Unduhan → tab Manajemen → Unduh "Profil"',
                'desc' => 'Berisi data guru (PTK) dan bantuan sekolah. Sheet lain tetap tersimpan sebagai arsip.',
                'icon' => 'briefcase',
                'route' => 'dapodik.import.form',
                'route_params' => ['kind' => 'profil', 'tahun' => $tahun],
                'sheets' => $sheetsOf('profil'),
            ],
            [
                'n' => 4,
                'title' => 'Penelusuran Lulusan',
                'file_name' => 'export_responden_alumni_satpen_<id>.xlsx',
                'file_example' => 'export_responden_alumni_satpen_1761793419.xlsx',
                'source' => 'Tracer Study Vokasi (tracervokasi.kemendikdasmen.go.id) → pilih tahun lulus → Unduh Hasil',
                'desc' => 'Satu file untuk satu angkatan lulusan. Setelah diunggah, rekap penelusuran bisa dihitung otomatis dari responden.',
                'icon' => 'chart',
                'route' => 'alumni-bekerja.import-excel.form',
                'sheets' => [[
                    'sheet' => 'Data Responden',
                    'label' => 'Responden Lulusan',
                    'count' => AlumniBekerja::where('npsn', $npsn)->count(),
                    'unit' => 'responden',
                    'shown' => true,
                ]],
            ],
        ];

        $manual = [
            [
                'title' => 'Guru Magang Industri',
                'source' => 'Input manual — dapodik tidak memuat guru magang',
                'desc' => 'Diisi per baris lewat formulir.',
                'count' => GuruMagangIndustri::where('npsn', $npsn)->count(),
                'unit' => 'guru',
                'route' => 'guru-magang.index',
                'icon' => 'briefcase',
            ],
            [
                'title' => 'Guru Tamu',
                'source' => 'Input manual — pengajar praktisi industri',
                'desc' => 'Diisi per baris lewat formulir.',
                'count' => GuruTamu::where('npsn', $npsn)->count(),
                'unit' => 'guru',
                'route' => 'guru-tamu.index',
                'icon' => 'users',
            ],
        ];

        $steps = [
            ['n' => 1, 'title' => 'Unduh keempat file dari sumbernya', 'desc' => 'Tiga dari aplikasi Dapodik, satu dari aplikasi tracer Vokasi. Jangan ubah nama file — sistem membaca isinya, bukan namanya.'],
            ['n' => 2, 'title' => 'Unggah nomor 1 dulu', 'desc' => 'Daftar Peserta Didik harus masuk lebih dulu. Tanpa itu, baris PKL tidak bisa disambungkan ke siswa.'],
            ['n' => 3, 'title' => 'Lanjut unggah nomor 2–4', 'desc' => 'Data Sekolah, Data Profil, lalu Penelusuran Lulusan. Setiap file menampilkan pratinjau sebelum disimpan.'],
            ['n' => 4, 'title' => 'Klik Import sekarang', 'desc' => 'Data tahun ajaran yang sama diganti dengan isi file; tahun ajaran lain tetap tersimpan.', 'warn' => true],
        ];

        $tahunList = TahunAjaran::daftar(6);
        if (!in_array($tahun, $tahunList, true)) {
            array_unshift($tahunList, $tahun);
        }

        $totalFile = count($files);

        return view('upload.index', compact('files', 'manual', 'steps', 'tahun', 'tahunList', 'totalFile'));
    }
}
