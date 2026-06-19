<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikAktif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PesertaDidikAktifExcelImportController extends Controller
{
    public function showForm()
    {
        return view('peserta-aktif.import-excel');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $path = $request->file('file')->getPathname();
        $spreadsheet = IOFactory::load($path);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        if (count($rows) < 7) {
            return back()->withErrors(['file' => 'File Excel kosong atau tidak memiliki data siswa.']);
        }

        $npsn = auth()->user()->npsn;
        $validRows = [];
        $errorRows = [];

        for ($i = 6; $i < count($rows); $i++) {
            $row = $rows[$i];
            $rowNumber = $i + 1;

            $no = trim($row[0] ?? '');
            $nama = trim($row[1] ?? '');
            $nipd = trim($row[2] ?? '');
            $jk = trim($row[3] ?? '');
            $nisn = trim($row[4] ?? '');
            $tempat_lahir = trim($row[5] ?? '');
            $tanggal_lahir = trim($row[6] ?? '');
            $nik = trim($row[7] ?? '');
            $agama = trim($row[8] ?? '');
            $alamat = trim($row[9] ?? '');
            $rt = trim($row[10] ?? '');
            $rw = trim($row[11] ?? '');
            $dusun = trim($row[12] ?? '');
            $kelurahan = trim($row[13] ?? '');
            $kecamatan = trim($row[14] ?? '');
            $kode_pos = trim($row[15] ?? '');
            $jenis_tinggal = trim($row[16] ?? '');
            $alat_transportasi = trim($row[17] ?? '');
            $telepon = trim($row[18] ?? '');
            $hp = trim($row[19] ?? '');
            $email = trim($row[20] ?? '');
            $skhun = trim($row[21] ?? '');
            $penerima_kps = trim($row[22] ?? '');
            $no_kps = trim($row[23] ?? '');
            $ayah_nama = trim($row[24] ?? '');
            $ayah_tahun_lahir = trim($row[25] ?? '');
            $ayah_jenjang_pendidikan = trim($row[26] ?? '');
            $ayah_pekerjaan = trim($row[27] ?? '');
            $ayah_penghasilan = trim($row[28] ?? '');
            $ayah_nik = trim($row[29] ?? '');
            $ibu_nama = trim($row[30] ?? '');
            $ibu_tahun_lahir = trim($row[31] ?? '');
            $ibu_jenjang_pendidikan = trim($row[32] ?? '');
            $ibu_pekerjaan = trim($row[33] ?? '');
            $ibu_penghasilan = trim($row[34] ?? '');
            $ibu_nik = trim($row[35] ?? '');
            $wali_nama = trim($row[36] ?? '');
            $wali_tahun_lahir = trim($row[37] ?? '');
            $wali_jenjang_pendidikan = trim($row[38] ?? '');
            $wali_pekerjaan = trim($row[39] ?? '');
            $wali_penghasilan = trim($row[40] ?? '');
            $wali_nik = trim($row[41] ?? '');
            $rombel = trim($row[42] ?? '');
            $no_peserta_un = trim($row[43] ?? '');
            $no_seri_ijazah = trim($row[44] ?? '');
            $penerima_kip = trim($row[45] ?? '');
            $nomor_kip = trim($row[46] ?? '');
            $nama_di_kip = trim($row[47] ?? '');
            $nomor_kks = trim($row[48] ?? '');
            $no_reg_akta_lahir = trim($row[49] ?? '');
            $bank = trim($row[50] ?? '');
            $no_rekening = trim($row[51] ?? '');
            $rekening_atas_nama = trim($row[52] ?? '');

            if (empty($nama) && empty($nisn)) {
                continue;
            }

            $rowErrors = [];

            if (empty($nama)) {
                $rowErrors[] = 'Nama wajib diisi';
            }

            if (empty($nisn)) {
                $rowErrors[] = 'NISN wajib diisi';
            }

            if (empty($rombel)) {
                $rowErrors[] = 'Rombel wajib diisi';
            }

            $kelas = '';
            $kompetensi = '';

            if (!empty($rombel)) {
                $parts = explode(' ', trim($rombel));
                if (count($parts) >= 2) {
                    $kelas = $parts[0];
                    $kompetensi = $parts[1];
                } else {
                    $rowErrors[] = 'Format rombel tidak valid (contoh: "XII TJKT 3")';
                }
            }

            if (!empty($rowErrors)) {
                $errorRows[] = [
                    'row' => $rowNumber,
                    'data' => [
                        'no' => $no,
                        'nama' => $nama,
                        'nisn' => $nisn,
                        'rombel' => $rombel,
                    ],
                    'errors' => $rowErrors,
                ];
            } else {
                $validRows[] = [
                    'no' => $no,
                    'nama' => $nama,
                    'nisn' => $nisn,
                    'nipd' => $nipd,
                    'jk' => $jk,
                    'tempat_lahir' => $tempat_lahir,
                    'tanggal_lahir' => $tanggal_lahir,
                    'nik' => $nik,
                    'agama' => $agama,
                    'alamat' => $alamat,
                    'rt' => $rt,
                    'rw' => $rw,
                    'dusun' => $dusun,
                    'kelurahan' => $kelurahan,
                    'kecamatan' => $kecamatan,
                    'kode_pos' => $kode_pos,
                    'jenis_tinggal' => $jenis_tinggal,
                    'alat_transportasi' => $alat_transportasi,
                    'telepon' => $telepon,
                    'hp' => $hp,
                    'email' => $email,
                    'skhun' => $skhun,
                    'penerima_kps' => $penerima_kps,
                    'no_kps' => $no_kps,
                    'ayah_nama' => $ayah_nama,
                    'ayah_tahun_lahir' => $ayah_tahun_lahir,
                    'ayah_jenjang_pendidikan' => $ayah_jenjang_pendidikan,
                    'ayah_pekerjaan' => $ayah_pekerjaan,
                    'ayah_penghasilan' => $ayah_penghasilan,
                    'ayah_nik' => $ayah_nik,
                    'ibu_nama' => $ibu_nama,
                    'ibu_tahun_lahir' => $ibu_tahun_lahir,
                    'ibu_jenjang_pendidikan' => $ibu_jenjang_pendidikan,
                    'ibu_pekerjaan' => $ibu_pekerjaan,
                    'ibu_penghasilan' => $ibu_penghasilan,
                    'ibu_nik' => $ibu_nik,
                    'wali_nama' => $wali_nama,
                    'wali_tahun_lahir' => $wali_tahun_lahir,
                    'wali_jenjang_pendidikan' => $wali_jenjang_pendidikan,
                    'wali_pekerjaan' => $wali_pekerjaan,
                    'wali_penghasilan' => $wali_penghasilan,
                    'wali_nik' => $wali_nik,
                    'no_peserta_un' => $no_peserta_un,
                    'no_seri_ijazah' => $no_seri_ijazah,
                    'penerima_kip' => $penerima_kip,
                    'nomor_kip' => $nomor_kip,
                    'nama_di_kip' => $nama_di_kip,
                    'nomor_kks' => $nomor_kks,
                    'no_reg_akta_lahir' => $no_reg_akta_lahir,
                    'bank' => $bank,
                    'no_rekening' => $no_rekening,
                    'rekening_atas_nama' => $rekening_atas_nama,
                    'konsentrasi_keahlian' => $kompetensi,
                    'kelas' => $kelas,
                    'rombel' => $rombel,
                ];
            }
        }

        session()->put('import_preview_peserta_aktif', $validRows);

        return view('peserta-aktif.import-excel-preview', compact('validRows', 'errorRows'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview_peserta_aktif');

        if (!$rows || count($rows) === 0) {
            return redirect()->route('peserta-aktif.import-excel.form')
                ->withErrors(['file' => 'Sesi habis. Silakan upload ulang.']);
        }

        $npsn = auth()->user()->npsn;
        $now = now();
        $inserted = 0;

        DB::table('peserta_didik_aktif')
            ->where('npsn', $npsn)
            ->delete();

        $chunks = array_chunk($rows, 100);
        foreach ($chunks as $chunk) {
            $insert = [];
            foreach ($chunk as $row) {
                $insert[] = [
                    'npsn' => $npsn,
                    'nisn' => $row['nisn'],
                    'nipd' => $row['nipd'] ?: null,
                    'nama' => $row['nama'],
                    'jk' => $row['jk'] ?: null,
                    'tempat_lahir' => $row['tempat_lahir'] ?: null,
                    'tanggal_lahir' => !empty($row['tanggal_lahir']) ? $row['tanggal_lahir'] : null,
                    'nik' => $row['nik'] ?: null,
                    'agama' => $row['agama'] ?: null,
                    'alamat' => $row['alamat'] ?: null,
                    'rt' => $row['rt'] ?: null,
                    'rw' => $row['rw'] ?: null,
                    'dusun' => $row['dusun'] ?: null,
                    'kelurahan' => $row['kelurahan'] ?: null,
                    'kecamatan' => $row['kecamatan'] ?: null,
                    'kode_pos' => $row['kode_pos'] ?: null,
                    'jenis_tinggal' => $row['jenis_tinggal'] ?: null,
                    'alat_transportasi' => $row['alat_transportasi'] ?: null,
                    'telepon' => $row['telepon'] ?: null,
                    'hp' => $row['hp'] ?: null,
                    'email' => $row['email'] ?: null,
                    'skhun' => $row['skhun'] ?: null,
                    'penerima_kps' => $row['penerima_kps'] ?: null,
                    'no_kps' => $row['no_kps'] ?: null,
                    'ayah_nama' => $row['ayah_nama'] ?: null,
                    'ayah_tahun_lahir' => $row['ayah_tahun_lahir'] ?: null,
                    'ayah_jenjang_pendidikan' => $row['ayah_jenjang_pendidikan'] ?: null,
                    'ayah_pekerjaan' => $row['ayah_pekerjaan'] ?: null,
                    'ayah_penghasilan' => $row['ayah_penghasilan'] ?: null,
                    'ayah_nik' => $row['ayah_nik'] ?: null,
                    'ibu_nama' => $row['ibu_nama'] ?: null,
                    'ibu_tahun_lahir' => $row['ibu_tahun_lahir'] ?: null,
                    'ibu_jenjang_pendidikan' => $row['ibu_jenjang_pendidikan'] ?: null,
                    'ibu_pekerjaan' => $row['ibu_pekerjaan'] ?: null,
                    'ibu_penghasilan' => $row['ibu_penghasilan'] ?: null,
                    'ibu_nik' => $row['ibu_nik'] ?: null,
                    'wali_nama' => $row['wali_nama'] ?: null,
                    'wali_tahun_lahir' => $row['wali_tahun_lahir'] ?: null,
                    'wali_jenjang_pendidikan' => $row['wali_jenjang_pendidikan'] ?: null,
                    'wali_pekerjaan' => $row['wali_pekerjaan'] ?: null,
                    'wali_penghasilan' => $row['wali_penghasilan'] ?: null,
                    'wali_nik' => $row['wali_nik'] ?: null,
                    'no_peserta_un' => $row['no_peserta_un'] ?: null,
                    'no_seri_ijazah' => $row['no_seri_ijazah'] ?: null,
                    'penerima_kip' => $row['penerima_kip'] ?: null,
                    'nomor_kip' => $row['nomor_kip'] ?: null,
                    'nama_di_kip' => $row['nama_di_kip'] ?: null,
                    'nomor_kks' => $row['nomor_kks'] ?: null,
                    'no_reg_akta_lahir' => $row['no_reg_akta_lahir'] ?: null,
                    'bank' => $row['bank'] ?: null,
                    'no_rekening' => $row['no_rekening'] ?: null,
                    'rekening_atas_nama' => $row['rekening_atas_nama'] ?: null,
                    'konsentrasi_keahlian' => $row['konsentrasi_keahlian'],
                    'kelas' => $row['kelas'],
                    'rombel' => $row['rombel'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('peserta_didik_aktif')->insert($insert);
            $inserted += count($insert);
        }

        return redirect()->route('peserta-aktif.index')
            ->with('success', "{$inserted} data peserta didik aktif berhasil diimport.");
    }
}
