<?php

namespace App\Support;

/**
 * Tahun pelajaran format "2026/2027".
 * Tahun ajaran Indonesia mulai Juli: bulan >= 7 masuk tahun berjalan.
 */
class TahunAjaran
{
    public static function berjalan(?int $ts = null): string
    {
        $ts ??= time();
        $y = (int) date('Y', $ts);

        return (int) date('n', $ts) >= 7 ? "{$y}/" . ($y + 1) : ($y - 1) . "/{$y}";
    }

    /** @return array<int, string> */
    public static function daftar(int $mundur = 5): array
    {
        $y = (int) substr(self::berjalan(), 0, 4);
        $out = [];
        for ($i = 0; $i < $mundur; $i++) {
            $t = $y - $i;
            $out[] = "{$t}/" . ($t + 1);
        }

        return $out;
    }

    /** Terima "2026/2027", "2026-2027", atau "2026" → "2026/2027". */
    public static function normal(string $value): ?string
    {
        $value = trim($value);

        if (preg_match('/^(\d{4})\s*[\/\-]\s*(\d{4})$/', $value, $m)) {
            return $m[2] === (string) ((int) $m[1] + 1) ? "{$m[1]}/{$m[2]}" : null;
        }

        if (preg_match('/^(\d{4})$/', $value, $m)) {
            $y = (int) $m[1];

            return "{$y}/" . ($y + 1);
        }

        return null;
    }

    /** Tahun ajaran dari tanggal (mis. tanggal mulai PKL). */
    public static function dariTanggal(?string $tanggal): ?string
    {
        if (!$tanggal) {
            return null;
        }
        $ts = strtotime($tanggal);

        return $ts ? self::berjalan($ts) : null;
    }
}
