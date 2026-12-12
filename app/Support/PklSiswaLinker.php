<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Sambungkan baris PKL ke data peserta didik.
 *
 * Sheet "Praktek Industri" hanya memuat nama siswa + rombel (tanpa NISN),
 * jadi pencocokan dilakukan lewat nama yang dinormalkan, lalu kelas dan
 * konsentrasi diambil dari data siswa (lebih akurat daripada memotong rombel).
 */
class PklSiswaLinker
{
    public static function norm(?string $value): string
    {
        $s = strtoupper(trim((string) $value));
        $s = preg_replace('/[^A-Z0-9 ]+/', ' ', $s) ?? '';

        return preg_replace('/\s+/', ' ', trim($s)) ?? '';
    }

    /** @return array{cocok:int, tanpa_siswa:int, contoh:array<int,string>} */
    public static function sync(string $npsn): array
    {
        $siswa = [];
        foreach (DB::table('peserta_didik_aktif')
            ->where('npsn', $npsn)
            ->select('id', 'nama', 'nisn', 'kelas', 'konsentrasi_keahlian')
            ->get() as $s) {
            $key = self::norm($s->nama);
            if ($key !== '') {
                $siswa[$key] = $s;
            }
        }

        $cocok = 0;
        $tanpa = 0;
        $contoh = [];

        $pkl = DB::table('peserta_didik_pkl')->where('npsn', $npsn)->get(['id', 'nama_peserta', 'rombel']);

        foreach ($pkl as $p) {
            $key = self::norm($p->nama_peserta);
            $s = $siswa[$key] ?? null;

            if ($s === null) {
                $tanpa++;
                if (count($contoh) < 10) {
                    $contoh[] = $p->nama_peserta;
                }
                DB::table('peserta_didik_pkl')->where('id', $p->id)->update([
                    'nisn' => null,
                    'peserta_didik_id' => null,
                    'updated_at' => now(),
                ]);
                continue;
            }

            $ubah = [
                'nisn' => $s->nisn ?: null,
                'peserta_didik_id' => $s->id,
                'updated_at' => now(),
            ];

            // kelas & konsentrasi resmi dari data siswa
            if (!empty($s->kelas)) {
                $ubah['kelas'] = $s->kelas;
            }
            if (!empty($s->konsentrasi_keahlian)) {
                $ubah['konsentrasi_keahlian'] = $s->konsentrasi_keahlian;
            }

            DB::table('peserta_didik_pkl')->where('id', $p->id)->update($ubah);
            $cocok++;
        }

        return ['cocok' => $cocok, 'tanpa_siswa' => $tanpa, 'contoh' => $contoh];
    }
}
