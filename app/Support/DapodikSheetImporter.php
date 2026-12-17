<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mesin impor sheet dapodik berbasis DapodikSheetRegistry.
 *
 * - Kolom dicari lewat NAMA header, bukan posisi.
 * - Semua kolom mentah disimpan di raw_json.
 * - Impor bersifat ganti: data lama sekolah itu dihapus, lalu diisi yang baru.
 */
class DapodikSheetImporter
{
    /** @return array{sheet:string, matched:int, headers:array<int,string>, rows:array<int,array>, errors:array<int,array>, raw:int} */
    public static function read(string $path, string $slug): array
    {
        $def = DapodikSheetRegistry::get($slug);
        if ($def === null) {
            throw new \InvalidArgumentException("Modul impor tidak dikenal: {$slug}");
        }

        $sheet = DapodikExcel::sheet($path, $def['sheet']);
        if ($sheet === null) {
            throw new \RuntimeException(
                'Sheet "' . $def['sheet'][0] . '" tidak ditemukan. Sheet yang ada: '
                . implode(', ', DapodikExcel::sheetTitles($path))
            );
        }

        if (($def['mode'] ?? '') === 'kv') {
            return self::readKv($sheet, $def);
        }

        if (($def['mode'] ?? '') === 'statistik') {
            return self::readStatistik($sheet, $def);
        }

        $layout = DapodikExcel::layout($sheet, $def['fields']);
        if ($layout['matched'] === 0) {
            throw new \RuntimeException(
                'Header sheet "' . $sheet->getTitle() . '" tidak dikenali. Butuh kolom seperti: '
                . implode(', ', array_slice($def['fields'][$def['required'][0] ?? array_key_first($def['fields'])], 0, 3))
            );
        }

        $map = DapodikExcel::map($layout['headers'], $def['fields']);
        $all = $sheet->toArray(null, false, false, false);

        $columns = array_flip(Schema::getColumnListing($def['table']));
        $rows = [];
        $errors = [];
        $carry = [];

        for ($i = $layout['dataRow']; $i < count($all); $i++) {
            $line = $all[$i] ?? [];
            $filled = array_filter($line, fn ($v) => is_scalar($v) && trim((string) $v) !== '');
            if ($filled === []) {
                continue;
            }

            $row = [];
            foreach ($map as $field => $index) {
                if (isset($columns[$field])) {
                    $row[$field] = self::cell($line[$index] ?? null);
                }
            }

            // Sel gabungan dapodik: nilai hanya muncul di baris pertama, baris
            // berikutnya kosong. Isi turun agar tidak dianggap baris rusak.
            foreach ($def['fill_down'] ?? [] as $field) {
                if (!empty($row[$field])) {
                    $carry[$field] = $row[$field];
                } elseif (isset($carry[$field]) && isset($columns[$field])) {
                    $row[$field] = $carry[$field];
                }
            }

            if (!empty($def['derive'])) {
                foreach (($def['derive'])($row) as $k => $v) {
                    if (isset($columns[$k])) {
                        $row[$k] = $v;
                    }
                }
            }

            $missing = [];
            foreach ($def['required'] as $req) {
                if (empty($row[$req])) {
                    $missing[] = $req;
                }
            }

            $raw = [];
            foreach ($layout['headers'] as $idx => $name) {
                $name = trim((string) $name);
                if ($name === '') {
                    continue;
                }
                $val = self::cell($line[$idx] ?? null);
                if ($val !== null && $val !== '') {
                    $raw[$name] = $val;
                }
            }
            $row['raw_json'] = $raw === [] ? null : json_encode($raw, JSON_UNESCAPED_UNICODE);

            if ($missing !== []) {
                if (count($errors) < 200) {
                    $errors[] = ['line' => $i + 1, 'missing' => $missing, 'preview' => $raw];
                }
                continue;
            }

            $rows[] = $row;
        }

        return [
            'sheet' => $sheet->getTitle(),
            'matched' => count($map),
            'headers' => $layout['headers'],
            'rows' => $rows,
            'errors' => $errors,
            'raw' => count($layout['headers']),
        ];
    }

