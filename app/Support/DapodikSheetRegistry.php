<?php

namespace App\Support;

/**
 * Peta sheet ekspor Dapodik -> tabel aplikasi.
 *
 * Satu tempat untuk semua definisi: nama sheet, nama kolom excel (alias),
 * kolom tabel, kolom daftar, dan kelompok detail. Importer & halaman index
 * membaca dari sini, jadi menambah sheet baru cukup menambah satu entri.
 */
class DapodikSheetRegistry
{
    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        static $defs = null;
        if ($defs !== null) {
            return $defs;
        }

        $defs = [
            'data-industri' => [
                'label' => 'Data Industri',
                'sheet' => ['Relasi DUDI', 'Relasi Dunia Usaha / Industri'],
                'table' => 'data_industri',
                'unit' => 'industri',
                'icon' => 'building',
                'fields' => [
                    'nama_industri' => ['Nama'],
                    'bidang_usaha' => ['Bidang Usaha'],
                    'alamat_industri' => ['Alamat'],
                    'rt' => ['RT'],
                    'rw' => ['RW'],
                    'dusun' => ['Nama Dusun'],
                    'kelurahan' => ['Desa Kelurahan', 'Kelurahan'],
                    'kecamatan' => ['Kecamatan/ Kabupaten', 'Kecamatan'],
                    'kode_pos' => ['Kode Pos'],
                    'lintang' => ['Lintang'],
                    'bujur' => ['Bujur'],
                    'no_telepon_industri' => ['No Telpon', 'No Telepon', 'Telepon'],
                    'fax' => ['Fax'],
                    'email_industri' => ['Email'],
                    'website' => ['Website'],
                    'npwp' => ['NPWP'],
                ],
                'required' => ['nama_industri'],
                'list' => [
                    'Nama industri' => 'nama_industri',
                    'Bidang usaha' => 'bidang_usaha',
                    'Alamat' => 'alamat_industri',
                    'Kelurahan' => 'kelurahan',
                    'Kecamatan' => 'kecamatan',
                    'Kontak' => 'email_industri',
                ],
                'search' => ['nama_industri', 'bidang_usaha', 'alamat_industri', 'kelurahan', 'kecamatan', 'email_industri', 'no_telepon_industri'],
                'detail' => [
                    'Identitas industri' => ['Nama' => 'nama_industri', 'Bidang usaha' => 'bidang_usaha', 'NPWP' => 'npwp'],
                    'Alamat' => [
                        'Jalan' => 'alamat_industri', 'RT' => 'rt', 'RW' => 'rw', 'Dusun' => 'dusun',
                        'Kelurahan' => 'kelurahan', 'Kecamatan' => 'kecamatan', 'Kode pos' => 'kode_pos',
                    ],
                    'Kontak' => [
                        'Telepon' => 'no_telepon_industri', 'Fax' => 'fax',
                        'Email' => 'email_industri', 'Website' => 'website',
                    ],
                    'Koordinat' => ['Lintang' => 'lintang', 'Bujur' => 'bujur'],
                ],
                'derive' => fn (array $row) => [
                    'kab_kota' => $row['kecamatan'] ?? '-',
                    'provinsi' => 'Kalimantan Timur',
                ],
            ],

            'peserta-pkl' => [
                'label' => 'Peserta Didik PKL',
                'sheet' => ['Praktek Industri', 'Praktik Industri'],
                'table' => 'peserta_didik_pkl',
                'unit' => 'penempatan',
                'icon' => 'clipboard',
                'fields' => [
                    'nama_industri' => ['Nama DUDI'],
                    'no_mou' => ['No MoU Kerjasama'],
                    'tanggal_mulai' => ['Tanggal Mulai'],
                    'tanggal_selesai' => ['Tanggal Selesai'],
                    'jenis_aktivitas' => ['Jenis Aktivitas'],
                    'judul_aktivitas' => ['Judul Aktivitas'],
                    'sk_tugas' => ['SK Tugas'],
                    'tanggal_tugas' => ['Tanggal Tugas'],
                    'nama_pembimbing_1' => ['Nama Pembimbing I'],
                    'nama_pembimbing_2' => ['Nama Pembimbing II'],
                    'nama_peserta' => ['Nama Siswa'],
                    'tingkat_pendidikan' => ['Tingkat Pendidikan'],
                    'rombel' => ['Rombel Siswa'],
                ],
                'required' => ['nama_peserta', 'nama_industri'],
                'list' => [
                    'Nama siswa' => 'nama_peserta',
                    'Rombel' => 'rombel',
                    'Industri' => 'nama_industri',
                    'Pembimbing' => 'nama_pembimbing_1',
                    'Periode' => 'tanggal_mulai',
                ],
                'search' => ['nama_peserta', 'nama_industri', 'rombel', 'nama_pembimbing_1', 'nama_pembimbing_2'],
                'detail' => [
                    'Peserta' => [
                        'Nama siswa' => 'nama_peserta', 'Rombel' => 'rombel',
                        'Kelas' => 'kelas', 'Konsentrasi' => 'konsentrasi_keahlian',
                        'Tingkat pendidikan' => 'tingkat_pendidikan',
                    ],
                    'Penempatan' => [
                        'Industri / DUDI' => 'nama_industri', 'No MoU' => 'no_mou',
                        'Jenis aktivitas' => 'jenis_aktivitas', 'Judul aktivitas' => 'judul_aktivitas',
                    ],
                    'Periode & pembimbing' => [
                        'Tanggal mulai' => 'tanggal_mulai', 'Tanggal selesai' => 'tanggal_selesai',
                        'SK tugas' => 'sk_tugas', 'Tanggal tugas' => 'tanggal_tugas',
                        'Pembimbing I' => 'nama_pembimbing_1', 'Pembimbing II' => 'nama_pembimbing_2',
                        'Status' => 'status',
                    ],
                ],
                'derive' => fn (array $row) => self::pklDerived($row),
            ],

            'mou-kerjasama' => [
                'label' => 'MoU & Kerjasama',
                'sheet' => ['MoU Kerjasama', 'MoU'],
                'table' => 'mou_kerjasama',
                'unit' => 'MoU',
                'icon' => 'file',
                'fields' => [
                    'nama_dudi' => ['Dunia Usaha/ Industri', 'Dunia Usaha / Industri'],
                    'jenis_kerjasama' => ['Jenis kerjasama'],
                    'nomor_mou' => ['Nomor MOU'],
                    'judul_mou' => ['Judul MOU'],
                    'tgl_mulai' => ['Tgl Mulai'],
                    'tgl_selesai' => ['Tgl Selesai'],
                    'npwp_dudi' => ['NPWP DUDI'],
                    'bidang_usaha' => ['Nama Bidang Usaha'],
                    'telp_kantor' => ['Telp Kantor'],
                    'fax' => ['Fax'],
                    'contact_person' => ['Contact Person'],
                    'telp_contact' => ['Telpon Contact Person'],
                    'jabatan_contact' => ['Jabatan Contact Person'],
                ],
                'required' => ['nama_dudi'],
                'list' => [
                    'Mitra' => 'nama_dudi',
                    'Jenis kerjasama' => 'jenis_kerjasama',
                    'Nomor MoU' => 'nomor_mou',
                    'Periode' => 'tgl_mulai',
                    'Contact person' => 'contact_person',
                ],
                'search' => ['nama_dudi', 'jenis_kerjasama', 'nomor_mou', 'judul_mou', 'contact_person', 'bidang_usaha'],
                'detail' => [
                    'Mitra' => [
                        'Dunia usaha / industri' => 'nama_dudi', 'Bidang usaha' => 'bidang_usaha',
                        'NPWP' => 'npwp_dudi',
                    ],
                    'Dokumen kerjasama' => [
                        'Jenis kerjasama' => 'jenis_kerjasama', 'Nomor MoU' => 'nomor_mou',
                        'Judul MoU' => 'judul_mou', 'Mulai' => 'tgl_mulai', 'Selesai' => 'tgl_selesai',
                    ],
                    'Kontak' => [
                        'Telp kantor' => 'telp_kantor', 'Fax' => 'fax',
                        'Contact person' => 'contact_person', 'Telepon CP' => 'telp_contact',
                        'Jabatan CP' => 'jabatan_contact',
                    ],
                ],
            ],

            'kompetensi-keahlian' => [
                'shown' => false,
                'label' => 'Kompetensi Keahlian',
                'sheet' => ['Kompetensi Keahlian'],
                'table' => 'kompetensi_keahlian',
                'unit' => 'jurusan',
                'icon' => 'layers',
                'fields' => [
                    'bidang_keahlian' => ['Bidang Keahlian'],
                    'program_keahlian' => ['Program keahlian'],
                    'kompetensi_keahlian' => ['Kompetensi Keahlian'],
                    'sk_izin' => ['SK Izin'],
                    'tanggal_izin' => ['Tanggal Izin'],
                    'jumlah_pendaftar' => ['Jumlah pendaftar PPDB'],
                ],
                'required' => ['kompetensi_keahlian'],
                'fill_down' => ['bidang_keahlian', 'program_keahlian', 'kompetensi_keahlian'],
                'list' => [
                    'Bidang keahlian' => 'bidang_keahlian',
                    'Program keahlian' => 'program_keahlian',
                    'Kompetensi keahlian' => 'kompetensi_keahlian',
                    'SK izin' => 'sk_izin',
                    'Pendaftar PPDB' => 'jumlah_pendaftar',
                ],
                'search' => ['bidang_keahlian', 'program_keahlian', 'kompetensi_keahlian', 'sk_izin'],
                'detail' => [
                    'Struktur kurikulum' => [
                        'Bidang keahlian' => 'bidang_keahlian',
                        'Program keahlian' => 'program_keahlian',
                        'Kompetensi keahlian' => 'kompetensi_keahlian',
                    ],
                    'Izin & pendaftar' => [
                        'SK izin' => 'sk_izin', 'Tanggal izin' => 'tanggal_izin',
                        'Jumlah pendaftar PPDB' => 'jumlah_pendaftar',
                    ],
                ],
            ],

            'data-guru' => [
                'label' => 'Data Guru (PTK)',
                'sheet' => ['PTK', 'Daftar Pendidik dan Tenaga Kependidikan'],
                'table' => 'dapodik_ptk',
                'unit' => 'PTK',
                'icon' => 'briefcase',
                'fields' => [
                    'nama' => ['Nama'],
                    'nuptk' => ['NUPTK'],
                    'jk' => ['JK'],
                    'tempat_lahir' => ['Tempat Lahir'],
                    'tanggal_lahir' => ['Tanggal Lahir'],
                    'nip' => ['NIP'],
                    'status_kepegawaian' => ['Status Kepegawaian'],
                    'jenis_ptk' => ['Jenis PTK'],
                    'gelar_depan' => ['Keterangan Gelar Depan', 'Gelar Depan'],
                    'gelar_belakang' => ['Keterangan Gelar Belakang', 'Gelar Belakang'],
                    'jenjang' => ['Keterangan Jenjang', 'Jenjang'],
                    'jurusan' => ['Keterangan Jurusan/Prodi', 'Jurusan/Prodi'],
                    'sertifikasi' => ['Keterangan Sertifikasi', 'Sertifikasi'],
                    'tmt_kerja' => ['Keterangan TMT Kerja', 'TMT Kerja'],
                    'tugas_tambahan' => ['Keterangan Tugas Tambahan', 'Tugas Tambahan'],
                    'mengajar' => ['Keterangan Mengajar', 'Mengajar'],
                    'jam_tugas_tambahan' => ['Keterangan Jam Tugas Tambahan'],
                    'jjm' => ['Keterangan JJM', 'JJM'],
                    'total_jjm' => ['Keterangan Total JJM', 'Total JJM'],
                    'siswa' => ['Keterangan Siswa', 'Siswa'],
                    'kompetensi' => ['Keterangan Kompetensi', 'Kompetensi'],
                    'nik' => ['NIK'],
                    'jabatan_ptk' => ['Jabatan PTK'],
                ],
                'required' => ['nama'],
                'list' => [
                    'Nama' => 'nama',
                    'NIP' => 'nip',
                    'Status kepegawaian' => 'status_kepegawaian',
                    'Jenis PTK' => 'jenis_ptk',
                    'Mengajar' => 'mengajar',
                ],
                'search' => ['nama', 'nip', 'nuptk', 'nik', 'status_kepegawaian', 'jenis_ptk', 'jabatan_ptk', 'mengajar'],
                'detail' => [
                    'Identitas' => [
                        'Nama' => 'nama', 'NUPTK' => 'nuptk', 'NIK' => 'nik', 'NIP' => 'nip',
                        'Jenis kelamin' => 'jk', 'Tempat lahir' => 'tempat_lahir',
                        'Tanggal lahir' => 'tanggal_lahir',
                    ],
                    'Kepegawaian' => [
                        'Status kepegawaian' => 'status_kepegawaian', 'Jenis PTK' => 'jenis_ptk',
                        'Jabatan PTK' => 'jabatan_ptk', 'TMT kerja' => 'tmt_kerja',
                        'Tugas tambahan' => 'tugas_tambahan',
                    ],
                    'Kualifikasi' => [
                        'Gelar depan' => 'gelar_depan', 'Gelar belakang' => 'gelar_belakang',
                        'Jenjang' => 'jenjang', 'Jurusan / prodi' => 'jurusan',
                        'Sertifikasi' => 'sertifikasi',
                    ],
                    'Beban mengajar' => [
                        'Mengajar' => 'mengajar', 'JJM' => 'jjm', 'Total JJM' => 'total_jjm',
                        'Jam tugas tambahan' => 'jam_tugas_tambahan', 'Siswa' => 'siswa',
                        'Kompetensi' => 'kompetensi',
                    ],
                ],
            ],

            'rombel' => [
                'shown' => false,
                'label' => 'Rombongan Belajar',
                'sheet' => ['Rombongan Belajar'],
                'table' => 'dapodik_rombel',
                'unit' => 'rombel',
                'icon' => 'users',
                'fields' => [
                    'nama_rombel' => ['Nama Rombel'],
                    'tingkat_kelas' => ['Tingkat Kelas'],
                    'siswa_l' => ['Jumlah Siswa L'],
                    'siswa_p' => ['Jumlah Siswa P'],
                    'siswa_total' => ['Jumlah Siswa Total'],
                    'wali_kelas' => ['Wali Kelas'],
                    'kurikulum' => ['Kurikulum'],
                    'ruangan' => ['Ruangan'],
                ],
                'required' => ['nama_rombel'],
                'list' => [
                    'Rombel' => 'nama_rombel',
                    'Tingkat' => 'tingkat_kelas',
                    'Jumlah siswa' => 'siswa_total',
                    'Wali kelas' => 'wali_kelas',
                    'Ruangan' => 'ruangan',
                ],
                'search' => ['nama_rombel', 'wali_kelas', 'kurikulum', 'ruangan'],
                'detail' => [
                    'Rombel' => [
                        'Nama rombel' => 'nama_rombel', 'Tingkat kelas' => 'tingkat_kelas',
                        'Wali kelas' => 'wali_kelas', 'Kurikulum' => 'kurikulum', 'Ruangan' => 'ruangan',
                    ],
                    'Jumlah siswa' => [
                        'Laki-laki' => 'siswa_l', 'Perempuan' => 'siswa_p', 'Total' => 'siswa_total',
                    ],
                ],
            ],

            'blockgrant' => [
                'label' => 'Bantuan & Blockgrant',
                'sheet' => ['Blockgrant', 'Bantuan'],
                'table' => 'dapodik_blockgrant',
                'unit' => 'bantuan',
                'icon' => 'chart',
                'fields' => [
                    'tahun' => ['Tahun'],
                    'jenis_bantuan' => ['Jenis Bantuan'],
                    'sumber_bantuan' => ['Sumber Bantuan'],
                    'besar_bantuan' => ['Besar Bantuan'],
                    'dana_pendamping' => ['Dana Pendamping'],
                    'peruntukan_dana' => ['Peruntukan Dana'],
                ],
                'required' => ['jenis_bantuan'],
                'list' => [
                    'Tahun' => 'tahun',
                    'Jenis bantuan' => 'jenis_bantuan',
                    'Sumber' => 'sumber_bantuan',
                    'Besar bantuan' => 'besar_bantuan',
                    'Peruntukan' => 'peruntukan_dana',
                ],
                'search' => ['jenis_bantuan', 'sumber_bantuan', 'peruntukan_dana', 'tahun'],
                'detail' => [
                    'Bantuan' => [
                        'Tahun' => 'tahun', 'Jenis bantuan' => 'jenis_bantuan',
                        'Sumber bantuan' => 'sumber_bantuan', 'Peruntukan' => 'peruntukan_dana',
                    ],
                    'Nilai' => [
                        'Besar bantuan' => 'besar_bantuan', 'Dana pendamping' => 'dana_pendamping',
                    ],
                ],
            ],

            'unit-produksi' => [
                'label' => 'Unit Produksi & TEFA',
                'sheet' => ['Unit Produksi'],
                'table' => 'unit_produksi_tefa',
                'unit' => 'unit',
                'icon' => 'factory',
                'fields' => [
                    'kompetensi_keahlian' => ['Kompetensi Keahlian'],
                    'kelompok_produksi' => ['Kelompok Produksi'],
                    'nama_unit_produksi' => ['Nama Unit Produksi'],
                ],
                'required' => ['nama_unit_produksi'],
                'fill_down' => ['kompetensi_keahlian', 'kelompok_produksi', 'nama_unit_produksi'],
                'list' => [
                    'Nama unit' => 'nama_unit_produksi',
                    'Kompetensi keahlian' => 'kompetensi_keahlian',
                    'Kelompok produksi' => 'kelompok_produksi',
                ],
                'search' => ['nama_unit_produksi', 'kompetensi_keahlian', 'kelompok_produksi'],
                'detail' => [
                    'Unit produksi' => [
                        'Nama unit' => 'nama_unit_produksi',
                        'Kompetensi keahlian' => 'kompetensi_keahlian',
                        'Kelompok produksi' => 'kelompok_produksi',
                    ],
                ],
            ],

            'statistik-peserta' => [
                'label' => 'Statistik Peserta Didik',
                'sheet' => ['Peserta Didik'],
                'table' => 'dapodik_statistik',
                'unit' => 'butir',
                'icon' => 'chart',
                'mode' => 'statistik',
                'shown' => false,
                'fields' => [],
                'required' => [],
                'list' => ['Kelompok' => 'kelompok', 'Butir' => 'label', 'Total' => 'total'],
                'search' => ['kelompok', 'label'],
                'detail' => [],
            ],

            'profil-sekolah' => [
                'shown' => false,
                'label' => 'Profil Sekolah',
                'sheet' => ['Profil SMK', 'Profil Sekolah', 'Profil'],
                'table' => 'dapodik_profil',
                'unit' => 'butir data',
                'icon' => 'grid',
                'mode' => 'kv',
                'fields' => [],
                'required' => [],
                'list' => [
                    'Butir' => 'label',
                    'Nilai' => 'nilai',
                    'Kelompok' => 'kelompok',
                ],
                'search' => ['label', 'nilai', 'kelompok'],
                'detail' => [],
            ],
        ];

