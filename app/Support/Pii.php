<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * Enkripsi kolom PII di lapisan koneksi database.
 *
 * Kolom di TABLES disimpan sebagai ciphertext (Laravel Crypt / APP_KEY) dan
 * didekripsi otomatis saat dibaca lewat query builder / Eloquent. Kolom yang
 * dipakai untuk pencarian (LIKE/WHERE/ORDER/GROUP) sengaja tidak dienkripsi.
 */
class Pii
{
    /** Prefix payload terenkripsi Laravel: base64 dari {"iv":...}. */
    private const PREFIX = 'eyJpdiI';

    /** table => kolom yang dienkripsi */
    public const TABLES = [
        'peserta_didik_aktif' => [
            'tempat_lahir', 'tanggal_lahir', 'nik', 'alamat', 'rt', 'rw', 'dusun',
            'kelurahan', 'kecamatan', 'kode_pos', 'jenis_tinggal', 'alat_transportasi',
            'telepon', 'hp', 'email', 'skhun', 'penerima_kps', 'no_kps',
            'ayah_nama', 'ayah_tahun_lahir', 'ayah_jenjang_pendidikan', 'ayah_pekerjaan', 'ayah_penghasilan', 'ayah_nik',
            'ibu_nama', 'ibu_tahun_lahir', 'ibu_jenjang_pendidikan', 'ibu_pekerjaan', 'ibu_penghasilan', 'ibu_nik',
            'wali_nama', 'wali_tahun_lahir', 'wali_jenjang_pendidikan', 'wali_pekerjaan', 'wali_penghasilan', 'wali_nik',
            'no_peserta_un', 'no_seri_ijazah', 'penerima_kip', 'nomor_kip', 'nama_di_kip', 'nomor_kks',
            'no_reg_akta_lahir', 'bank', 'no_rekening', 'rekening_atas_nama',
            'layak_pip', 'alasan_layak_pip', 'kebutuhan_khusus', 'sekolah_asal', 'anak_ke',
            'lintang', 'bujur', 'no_kk', 'berat_badan', 'tinggi_badan', 'lingkar_kepala',
            'jml_saudara', 'jarak_rumah_km', 'raw_json',
        ],
        'dapodik_ptk' => ['tempat_lahir', 'tanggal_lahir', 'nik', 'raw_json'],
        'dapodik_rombel' => ['raw_json'],
        'dapodik_profil' => ['raw_json'],
        'dapodik_blockgrant' => ['raw_json'],
        'kompetensi_keahlian' => ['raw_json'],
        'unit_produksi_tefa' => ['raw_json'],
        'data_industri' => ['fax', 'npwp', 'raw_json'],
        'mou_kerjasama' => ['npwp_dudi', 'telp_kantor', 'fax', 'contact_person', 'telp_contact', 'raw_json'],
        'alumni_bekerja' => ['raw_json'],
        'peserta_didik_pkl' => ['raw_json'],
        'guru_magang_industri' => ['email_perusahaan', 'no_telepon_perusahaan', 'alamat_perusahaan'],
    ];

    public static function isEncrypted($value): bool
    {
        return is_string($value) && str_starts_with($value, self::PREFIX);
    }

    public static function encryptValue($value)
    {
        if ($value === null || $value === '' || ! is_scalar($value)) {
            return $value;
        }
        $value = (string) $value;
        if (self::isEncrypted($value)) {
            return $value;
        }

        return Crypt::encryptString($value);
    }

    public static function decryptValue($value)
    {
        if (! self::isEncrypted($value)) {
            return $value;
        }
        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            return $value;
        }
    }

    /** Kolom terenkripsi milik tabel-tabel yang disebut dalam query SELECT. */
    private static function columnsForQuery(string $query): array
    {
        if (! preg_match_all('/\b(?:from|join)\s+["`\[]?([a-zA-Z0-9_]+)["`\]]?/i', $query, $m)) {
            return [];
        }

        $cols = [];
        foreach (array_unique(array_map('strtolower', $m[1])) as $table) {
            foreach (self::TABLES[$table] ?? [] as $col) {
                $cols[$col] = true;
            }
        }

        return array_keys($cols);
    }

    public static function decryptRow(object|array $row, array $cols)
    {
        foreach ($cols as $col) {
            if (is_object($row)) {
                if (isset($row->{$col}) && self::isEncrypted($row->{$col})) {
                    $row->{$col} = self::decryptValue($row->{$col});
                }
            } elseif (isset($row[$col]) && self::isEncrypted($row[$col])) {
                $row[$col] = self::decryptValue($row[$col]);
            }
        }

        return $row;
    }

    public static function decryptSelect(string $query, array $rows): array
    {
        $cols = self::columnsForQuery($query);
        if ($cols === [] || $rows === []) {
            return $rows;
        }
        foreach ($rows as $i => $row) {
            $rows[$i] = self::decryptRow($row, $cols);
        }

        return $rows;
    }

    /** Kolom terenkripsi untuk query select (dipakai cursor lazy). */
    public static function columnsFor(string $query): array
    {
        return self::columnsForQuery($query);
    }

    /** Enkripsi binding INSERT/UPDATE sesuai tabel & kolom pada SQL. */
    public static function encryptBindings(string $query, array $bindings): array
    {
        $sql = ltrim($query);

        if (preg_match('/^insert\s+(?:(?:or\s+[a-z]+|ignore)\s+)*into\s+["`\[]?([a-zA-Z0-9_]+)["`\]]?\s*\(([^)]+)\)/i', $sql, $m)) {
            $table = strtolower($m[1]);
            $cols = array_map(
                fn ($c) => strtolower(trim($c, " \t\n\r`\"[]")),
                explode(',', $m[2])
            );
            $map = self::TABLES[$table] ?? [];
            if ($map === []) {
                return $bindings;
            }
            $width = count($cols);
            foreach ($bindings as $i => $value) {
                if ($width > 0 && isset($cols[$i % $width]) && in_array($cols[$i % $width], $map, true)) {
                    $bindings[$i] = self::encryptValue($value);
                }
            }

            return $bindings;
        }

        if (preg_match('/^update\s+["`\[]?([a-zA-Z0-9_]+)["`\]]?\s+set\s+(.*?)(?:\s+where\s+|$)/is', $sql, $m)) {
            $table = strtolower($m[1]);
            $map = self::TABLES[$table] ?? [];
            if ($map === []) {
                return $bindings;
            }
            $set = $m[2];
            if (substr_count($set, '?') !== preg_match_all('/[`"\[]?([a-zA-Z0-9_]+)[`"\]]?\s*=\s*\?/', $set, $cm, PREG_SET_ORDER)) {
                return $bindings; // ada ekspresi kompleks: jangan ubah binding
            }
            foreach ($cm as $i => $pair) {
                if (! array_key_exists($i, $bindings)) {
                    break;
                }
                if (in_array(strtolower($pair[1]), $map, true)) {
                    $bindings[$i] = self::encryptValue($bindings[$i]);
                }
            }
        }

        return $bindings;
    }
}
