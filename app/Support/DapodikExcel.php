<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Pembaca sheet ekspor Dapodik yang tahan beda versi.
 * Kolom dicari lewat NAMA header, bukan posisi tetap.
 */
class DapodikExcel
{
    /** Cari sheet berdasarkan beberapa kemungkinan nama (tidak peka huruf besar/spasi). */
    public static function sheet(string $path, array $names): ?Worksheet
    {
        $titles = self::sheetTitles($path);
        $wanted = array_map(fn ($n) => self::norm($n), $names);

        $match = null;
        foreach ($titles as $title) {
            if (in_array(self::norm($title), $wanted, true)) {
                $match = $title;
                break;
            }
        }

        if ($match === null) {
            foreach ($titles as $title) {
                $t = self::norm($title);
                foreach ($wanted as $w) {
                    if ($w !== '' && (str_contains($t, $w) || str_contains($w, $t))) {
                        $match = $title;
                        break 2;
                    }
                }
            }
        }

        if ($match === null) {
            return null;
        }

        return self::load($path, [$match])->getSheetByName($match);
    }

    /**
     * Muat file tanpa styling/gambar dan hanya sheet yang dibutuhkan.
     * Ekspor dapodik 800+ baris x 66 kolom butuh >128 MB bila dimuat penuh.
     */
    public static function load(string $path, ?array $onlySheets = null): \PhpOffice\PhpSpreadsheet\Spreadsheet
    {
        self::guard($path, $onlySheets);

        $limit = ini_get('memory_limit');
        if ($limit !== '-1' && self::toBytes($limit) < 536870912) {
            ini_set('memory_limit', '512M');
        }

        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        if ($onlySheets !== null) {
            $reader->setLoadSheetsOnly($onlySheets);
        }

        return $reader->load($path);
    }

    /** Batasi ukuran workbook sebelum dimuat (cegah zip bomb / memory exhaustion). */
    public static function guard(string $path, ?array $onlySheets = null): void
    {
        if (is_file($path) && filesize($path) > 25 * 1024 * 1024) {
            throw ValidationException::withMessages(['file' => 'File Excel terlalu besar (maks 25 MB).']);
        }

        $reader = IOFactory::createReaderForFile($path);
        if (! method_exists($reader, 'listWorksheetInfo')) {
            return;
        }

        try {
            $infos = $reader->listWorksheetInfo($path);
        } catch (\Throwable) {
            return;
        }

        foreach ($infos as $info) {
            if ($onlySheets !== null && ! in_array($info['worksheetName'] ?? '', $onlySheets, true)) {
                continue;
            }
            $rows = (int) ($info['totalRows'] ?? 0);
            $cols = (int) ($info['totalColumns'] ?? 0);
            if ($rows > 30000 || $cols > 150) {
                throw ValidationException::withMessages(['file' => 'File Excel terlalu besar (maks 30.000 baris x 150 kolom).']);
            }
        }
    }

    private static function toBytes(string $value): int
    {
        $value = trim($value);
        $unit = strtolower(substr($value, -1));
        $num = (int) $value;

        return match ($unit) {
            'g' => $num * 1024 ** 3,
            'm' => $num * 1024 ** 2,
            'k' => $num * 1024,
            default => $num,
        };
    }

    public static function sheetTitles(string $path): array
    {
        $reader = IOFactory::createReaderForFile($path);
        $names = $reader->listWorksheetNames($path);

        return is_array($names) ? $names : [];
    }