    /**
     * Simpan hasil baca: hapus data lama sekolah pada tahun ajaran yang sama,
     * lalu isi yang baru. Tahun ajaran lain tidak disentuh.
     */
    public static function replace(string $slug, string $npsn, string $tahun, array $rows): int
    {
        $def = DapodikSheetRegistry::get($slug);
        $table = $def['table'];
        $pakaiTahun = Schema::hasColumn($table, 'tahun_ajaran');

        return DB::transaction(function () use ($table, $npsn, $tahun, $rows, $pakaiTahun) {
            $q = DB::table($table)->where('npsn', $npsn);
            if ($pakaiTahun) {
                $q->where('tahun_ajaran', $tahun);
            }
            // Data dummy (seed uji skala) dipisah: tidak ikut terhapus oleh impor excel asli.
            if (Schema::hasColumn($table, 'is_dummy')) {
                $q->where('is_dummy', 0);
            }
            $q->delete();

            $now = now();
            foreach (array_chunk($rows, 200) as $chunk) {
                DB::table($table)->insert(array_map(function ($r) use ($npsn, $tahun, $now, $pakaiTahun) {
                    $r += ['npsn' => $npsn, 'created_at' => $now, 'updated_at' => $now];
                    if ($pakaiTahun) {
                        $r['tahun_ajaran'] = $tahun;
                    }

                    return $r;
                }, $chunk));
            }

            return count($rows);
        });
    }

    public static function import(string $path, string $slug, string $npsn, string $tahun): array
    {
        $read = self::read($path, $slug);
        $read['saved'] = self::replace($slug, $npsn, $tahun, $read['rows']);
        unset($read['rows']);

        return $read;
    }

    /** Sheet profil sekolah berbentuk label : nilai (bukan tabel). */
    private static function readKv($sheet, array $def): array
    {
        $all = $sheet->toArray(null, false, false, false);
        $rows = [];
        $kelompok = null;
        $urutan = 0;

        foreach ($all as $line) {
            $cells = array_values(array_filter(array_map(
                fn ($v) => is_scalar($v) ? trim((string) $v) : '',
                $line
            ), fn ($v) => $v !== ''));

            if ($cells === []) {
                continue;
            }

            // Judul bagian: "1. Identitas Sekolah"
            if (count($cells) === 1 && preg_match('/^\d+\.\s*(.+)$/', $cells[0], $m)) {
                $kelompok = $m[1];
                continue;
            }

            $colon = array_search(':', $cells, true);
            if ($colon !== false && $colon >= 1 && isset($cells[$colon + 1])) {
                $label = $cells[$colon - 1];
                $nilai = implode(' ', array_slice($cells, $colon + 1));
            } elseif (count($cells) >= 2) {
                $label = $cells[0];
                $nilai = implode(' ', array_slice($cells, 1));
            } else {
                continue;
            }

            if (preg_match('/^no$/i', $label) || $label === '') {
                continue;
            }

            $rows[] = [
                'label' => $label,
                'nilai' => $nilai,
                'kelompok' => $kelompok,
                'urutan' => $urutan++,
                'raw_json' => json_encode(['kolom' => $cells], JSON_UNESCAPED_UNICODE),
            ];
        }

        return [
            'sheet' => $sheet->getTitle(),
            'matched' => count($rows),
            'headers' => [],
            'rows' => $rows,
            'errors' => [],
            'raw' => count($rows),
        ];
    }