        return $defs;
    }

    /** @return array<string, mixed>|null */
    public static function get(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    /** @return array<int, string> */
    public static function slugs(): array
    {
        return array_keys(self::all());
    }

    /** Sheet yang dibaca dari satu file (untuk impor massal per file). */
    public static function forFile(string $kind): array
    {
        $sekolah = ['data-industri', 'mou-kerjasama', 'peserta-pkl', 'kompetensi-keahlian', 'unit-produksi'];
        $profil = ['data-guru', 'rombel', 'blockgrant', 'profil-sekolah', 'statistik-peserta'];

        return $kind === 'profil' ? $profil : $sekolah;
    }

    /**
     * Kelas & konsentrasi diturunkan dari nama rombel dapodik:
     * "XII DKV 2" -> kelas XII, konsentrasi DKV. "XII ANIMASI" -> ANIMASI.
     */
    public static function pklDerived(array $row): array
    {
        $rombel = trim((string) ($row['rombel'] ?? ''));
        $kelas = '';
        $konsentrasi = '';

        if ($rombel !== '') {
            $parts = preg_split('/\s+/', $rombel, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            if ($parts !== [] && preg_match('/^(X|XI|XII)$/i', $parts[0])) {
                $kelas = strtoupper(array_shift($parts));
            }

            $konsentrasi = implode(' ', $parts);
            $konsentrasi = trim(preg_replace('/\s+\d+$/', '', $konsentrasi));
        }

        if ($kelas === '' && !empty($row['tingkat_pendidikan'])) {
            $kelas = match ((string) $row['tingkat_pendidikan']) {
                '10' => 'X', '11' => 'XI', '12' => 'XII', default => (string) $row['tingkat_pendidikan'],
            };
        }

        $mulai = $row['tanggal_mulai'] ?? null;
        $selesai = $row['tanggal_selesai'] ?? null;
        $tahun = $mulai ? (int) substr((string) $mulai, 0, 4) : (int) date('Y');

        $status = 'Belum Mulai';
        $today = date('Y-m-d');
        if ($mulai && $mulai <= $today) {
            $status = ($selesai && $selesai < $today) ? 'Selesai' : 'Sedang Berjalan';
        }

        return [
            'kelas' => $kelas !== '' ? $kelas : '-',
            'konsentrasi_keahlian' => $konsentrasi !== '' ? $konsentrasi : '-',
            'tahun_pelajaran' => $tahun,
            'status' => $status,
        ];
    }
}
