<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Membaca penanda tahun dari file yang diunggah, supaya data tahun lain
 * tidak bisa masuk ke tahun ajaran yang salah.
 *
 * File dapodik menulis "Tanggal Unduh: 2026-12-10 17:44:10" di beberapa baris
 * atas setiap sheet. File tracer tidak punya penanda itu, tapi tiap baris
 * memuat "Tahun Lulus" sehingga angkatannya bisa diketahui.
 */
class FileTahunDetector
{
    /** Tanggal unduh (Y-m-d) dari file dapodik, atau null bila tidak ada. */
    public static function tanggalUnduh(string $path): ?string
    {
        DapodikExcel::guard($path);

        try {
            $reader = IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);
            $book = $reader->load($path);
        } catch (\Throwable $e) {
            return null;
        }

        $hasil = null;

        foreach ($book->getSheetNames() as $name) {
            $rows = $book->getSheetByName($name)->toArray(null, false, false, false);

            for ($i = 0; $i < min(10, count($rows)); $i++) {
                foreach ($rows[$i] as $v) {
                    $s = is_scalar($v) ? (string) $v : '';
                    if (preg_match('/Tanggal Unduh\s*:?\s*(\d{4}-\d{2}-\d{2})/i', $s, $m)) {
                        $hasil = $m[1];
                        break 3;
                    }
                }
            }
        }

        $book->disconnectWorksheets();

        return $hasil;
    }

    /** Tahun ajaran yang tercermin dari tanggal unduh file dapodik. */
    public static function tahunAjaranDapodik(string $path): ?string
    {
        $tanggal = self::tanggalUnduh($path);

        return $tanggal ? TahunAjaran::dariTanggal($tanggal) : null;
    }

    /**
     * Daftar tahun lulus di dalam file tracer.
     *
     * @return array<int, string>
     */
    public static function tahunLulusTracer(string $path): array
    {
        DapodikExcel::guard($path);

        try {
            $reader = IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);
            $book = $reader->load($path);
        } catch (\Throwable $e) {
            return [];
        }

        $tahun = [];

        foreach ($book->getSheetNames() as $name) {
            $sheet = $book->getSheetByName($name);
            $rows = $sheet->toArray(null, false, false, false);
            if (count($rows) < 2) {
                continue;
            }

            $header = array_map(fn ($v) => is_scalar($v) ? trim((string) $v) : '', $rows[0]);
            $idx = array_search('Tahun Lulus', $header, true);
            if ($idx === false) {
                continue;
            }

            for ($i = 1; $i < count($rows); $i++) {
                $v = trim((string) ($rows[$i][$idx] ?? ''));
                if (preg_match('/^\d{4}$/', $v)) {
                    $tahun[$v] = true;
                }
            }
        }

        $book->disconnectWorksheets();
        $list = array_keys($tahun);
        sort($list);

        return $list;
    }

    /** Tahun ajaran berjalan untuk pesan ke pengguna. */
    public static function tahunSekarang(): string
    {
        return TahunAjaran::berjalan();
    }
}
