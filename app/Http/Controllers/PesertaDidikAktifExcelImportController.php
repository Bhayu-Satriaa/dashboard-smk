<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikAktif;
use App\Support\DapodikExcel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Import sheet "Daftar Peserta Didik" dari ekspor dapodik.
 *
 * Semua kolom disimpan: field yang dipetakan ke kolom database + seluruh baris
 * mentah di `raw_json` (supaya kolom versi dapodik baru tidak hilang).
 * Web hanya menampilkan sebagian field; sisanya lewat halaman detail.
 */
class PesertaDidikAktifExcelImportController extends Controller
{
    /**
     * Kolom dapodik => kolom database. Urutan array ini juga urutan tampil di preview.
     */
    private const ALIASES = [
        'nama' => ['Nama', 'Nama Peserta Didik'],
        'nipd' => ['NIPD'],
        'jk' => ['JK', 'Jenis Kelamin'],
        'nisn' => ['NISN'],
        'tempat_lahir' => ['Tempat Lahir'],
        'tanggal_lahir' => ['Tanggal Lahir'],
        'nik' => ['NIK'],
        'agama' => ['Agama'],
        'alamat' => ['Alamat'],
        'rt' => ['RT'],
        'rw' => ['RW'],
        'dusun' => ['Dusun', 'Nama Dusun'],
        'kelurahan' => ['Kelurahan', 'Desa Kelurahan'],
        'kecamatan' => ['Kecamatan'],
        'kode_pos' => ['Kode Pos'],
        'jenis_tinggal' => ['Jenis Tinggal'],
        'alat_transportasi' => ['Alat Transportasi'],
        'telepon' => ['Telepon'],
        'hp' => ['HP'],
        'email' => ['E-Mail', 'Email'],
        'skhun' => ['SKHUN'],
        'penerima_kps' => ['Penerima KPS'],
        'no_kps' => ['No. KPS', 'No KPS'],
        'ayah_nama' => ['Data Ayah Nama', 'Nama Ayah'],
        'ayah_tahun_lahir' => ['Data Ayah Tahun Lahir', 'Tahun Lahir Ayah'],
        'ayah_jenjang_pendidikan' => ['Data Ayah Jenjang Pendidikan'],
        'ayah_pekerjaan' => ['Data Ayah Pekerjaan'],
        'ayah_penghasilan' => ['Data Ayah Penghasilan'],
        'ayah_nik' => ['Data Ayah NIK'],
        'ibu_nama' => ['Data Ibu Nama', 'Nama Ibu'],
        'ibu_tahun_lahir' => ['Data Ibu Tahun Lahir'],
        'ibu_jenjang_pendidikan' => ['Data Ibu Jenjang Pendidikan'],
        'ibu_pekerjaan' => ['Data Ibu Pekerjaan'],
        'ibu_penghasilan' => ['Data Ibu Penghasilan'],
        'ibu_nik' => ['Data Ibu NIK'],
        'wali_nama' => ['Data Wali Nama', 'Nama Wali'],
        'wali_tahun_lahir' => ['Data Wali Tahun Lahir'],
        'wali_jenjang_pendidikan' => ['Data Wali Jenjang Pendidikan'],
        'wali_pekerjaan' => ['Data Wali Pekerjaan'],
        'wali_penghasilan' => ['Data Wali Penghasilan'],
        'wali_nik' => ['Data Wali NIK'],
        'rombel' => ['Rombel Saat Ini', 'Rombel'],
        'no_peserta_un' => ['No Peserta Ujian Nasional', 'No Peserta UN'],
        'no_seri_ijazah' => ['No Seri Ijazah'],
        'penerima_kip' => ['Penerima KIP'],
        'nomor_kip' => ['Nomor KIP'],
        'nama_di_kip' => ['Nama di KIP'],
        'nomor_kks' => ['Nomor KKS'],
        'no_reg_akta_lahir' => ['No Registrasi Akta Lahir'],
        'bank' => ['Bank'],
        'no_rekening' => ['Nomor Rekening Bank', 'No Rekening'],
        'rekening_atas_nama' => ['Rekening Atas Nama'],
        'layak_pip' => ['Layak PIP (usulan dari sekolah)', 'Layak PIP'],
        'alasan_layak_pip' => ['Alasan Layak PIP'],
        'kebutuhan_khusus' => ['Kebutuhan Khusus'],
        'sekolah_asal' => ['Sekolah Asal'],
        'anak_ke' => ['Anak ke-berapa', 'Anak ke'],
        'lintang' => ['Lintang'],
        'bujur' => ['Bujur'],
        'no_kk' => ['No KK', 'Nomor KK', 'No Kartu Keluarga'],
        'berat_badan' => ['Berat Badan'],
        'tinggi_badan' => ['Tinggi Badan'],
        'lingkar_kepala' => ['Lingkar Kepala'],
        'jml_saudara' => ['Jml. Saudara Kandung', 'Jumlah Saudara Kandung', 'Jml Saudara'],
        'jarak_rumah_km' => ['Jarak Rumah ke Sekolah (KM)', 'Jarak Rumah ke Sekolah', 'Jarak Rumah'],
    ];

