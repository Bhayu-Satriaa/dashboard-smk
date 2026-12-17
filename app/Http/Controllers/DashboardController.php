<?php

namespace App\Http\Controllers;

use App\Models\AlumniBekerja;
use App\Models\DataIndustri;
use App\Models\GuruMagangIndustri;
use App\Models\GuruTamu;
use App\Models\PesertaDidikAktif;
use App\Models\PesertaDidikBerhenti;
use App\Models\PesertaDidikMengulang;
use App\Models\PesertaDidikPkl;
use App\Support\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $npsn = auth()->user()->npsn;

        $countAktif = PesertaDidikAktif::where('npsn', $npsn)->count();
        $countPkl = PesertaDidikPkl::where('npsn', $npsn)->count();
        $countMengulang = PesertaDidikMengulang::where('npsn', $npsn)->count();
        $countBerhenti = PesertaDidikBerhenti::where('npsn', $npsn)->count();
        $countIndustri = DataIndustri::where('npsn', $npsn)->count();
        $countGuruMagang = GuruMagangIndustri::where('npsn', $npsn)->count();
        $countGuruTamu = GuruTamu::where('npsn', $npsn)->count();

        // Data dapodik (impor per tahun ajaran)
        $tahun = TahunAjaran::berjalan();
        $dapodik = [
            'guru' => DB::table('dapodik_ptk')->where('npsn', $npsn)->count(),
            'mou' => DB::table('mou_kerjasama')->where('npsn', $npsn)->count(),
            'rombel' => DB::table('dapodik_rombel')->where('npsn', $npsn)->count(),
            'jurusan' => DB::table('kompetensi_keahlian')->where('npsn', $npsn)->count(),
        ];

        $statistik = DB::table('dapodik_statistik')
            ->where('npsn', $npsn)
            ->when(Schema::hasColumn('dapodik_statistik', 'tahun_ajaran'), fn ($q) => $q->where('tahun_ajaran', $tahun))
            ->orderBy('urutan')
            ->get()
            ->groupBy('kelompok');

        // Sebaran peserta didik: SATU SUMBER dengan kartu atas (peserta_didik_aktif = 804),
        // bukan dapodik_statistik (sheet profil = 806, beda tanggal unduh → selisih).
        $siswa = DB::table('peserta_didik_aktif')->where('npsn', $npsn)
            ->select('jk', 'kelas', 'agama', 'tanggal_lahir')->get();
        $sebaran = $this->hitungSebaranSiswa($siswa);

        $alumniStats = $this->hitungStatistikAlumni($npsn);

        // Persentase pengisian tracer: responden alumni / total lulusan (tabel penelusuran_lulusan).
        $lulusan = (int) DB::table('penelusuran_lulusan')->where('npsn', $npsn)->sum('jumlah_lulusan');
        $tracerPersen = $lulusan > 0
            ? number_format(min(100, ($alumniStats['total'] ?? 0) / $lulusan * 100), 1, ',', '.')
            : '0';

        $pklStats = [
            'belum_mulai' => PesertaDidikPkl::where('npsn', $npsn)->where('status', 'Belum Mulai')->count(),
            'sedang_berjalan' => PesertaDidikPkl::where('npsn', $npsn)->where('status', 'Sedang Berjalan')->count(),
            'selesai' => PesertaDidikPkl::where('npsn', $npsn)->where('status', 'Selesai')->count(),
        ];

        // Mitra industri yang tampil di dashboard: hanya yang punya nomor MoU terisi.
        $nomorMou = DB::table('mou_kerjasama')
            ->where('npsn', $npsn)
            ->whereNotNull('nomor_mou')
            ->whereRaw("TRIM(nomor_mou) NOT IN ('', '-')")
            ->pluck('nomor_mou', 'nama_dudi');

        $recentIndustri = $nomorMou->isEmpty()
            ? collect()
            : DataIndustri::where('npsn', $npsn)
                ->whereIn('nama_industri', $nomorMou->keys()->all())
                ->latest()
                ->take(5)
                ->get()
                ->each(fn ($i) => $i->nomor_mou = $nomorMou[$i->nama_industri] ?? '');

        // PKL terbaru & lulusan terbaru dibuang; diganti prestasi siswa terbaru.
        $recentPrestasi = Schema::hasTable('prestasi_siswa')
            ? DB::table('prestasi_siswa')->where('npsn', $npsn)
                ->orderByDesc('tahun')->orderByDesc('id')->take(5)->get()
            : collect();

        return view('dashboard', compact(
            'countAktif', 'countPkl', 'countMengulang', 'countBerhenti',
            'countIndustri', 'countGuruMagang', 'countGuruTamu',
            'alumniStats', 'pklStats', 'sebaran',
            'dapodik', 'statistik', 'tahun',
            'recentIndustri', 'recentPrestasi',
            'tracerPersen', 'lulusan',
        ));
    }

    private function hitungStatistikAlumni(string $npsn): array
    {
        $query = AlumniBekerja::where('npsn', $npsn);
        $total = (clone $query)->count();

        if ($total === 0) {
            return [
                'total' => 0,
                'bekerja' => 0, 'kuliah' => 0, 'wirausaha' => 0, 'pengangguran' => 0,
                'persen_bekerja' => 0, 'persen_kuliah' => 0, 'persen_wirausaha' => 0, 'persen_pengangguran' => 0,
            ];
        }

        $bekerja = (clone $query)->whereIn('status', ['Bekerja', 'Melanjutkan Studi sambil Bekerja'])->count();
        $kuliah = (clone $query)->whereIn('status', ['Melanjutkan Studi', 'Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha'])->count();
        $wirausaha = (clone $query)->whereIn('status', ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha'])->count();
        $pengangguran = (clone $query)->where('status', 'Pengangguran')->count();

        return [
            'total' => $total,
            'bekerja' => $bekerja,
            'kuliah' => $kuliah,
            'wirausaha' => $wirausaha,
            'pengangguran' => $pengangguran,
            'persen_bekerja' => round($bekerja / $total * 100, 1),
            'persen_kuliah' => round($kuliah / $total * 100, 1),
            'persen_wirausaha' => round($wirausaha / $total * 100, 1),
            'persen_pengangguran' => round($pengangguran / $total * 100, 1),
        ];
    }

    /** Sebaran peserta didik dari tabel peserta_didik_aktif (sumber sama dengan KPI atas). */
    private function hitungSebaranSiswa($siswa): array
    {
        $total = $siswa->count();
        if ($total === 0) {
            return [];
        }

        $jk = ['Laki-laki' => 0, 'Perempuan' => 0];
        $kelas = [];
        $agama = [];
        $usia = ['< 6 tahun' => 0, '6 - 12 tahun' => 0, '13 - 15 tahun' => 0, '16 - 20 tahun' => 0, '> 20 tahun' => 0, 'Tidak diketahui' => 0];

        foreach ($siswa as $r) {
            $j = strtoupper(trim((string) $r->jk));
            if ($j === 'L') {
                $jk['Laki-laki']++;
            } elseif ($j === 'P') {
                $jk['Perempuan']++;
            }

            $k = trim((string) $r->kelas);
            $k = $k !== '' ? $k : 'Tidak diketahui';
            $kelas[$k] = ($kelas[$k] ?? 0) + 1;

            $a = trim((string) $r->agama);
            $a = $a !== '' ? $a : 'Tidak diisi';
            $agama[$a] = ($agama[$a] ?? 0) + 1;

            $umur = null;
            if (!empty($r->tanggal_lahir)) {
                try {
                    $umur = \Carbon\Carbon::parse($r->tanggal_lahir)->age;
                } catch (\Throwable) {
                    $umur = null;
                }
            }
            if ($umur === null) {
                $usia['Tidak diketahui']++;
            } elseif ($umur < 6) {
                $usia['< 6 tahun']++;
            } elseif ($umur <= 12) {
                $usia['6 - 12 tahun']++;
            } elseif ($umur <= 15) {
                $usia['13 - 15 tahun']++;
            } elseif ($umur <= 20) {
                $usia['16 - 20 tahun']++;
            } else {
                $usia['> 20 tahun']++;
            }
        }

        // Kelas urut X, XI, XII lalu lainnya
        $urutanKelas = ['X' => 1, 'XI' => 2, 'XII' => 3];
        uksort($kelas, fn ($a, $b) => ($urutanKelas[$a] ?? 99) <=> ($urutanKelas[$b] ?? 99));

        $toRows = fn (array $map): array => array_map(
            fn ($label, $n) => ['label' => (string) $label, 'n' => (int) $n],
            array_keys($map),
            array_values($map)
        );

        $usiaRows = $toRows($usia);
        $usiaRows = array_values(array_filter($usiaRows, fn ($r) => $r['n'] > 0)); // sembunyikan bucket 0

        $kelasRows = [];
        foreach ($kelas as $k => $n) {
            $kelasRows[] = ['label' => $k === 'Tidak diketahui' ? $k : 'Tingkat ' . $k, 'n' => (int) $n];
        }

        return [
            ['kelompok' => 'Jenis kelamin', 'total' => $total, 'rows' => $toRows($jk)],
            ['kelompok' => 'Tingkat pendidikan', 'total' => $total, 'rows' => $kelasRows],
            ['kelompok' => 'Usia', 'total' => $total, 'rows' => $usiaRows],
            ['kelompok' => 'Agama', 'total' => $total, 'rows' => $toRows(collect($agama)->sortDesc()->all())],
        ];
    }
}