    /**
     * Deteksi baris header dengan mencocokkan NAMA kolom terhadap daftar alias.
     * Mendukung header dua tingkat (mis. "Data Ayah" + "Nama").
     *
     * @param  array<string, array<int, string>>  $aliases
     * @return array{headerRow:int, dataRow:int, headers:array<int,string>, matched:int}
     */
    public static function layout(Worksheet $sheet, array $aliases, int $searchRows = 20, int $minMatch = 3): array
    {
        $highestCol = $sheet->getHighestDataColumn();
        $ambil = max(1, min($searchRows + 2, $sheet->getHighestDataRow()));
        $rows = $sheet->rangeToArray('A1:' . $highestCol . $ambil, null, false, true, false);
        $limit = min($searchRows, count($rows));

        $best = ['score' => 0, 'row' => 0, 'headers' => [], 'sub' => false];

        for ($i = 0; $i < $limit; $i++) {
            $parent = $rows[$i] ?? [];

            // kandidat 1: header satu tingkat
            $candidates = [['headers' => self::effectiveHeaders($parent, null), 'sub' => false]];

            // kandidat 2: header dua tingkat (baris berikut = sub-header)
            $next = $rows[$i + 1] ?? null;
            if ($next && self::looksLikeSubHeader($next)) {
                $candidates[] = ['headers' => self::effectiveHeaders($parent, $next), 'sub' => true];
            }

            foreach ($candidates as $cand) {
                $matched = count(self::map($cand['headers'], $aliases));
                if ($matched > $best['score']) {
                    $best = [
                        'score' => $matched,
                        'row' => $i,
                        'headers' => $cand['headers'],
                        'sub' => $cand['sub'],
                    ];
                }
            }
        }

        if ($best['score'] < $minMatch) {
            return ['headerRow' => 0, 'dataRow' => 1, 'headers' => [], 'matched' => 0];
        }

        return [
            'headerRow' => $best['row'],
            'dataRow' => $best['row'] + ($best['sub'] ? 2 : 1),
            'headers' => $best['headers'],
            'matched' => $best['score'],
        ];
    }

    /** Baris berikut dianggap sub-header bila berisi teks dan bukan deret data. */
    private static function looksLikeSubHeader(array $row): bool
    {
        $filled = 0;
        $firstText = null;

        foreach ($row as $cell) {
            if (is_string($cell) && trim($cell) !== '') {
                $filled++;
                $firstText ??= trim($cell);
            }
        }

        return $filled >= 2 && $firstText !== null && !is_numeric($firstText);
    }

    /**
     * Gabungkan header 2 tingkat (mis. "Data Ayah" + "Nama") menjadi "Data Ayah Nama".
     * Sel kosong mewarisi header induk di kiri.
     */
    public static function effectiveHeaders(array $parent, ?array $sub = null): array
    {
        $headers = [];
        $carry = '';

        $width = max(count($parent), $sub ? count($sub) : 0);
        for ($i = 0; $i < $width; $i++) {
            $p = trim((string) ($parent[$i] ?? ''));
            if ($p !== '') {
                $carry = $p;
            }
            $s = $sub ? trim((string) ($sub[$i] ?? '')) : '';
            $name = trim(($s !== '' ? ($p !== '' ? $p : $carry) . ' ' . $s : $p));

            $headers[$i] = $name;
        }

        return $headers;
    }

    /**
     * Peta kanonikKey => index kolom, berdasarkan daftar alias nama header.
     *
     * @param  array<string, array<int, string>>  $aliases
     * @return array<string, int>
     */
    public static function map(array $headers, array $aliases): array
    {
        $normalized = [];
        foreach ($headers as $index => $name) {
            $n = self::norm($name);
            if ($n !== '' && !isset($normalized[$n])) {
                $normalized[$n] = $index;
            }
        }

        $map = [];
        foreach ($aliases as $key => $candidates) {
            foreach ($candidates as $candidate) {
                $c = self::norm($candidate);
                if (isset($normalized[$c])) {
                    $map[$key] = $normalized[$c];
                    break;
                }
            }
        }

        return $map;
    }

    public static function missing(array $map, array $required): array
    {
        return array_values(array_filter($required, fn ($k) => !isset($map[$k])));
    }

    public static function norm(?string $value): string
    {
        $value = strtolower(trim((string) $value));
        return preg_replace('/[^a-z0-9]+/', '', $value) ?? '';
    }
}
