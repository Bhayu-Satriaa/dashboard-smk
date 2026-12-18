<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Riwayat unggah data + deteksi duplikat (cut off) + toggle tampil/sembunyi.
 */
class RiwayatUpload
{
    public const JENIS = [
        'peserta_didik' => 'Peserta Didik Aktif',
        'data_sekolah' => 'Data Sekolah (Dapodik)',
        'profil_sekolah' => 'Profil Sekolah (Dapodik)',
        'tracer_alumni' => 'Responden Tracer Alumni',
        'penelusuran' => 'Rekap Penelusuran Lulusan',
        'penempatan_pkl' => 'Penempatan PKL (sheet Praktek Industri)',
    ];

    /** Kolom kunci untuk mendeteksi baris yang sama (duplikat) per tabel. */
    public const KUNCI = [
        'peserta_didik_aktif' => ['nisn'],
        'peserta_didik_pkl' => ['nama_peserta', 'nama_industri', 'tanggal_mulai'],
        'peserta_didik_mengulang' => ['nama_peserta', 'kelas', 'tahun_ajaran'],
        'peserta_didik_berhenti' => ['nama_peserta', 'kelas', 'tahun_ajaran'],
        'peserta_didik_mutasi' => ['nama_peserta', 'jenis_mutasi', 'tanggal_mutasi'],
        'prestasi_siswa' => ['nama_siswa', 'nama_lomba', 'tahun'],
        'data_industri' => ['nama_industri'],
        'mou_kerjasama' => ['nama_dudi', 'jenis_kerjasama'],
        'mou_dokumen' => ['nama_dudi', 'dokumen'],
        'unit_produksi_tefa' => ['nama_unit_produksi'],
        'dapodik_rombel' => ['nama_rombel'],
        'kompetensi_keahlian' => ['kompetensi_keahlian'],
        'dapodik_ptk' => ['nuptk', 'nip', 'nama'],
        'alumni_bekerja' => ['nama_alumni', 'tahun_lulus'],
        'penelusuran_lulusan' => ['tahun_lulus'],
        'guru_magang_industri' => ['nama_guru', 'nama_perusahaan'],
        'guru_tamu' => ['nama_guru_tamu', 'tahun'],
    ];

    private const ABAIKAN = [
        'id', 'npsn', 'tahun_ajaran', 'created_at', 'updated_at', 'raw_json',
        'is_dummy', 'upload_batch_id', 'is_hidden',
    ];

    public static function catat(string $npsn, string $jenis, array $data = []): int
    {
        if (!Schema::hasTable('riwayat_upload')) {
            return 0;
        }

        return (int) DB::table('riwayat_upload')->insertGetId(array_merge([
            'npsn' => $npsn,
            'user_id' => auth()->user()->id ?? null,
            'jenis' => $jenis,
            'nama_file' => null,
            'hash_file' => null,
            'tahun_ajaran' => null,
            'jumlah_baris' => 0,
            'jumlah_duplikat' => 0,
            'jumlah_dilewati' => 0,
            'status' => 'berhasil',
            'catatan' => null,
            'ditampilkan' => true,
            'meta' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ], array_filter($data, fn ($v) => $v !== false), [
            'created_at' => now(),
            'updated_at' => now(),
        ]));
    }

    public static function hashFile(string $path): string
    {
        return is_file($path) ? hash_file('sha256', $path) : '';
    }

    /** Cari riwayat upload sukses dengan file identik (cut off file sama). */
    public static function hashSama(string $npsn, string $hash, ?int $kecualiId = null): ?object
    {
        if ($hash === '' || !Schema::hasTable('riwayat_upload')) {
            return null;
        }

        return DB::table('riwayat_upload')
            ->where('npsn', $npsn)
            ->where('hash_file', $hash)
            ->whereIn('status', ['berhasil', 'sebagian'])
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->orderByDesc('id')
            ->first();
    }

    /** @return array<int, string> */
    public static function kunci(string $table): array
    {
        return self::KUNCI[$table] ?? [];
    }

    public static function signature(array $row, array $fieldKeys): string
    {
        $data = [];
        foreach ($fieldKeys as $f) {
            if (in_array($f, self::ABAIKAN, true)) {
                continue;
            }
            $v = $row[$f] ?? null;
            $data[$f] = is_scalar($v) ? trim((string) $v) : ($v === null ? null : json_encode($v));
        }
        ksort($data);

        return md5(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public static function keyValue(array $row, array $kunci): string
    {
        $parts = [];
        foreach ($kunci as $k) {
            $v = $row[$k] ?? '';
            $parts[] = is_scalar($v) ? strtolower(trim((string) $v)) : '';
        }

        return implode("\x1f", $parts);
    }
}
