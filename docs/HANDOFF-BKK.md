# Handoff — Dashboard BKK SMK Kaltim

Ringkasan status per 11 Des 2026. Dokumen ini untuk melanjutkan pekerjaan tanpa
membaca ulang percakapan panjang.

## Stack & lokasi

- Laravel 12.61 + MySQL 8 (Laragon), project `D:\dashboard_bkk2`
- PHP Windows `C:\php\php.exe` (turnkey, tanpa PHP di WSL)
- Tailwind v4 lewat Vite (`@tailwindcss/vite`), **preflight tidak diimpor**;
  `public/css/app.css` tetap design system utama
- Tailwind utilities hanya dipakai di halaman detail dapodik

## Cara menjalankan

```bat
D:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqld.exe --defaults-file=D:\laragon\bin\mysql\mysql-8.0.30-winx64\my.ini
cd /d D:\dashboard_bkk2 && C:\php\php.exe artisan serve --host=0.0.0.0 --port=8123
"C:\Program Files (x86)\cloudflared\cloudflared.exe" tunnel --url http://localhost:8123 --no-autoupdate
```

URL tunnel berubah tiap restart (`grep -oE "https://[a-z-]+\.trycloudflare\.com" cf*.log | tail -1`).
Windows restart/sleep mematikan ketiganya — selalu cek MySQL + PHP dulu sebelum menyalahkan tunnel
(tunnel balas 502 bila origin mati, 530 bila konektor mati).

## Empat file impor (urutan wajib)

| # | File | Sumber | Masuk ke |
|---|---|---|---|
| 1 | `daftar_pd-*.xlsx` | Dapodik → Peserta Didik | `peserta_didik_aktif` (66 kolom + raw_json) |
| 2 | `sekolah_smk_-*.xlsx` | Dapodik → Pusat Unduhan | data_industri, mou_kerjasama, peserta_didik_pkl, kompetensi_keahlian, unit_produksi_tefa |
| 3 | `profil-*.xlsx` | Dapodik → Profil Sekolah | dapodik_ptk, dapodik_rombel, dapodik_blockgrant, dapodik_profil, dapodik_statistik |
| 4 | `export_responden_alumni_satpen_*.xlsx` | tracer Vokasi (1 file = 1 angkatan) | alumni_bekerja |

Nomor 1 harus dulu: PKL tidak punya NISN, dicocokkan ke daftar siswa lewat nama.

## Menu

- Ringkasan: Dashboard · Upload Data
- Guru & Tenaga Kependidikan: Data Guru (PTK) · Guru Magang (manual) · Guru Tamu (manual)
- Peserta Didik: PKL · Aktif · Mengulang · Berhenti · Mutasi · Keseluruhan
- Industri & Kerjasama: Data Industri · MoU Kerjasama · Unit Produksi & TEFA
- Bantuan: Bantuan & Blockgrant
- Lulusan: Rekap Penelusuran · Responden Lulusan

Disembunyikan (tetap diimpor, badge "arsip"): Profil Sekolah, Kompetensi Keahlian, Rombongan Belajar.

## Aturan yang sudah diputuskan

1. **Impor per tahun ajaran** (`tahun_ajaran` format `2026/2027`). Unggah tahun sama = ganti, tahun lain utuh.
2. **Validasi tahun file**: tanggal unduh di dalam file dapodik menentukan tahun.
   Beda tahun → banner peringatan + checkbox konfirmasi (bukan blokir), karena file lama bisa diunduh ulang hari ini.
   Hard block hanya untuk angkatan tracer di masa depan.
3. **PKL → siswa**: cocokkan nama (uppercase, buang tanda baca). `PklSiswaLinker` mengisi `nisn`,
   `peserta_didik_id`, dan menimpa kelas/konsentrasi dari data siswa. Jalan otomatis setelah impor 1 dan 2.
4. **Kolom bertanda kuning** di `daftar_pd` (16 kolom, `FFFF00`) = kolom yang tampil di halaman Peserta Didik Aktif.
   Baca warna butuh `setReadDataOnly(false)`.
5. **Rekap penelusuran** punya 7 indikator × tahun, bisa dihitung otomatis dari responden (tombol "Hitung dari responden").
6. Sarana & Prasarana tidak diimpor. Guru magang & tamu manual (tidak ada di dapodik).

## Skema data

- Semua tabel impor punya `npsn`, `tahun_ajaran`, `raw_json` (kecuali `dapodik_statistik`).
- `peserta_didik_aktif` 66 kolom + raw_json; `peserta_didik_pkl` + nisn & peserta_didik_id.
- `dapodik_statistik`: agregat 5 kelompok (jenis kelamin, usia, agama, penghasilan, tingkat).
- `penelusuran_lulusan`: 1 baris per tahun lulus, 7 indikator.
- `alumni_bekerja`: per responden (49 kolom tracer). `nama_produk_usaha` harus TEXT.

## Data saat ini (11 Des 2026)

- Siswa 804 · PKL 262 (261 tersambung, 1 tanpa siswa: RAFI RABBANI) · Industri 224 · MoU 226
- PTK 76 · Rombel 24 · Blockgrant 3 · Profil 73 · Statistik 29 butir
- Responden tracer 748 (2023: 261, 2024: 266, 2025: 221) · Rekap penelusuran 3 tahun terisi
- Tahun ajaran aktif: 2026/2027. Backup sebelum clear: `backup/backup-sebelum-clear.sql`

## Skrip bantu

- `tests/render_pages.php` — render halaman lewat kernel tanpa login (tulis ke `public/__render`, hapus setelah dipakai)
- `tests/clear_data.php` — kosongkan 18 tabel data, akun & master tetap
- `tests/validasi_tahun_selfcheck.php` · `tests/konfirmasi_tahun_selfcheck.php` · `tests/pkl_link_selfcheck.php` · `tests/penelusuran_selfcheck.php`
- `tests/detect_yellow.php` — deteksi sel berwarna di xlsx
- `scripts/backup_db.bat` — mysqldump ke `backup/`

## Jebakan yang sudah terbukti

- `#[Fillable]` attribute **tidak ada** di Laravel 12.61 → pakai `protected $fillable`
- `count()` sebelum `selectRaw()->groupBy()`, kalau tidak total jadi jumlah grup pertama
- `<th>` dan `<td>` wajib punya kelas sembunyi yang sama (`col-lg`/`col-md`), kalau tidak header bergeser
- Ikon Blade wajib `{!! $ic() !!}`, bukan `{{ }}` (SVG bocor jadi teks dan melebarkan tombol)
- `@vite` butuh `ASSET_URL=/` di `.env`, kalau tidak CSS 404
- Tanpa preflight, `dd` punya margin 40px dan `th` rata tengah — set `m-0` eksplisit

## Item terbuka

1. **Guru magang** belum sinkron dapodik — tidak ada sheet-nya di file yang ada. Butuh contoh file kalau Dapodik menyediakannya.
2. **RAFI RABBANI** ada di PKL tapi tidak ada di daftar siswa — perlu nama lengkap di dapodik.
3. **Jumlah lulusan** di rekap penelusuran masih memakai jumlah responden; angka riil lulusan per tahun belum diisi.
4. Filter tahun di halaman Alumni/Berhenti/Keseluruhan/Mutasi/Guru Tamu masih gaya lama (chip link), belum diseragamkan.