    /**
     * Sheet "Peserta Didik" dapodik berupa tabel silang beberapa blok
     * (jenis kelamin, usia, agama, penghasilan ortu, tingkat). Posisi kolom
     * tiap blok tetap, jadi dibaca per rentang kolom setelah judul ditemukan.
     */
    private static function readStatistik($sheet, array $def): array
    {
        $rows = $sheet->toArray(null, false, false, false);
        $text = fn ($r, $c) => is_scalar($rows[$r][$c] ?? null) ? trim((string) $rows[$r][$c]) : '';
        $num = function ($r, $c) use ($text) {
            $v = $text($r, $c);

            return is_numeric(str_replace(['.', ','], ['', '.'], $v)) ? (int) round((float) str_replace(['.', ','], ['', '.'], $v)) : null;
        };

        // cari baris judul tiap blok
        $title = [];
        foreach ($rows as $i => $r) {
            foreach ($r as $v) {
                $s = is_scalar($v) ? trim((string) $v) : '';
                if (preg_match('/^([1-5])\.\s+(.+)$/', $s, $m)) {
                    $title[(int) $m[1]] = ['row' => $i, 'text' => $m[2]];
                }
            }
        }

        $out = [];
        $urut = 0;

        // Blok 1 (jenis kelamin): nilai di baris setelah header L/P/Total, kolom 0..2
        if (isset($title[1])) {
            $r = $title[1]['row'];
            // cari baris yang memuat angka
            for ($i = $r; $i < $r + 4; $i++) {
                if ($num($i, 0) !== null && $num($i, 2) !== null) {
                    $out[] = self::statRow('Jenis kelamin', 'Laki-laki', $num($i, 0), null, $num($i, 0), $urut++);
                    $out[] = self::statRow('Jenis kelamin', 'Perempuan', null, $num($i, 1), $num($i, 1), $urut++);
                    $out[] = self::statRow('Jenis kelamin', 'Total', $num($i, 0), $num($i, 1), $num($i, 2), $urut++);
                    break;
                }
            }
        }

        // Blok 2 (usia) dan 3 (agama): label kolom 0, L=1, P=2, Total=3
        foreach ([2 => 'Usia', 3 => 'Agama'] as $blok => $nama) {
            if (!isset($title[$blok])) {
                continue;
            }
            $start = $title[$blok]['row'] + 2; // lewati baris judul + header
            for ($i = $start; $i < min($start + 14, count($rows)); $i++) {
                $label = $text($i, 0);
                if ($label === '' || $num($i, 1) === null) {
                    continue;
                }
                $out[] = self::statRow($nama, $label, $num($i, 1), $num($i, 2), $num($i, 3), $urut++);
                if (strcasecmp($label, 'Total') === 0) {
                    break;
                }
            }
        }

        // Blok 4 (penghasilan): label kolom 5, L=7, P=8, Total=9
        if (isset($title[4])) {
            $start = $title[4]['row'] + 2;
            for ($i = $start; $i < min($start + 14, count($rows)); $i++) {
                $label = $text($i, 5);
                if ($label === '' || $num($i, 7) === null) {
                    continue;
                }
                $out[] = self::statRow('Penghasilan orang tua', $label, $num($i, 7), $num($i, 8), null, $urut++);
                if (strcasecmp($label, 'Total') === 0) {
                    break;
                }
            }
        }

        // Blok 5 (tingkat): label kolom 11, L=12, P=13, Total=14
        if (isset($title[5])) {
            $start = $title[5]['row'] + 2;
            for ($i = $start; $i < min($start + 10, count($rows)); $i++) {
                $label = $text($i, 11);
                if ($label === '' || $num($i, 12) === null) {
                    continue;
                }
                $out[] = self::statRow('Tingkat pendidikan', $label, $num($i, 12), $num($i, 13), $num($i, 14), $urut++);
                if (strcasecmp($label, 'Total') === 0) {
                    break;
                }
            }
        }

        return [
            'sheet' => $sheet->getTitle(),
            'matched' => count($out),
            'headers' => [],
            'rows' => $out,
            'errors' => [],
            'raw' => count($out),
        ];
    }

    private static function statRow(string $kelompok, string $label, ?int $l, ?int $p, ?int $total, int $urutan): array
    {
        if ($total === null && ($l !== null || $p !== null)) {
            $total = (int) $l + (int) $p;
        }

        return [
            'kelompok' => $kelompok,
            'label' => $label,
            'l' => $l,
            'p' => $p,
            'total' => $total,
            'urutan' => $urutan,
        ];
    }

    private static function cell($value): ?string
    {
        if ($value === null) {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        $s = trim((string) $value);

        return $s === '' ? null : $s;
    }
}
