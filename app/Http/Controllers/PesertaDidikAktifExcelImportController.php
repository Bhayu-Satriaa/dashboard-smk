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

        $npsnAuth = auth()->user()->npsn;
        $hashFile = \App\Support\RiwayatUpload::hashFile($request->file('file')->getPathname());
        if ($prev = \App\Support\RiwayatUpload::hashSama($npsnAuth, $hashFile)) {
            \App\Support\RiwayatUpload::catat($npsnAuth, 'peserta_didik', [
                'nama_file' => $request->file('file')->getClientOriginalName(),
                'hash_file' => $hashFile,
                'tahun_ajaran' => \App\Support\TahunAjaran::normal((string) $request->input('tahun', '')) ?? \App\Support\TahunAjaran::berjalan(),
                'status' => 'duplikat',
                'catatan' => 'Cut off: file identik dengan unggahan #' . $prev->id,
            ]);

            return back()->withErrors([
                'file' => 'Cut off: file ini identik dengan unggahan sebelumnya (' . $prev->nama_file . ', '
                    . \Illuminate\Support\Carbon::parse($prev->created_at)->format('d/m/Y H:i') . '). Data tidak diproses.',
            ]);
        }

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
        session()->put('import_hash_peserta_aktif', $hashFile);
        session()->put('import_nama_peserta_aktif', $request->file('file')->getClientOriginalName());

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
        $hashFile = session()->pull('import_hash_peserta_aktif');
        $namaFile = session()->pull('import_nama_peserta_aktif');

        if ($tahunFile !== null && $tahunFile !== $tahun && ! request()->boolean('konfirmasi_tahun')) {
            return back()->withErrors([
                'konfirmasi_tahun' => "File ini bertanda tahun ajaran {$tahunFile}, sedangkan Anda mengimpor ke {$tahun}. "
                    . 'Centang konfirmasi bila data ini memang untuk tahun ajaran tersebut.',
            ]);
        }

        if ($hashFile && ($prev = \App\Support\RiwayatUpload::hashSama($npsn, $hashFile))) {
            return back()->withErrors([
                'file' => 'Cut off: file ini identik dengan unggahan #' . $prev->id . '. Data tidak diproses agar tidak duplikat.',
            ]);
        }

        $now = now();
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('peserta_didik_aktif');

        // Bentuk record baru
        $records = [];
        foreach ($rows as $row) {
            $record = ['npsn' => $npsn, 'tahun_ajaran' => $tahun];
            foreach ($row['fields'] as $field => $value) {
                if (in_array($field, $columns, true)) {
                    $record[$field] = $value === '' ? null : $value;
                }
            }
            $record['raw_json'] = json_encode($row['raw'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $records[] = $record;
        }

        // Cut off: bandingkan dengan baris lama tahun yang sama (identik -> skip)
        $existing = DB::table('peserta_didik_aktif')
            ->where('npsn', $npsn)->where('tahun_ajaran', $tahun)
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('peserta_didik_aktif', 'is_dummy'), fn ($q) => $q->where('is_dummy', 0))
            ->get()->map(fn ($r) => (array) $r)->all();

        $fieldKeys = [];
        foreach ($records as $rec) {
            foreach (array_keys($rec) as $k) {
                $fieldKeys[$k] = true;
            }
        }
        $fieldKeys = array_keys($fieldKeys);

        $existingByNisn = [];
        foreach ($existing as $ex) {
            $existingByNisn[(string) ($ex['nisn'] ?? '')][] = $ex;
        }

        $hapusIds = [];
        $untukInsert = [];
        $duplikat = 0;
        $incomingNisn = [];
        foreach ($records as $rec) {
            $key = (string) ($rec['nisn'] ?? '');
            $incomingNisn[$key] = true;
            $sigBaru = \App\Support\RiwayatUpload::signature($rec, $fieldKeys);
            $adaIdentik = false;
            if (isset($existingByNisn[$key])) {
                foreach ($existingByNisn[$key] as $ex) {
                    if (\App\Support\RiwayatUpload::signature($ex, $fieldKeys) === $sigBaru) {
                        $adaIdentik = true;
                        break;
                    }
                }
                if ($adaIdentik) {
                    $duplikat++;
                    continue; // identik: data lama dipertahankan
                }
                foreach ($existingByNisn[$key] as $ex) {
                    if (isset($ex['id'])) $hapusIds[] = $ex['id'];
                }
            }
            $untukInsert[] = $rec;
        }
        foreach ($existingByNisn as $key => $list) {
            if (!isset($incomingNisn[$key])) {
                foreach ($list as $ex) {
                    if (isset($ex['id'])) $hapusIds[] = $ex['id'];
                }
            }
        }

        $riwayatId = \App\Support\RiwayatUpload::catat($npsn, 'peserta_didik', [
            'nama_file' => $namaFile,
            'hash_file' => $hashFile,
            'tahun_ajaran' => $tahun,
            'jumlah_baris' => 0,
            'jumlah_duplikat' => $duplikat,
            'status' => 'berhasil',
        ]);

        if (count($records) > 0 && $duplikat === count($records)) {
            \Illuminate\Support\Facades\DB::table('riwayat_upload')->where('id', $riwayatId)->update([
                'status' => 'duplikat',
                'jumlah_baris' => 0,
                'catatan' => 'Cut off: semua ' . $duplikat . ' baris identik dengan data lama tahun ' . $tahun,
                'updated_at' => now(),
            ]);

            return back()->withErrors([
                'file' => 'Cut off: semua ' . $duplikat . ' baris data identik dengan data lama tahun ajaran ' . $tahun . '. Tidak ada data yang disimpan.',
            ]);
        }

        $inserted = 0;
        DB::transaction(function () use ($hapusIds, $untukInsert, $npsn, $tahun, $now, $columns, $riwayatId, &$inserted) {
            foreach (array_chunk($hapusIds, 500) as $ids) {
                DB::table('peserta_didik_aktif')->whereIn('id', $ids)->delete();
            }
            foreach (array_chunk($untukInsert, 200) as $chunk) {
                $insert = [];
                foreach ($chunk as $record) {
                    $record['upload_batch_id'] = $riwayatId;
                    $record['created_at'] = $now;
                    $record['updated_at'] = $now;
                    $insert[] = $record;
                }
                DB::table('peserta_didik_aktif')->insert($insert);
                $inserted += count($insert);
            }
        });

        \Illuminate\Support\Facades\DB::table('riwayat_upload')->where('id', $riwayatId)->update([
            'jumlah_baris' => $inserted,
            'jumlah_duplikat' => $duplikat,
            'jumlah_dilewati' => $duplikat,
            'status' => $duplikat > 0 ? 'sebagian' : 'berhasil',
            'catatan' => $duplikat > 0 ? $duplikat . ' baris identik dilewati (cut off)' : null,
            'updated_at' => now(),
        ]);

        // Setelah siswa masuk, sambungkan baris PKL yang sudah ada ke siswa.
        $link = \App\Support\PklSiswaLinker::sync($npsn);
        $pesanLink = $link['cocok'] > 0 || $link['tanpa_siswa'] > 0
            ? " PKL tersambung: {$link['cocok']} cocok" . ($link['tanpa_siswa'] > 0 ? ", {$link['tanpa_siswa']} tanpa data siswa" : '') . '.'
            : '';

        if ($duplikat > 0) {
            session()->flash('warning', "Cut off: {$duplikat} baris identik dengan data lama dilewati.");
        }

        return redirect()->route('peserta-aktif.index', ['tahun_ajaran' => $tahun])
            ->with('success', "{$inserted} data peserta didik tahun ajaran {$tahun} berhasil diimport (semua kolom tersimpan)." . $pesanLink);
    }
}