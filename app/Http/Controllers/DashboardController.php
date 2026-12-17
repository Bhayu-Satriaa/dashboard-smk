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
            'alumniStats', 'pklStats',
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
}