    /** Kolom yang wajib ada agar import dianggap valid. */
    private const REQUIRED = ['nama', 'nisn', 'rombel'];

    public function showForm()
    {
        return view('peserta-aktif.import-excel');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $sheet = DapodikExcel::sheet($request->file('file')->getPathname(), ['Daftar Peserta Didik', 'Peserta Didik'])
            ?? DapodikExcel::load($request->file('file')->getPathname())->getActiveSheet();

        $layout = DapodikExcel::layout($sheet, self::ALIASES);
        $map = DapodikExcel::map($layout['headers'], self::ALIASES);

        $missing = DapodikExcel::missing($map, self::REQUIRED);
        if ($missing) {
            return back()->withErrors([
                'file' => 'Kolom wajib tidak ditemukan: ' . implode(', ', $missing)
                    . '. Kolom terbaca: ' . implode(' | ', array_filter($layout['headers'])),
            ]);
        }

        $rows = $sheet->toArray();
        $validRows = [];
        $errorRows = [];

        for ($i = $layout['dataRow']; $i < count($rows); $i++) {
            $raw = $rows[$i];
            $rowNumber = $i + 1;

            $get = fn (string $key) => isset($map[$key]) ? trim((string) ($raw[$map[$key]] ?? '')) : '';

            $nama = $get('nama');
            $nisn = $get('nisn');
            $rombel = $get('rombel');

            if ($nama === '' && $nisn === '') {
                continue;
            }

            $rowErrors = [];
            if ($nama === '') {
                $rowErrors[] = 'Nama wajib diisi';
            }
            if ($nisn === '') {
                $rowErrors[] = 'NISN wajib diisi';
            }
            if ($rombel === '') {
                $rowErrors[] = 'Rombel wajib diisi';
            }

            $kelas = '';
            $konsentrasi = '';
            if ($rombel !== '') {
                $parts = preg_split('/\s+/', trim($rombel));
                if (count($parts) >= 2) {
                    $kelas = $parts[0];
                    $konsentrasi = $parts[1];
                } else {
                    $rowErrors[] = 'Format rombel tidak valid (contoh: "XII TJKT 3")';
                }
            }

            if ($rowErrors !== []) {
                $errorRows[] = [
                    'row' => $rowNumber,
                    'data' => ['nama' => $nama, 'nisn' => $nisn, 'rombel' => $rombel],
                    'errors' => $rowErrors,
                ];
                continue;
            }

            // semua kolom terpetakan
            $record = [];
            foreach (array_keys(self::ALIASES) as $field) {
                $record[$field] = $get($field);
            }
            $record['kelas'] = $kelas;
            $record['konsentrasi_keahlian'] = $konsentrasi;

            // arsip mentah: SEMUA kolom di sheet, apa pun namanya
            $rawJson = [];
            foreach ($layout['headers'] as $idx => $header) {
                $header = trim((string) $header);
                if ($header === '') {
                    continue;
                }
                $rawJson[$header] = trim((string) ($raw[$idx] ?? ''));
            }

            $validRows[] = ['fields' => $record, 'raw' => $rawJson];
        }

        $tahun = \App\Support\TahunAjaran::normal((string) $request->input('tahun', ''))
            ?? \App\Support\TahunAjaran::berjalan();

        // Tahun menurut tanggal unduh. Bisa beda kalau file lama diunduh sekarang,
        // jadi hanya peringatan yang perlu dikonfirmasi saat menyimpan.
        $tahunFile = \App\Support\FileTahunDetector::tahunAjaranDapodik($request->file('file')->getPathname());

        session()->put('import_preview_peserta_aktif', $validRows);
        session()->put('import_tahun_peserta_aktif', $tahun);
        session()->put('import_tahun_file_peserta_aktif', $tahunFile);

        $columns = array_map(fn ($idx) => $layout['headers'][$idx] ?? '', array_values($map));

        return view('peserta-aktif.import-excel-preview', compact('validRows', 'errorRows', 'columns', 'tahun', 'tahunFile'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview_peserta_aktif');

        if (!$rows || count($rows) === 0) {
            return redirect()->route('peserta-aktif.import-excel.form')
                ->withErrors(['file' => 'Sesi habis. Silakan upload ulang.']);
        }

        $npsn = auth()->user()->npsn;
        $tahun = session()->pull('import_tahun_peserta_aktif') ?? \App\Support\TahunAjaran::berjalan();
        $tahunFile = session()->pull('import_tahun_file_peserta_aktif');

        if ($tahunFile !== null && $tahunFile !== $tahun && ! request()->boolean('konfirmasi_tahun')) {
            return back()->withErrors([
                'konfirmasi_tahun' => "File ini bertanda tahun ajaran {$tahunFile}, sedangkan Anda mengimpor ke {$tahun}. "
                    . 'Centang konfirmasi bila data ini memang untuk tahun ajaran tersebut.',
            ]);
        }
        $now = now();
        $inserted = 0;

        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('peserta_didik_aktif');

        DB::transaction(function () use ($rows, $npsn, $tahun, $now, $columns, &$inserted) {
            $hapus = DB::table('peserta_didik_aktif')
                ->where('npsn', $npsn)
                ->where('tahun_ajaran', $tahun);
            if (\Illuminate\Support\Facades\Schema::hasColumn('peserta_didik_aktif', 'is_dummy')) {
                $hapus->where('is_dummy', 0); // dummy uji tidak ikut terhapus saat impor ulang
            }
            $hapus->delete();

            foreach (array_chunk($rows, 200) as $chunk) {
                $insert = [];

                foreach ($chunk as $row) {
                    $record = ['npsn' => $npsn, 'tahun_ajaran' => $tahun, 'created_at' => $now, 'updated_at' => $now];

                    foreach ($row['fields'] as $field => $value) {
                        if (in_array($field, $columns, true)) {
                            $record[$field] = $value === '' ? null : $value;
                        }
                    }

                    $record['raw_json'] = json_encode($row['raw'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

                    $insert[] = $record;
                }

                DB::table('peserta_didik_aktif')->insert($insert);
                $inserted += count($insert);
            }
        });

        // Setelah siswa masuk, sambungkan baris PKL yang sudah ada ke siswa.
        $link = \App\Support\PklSiswaLinker::sync($npsn);
        $pesanLink = $link['cocok'] > 0 || $link['tanpa_siswa'] > 0
            ? " PKL tersambung: {$link['cocok']} cocok" . ($link['tanpa_siswa'] > 0 ? ", {$link['tanpa_siswa']} tanpa data siswa" : '') . '.'
            : '';

        return redirect()->route('peserta-aktif.index', ['tahun_ajaran' => $tahun])
            ->with('success', "{$inserted} data peserta didik tahun ajaran {$tahun} berhasil diimport (semua kolom tersimpan)." . $pesanLink);
    }
}