<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Rekap penelusuran lulusan per tahun lulus, mengikuti format pendataan
 * provinsi: 7 indikator untuk tiap tahun kelulusan.
 */
class PenelusuranLulusanController extends Controller
{
    /** Tahun yang bisa diisi: 4 tahun terakhir + tahun ini. */
    private function daftarTahun(): array
    {
        $kini = (int) date('Y');
        $tahun = [];
        for ($y = $kini - 4; $y <= $kini; $y++) {
            $tahun[] = $y;
        }

        return $tahun;
    }

    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $tersimpan = DB::table('penelusuran_lulusan')
            ->where('npsn', $npsn)
            ->get()
            ->keyBy('tahun_lulus');

        // Tahun yang tampil: gabungan tahun bawaan + tahun yang sudah tersimpan.
        $tahunList = $this->daftarTahun();
        foreach ($tersimpan->keys() as $y) {
            if (!in_array((int) $y, $tahunList, true)) {
                $tahunList[] = (int) $y;
            }
        }
        sort($tahunList);

        $ringkas = $this->ringkas($tersimpan);
        $responden = $this->respondenPerTahun($npsn);

        return view('penelusuran.index', compact('tahunList', 'tersimpan', 'ringkas', 'responden'));
    }

    public function store(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $data = $request->validate([
            'tahun' => 'required|array',
            'tahun.*' => 'required|integer|min:2000|max:2100',
            'jumlah_lulusan' => 'array',
            'jumlah_lulusan.*' => 'nullable|integer|min:0',
            'bekerja' => 'array',
            'bekerja.*' => 'nullable|integer|min:0',
            'masa_tunggu_kurang_3bulan' => 'array',
            'masa_tunggu_kurang_3bulan.*' => 'nullable|integer|min:0',
            'sesuai_konsentrasi' => 'array',
            'sesuai_konsentrasi.*' => 'nullable|integer|min:0',
            'diatas_ump' => 'array',
            'diatas_ump.*' => 'nullable|integer|min:0',
            'melanjutkan' => 'array',
            'melanjutkan.*' => 'nullable|integer|min:0',
            'wirausaha' => 'array',
            'wirausaha.*' => 'nullable|integer|min:0',
        ]);

        $kolom = [
            'jumlah_lulusan', 'bekerja', 'masa_tunggu_kurang_3bulan',
            'sesuai_konsentrasi', 'diatas_ump', 'melanjutkan', 'wirausaha',
        ];

        $baris = 0;
        DB::transaction(function () use ($data, $npsn, $kolom, &$baris) {
            foreach ($data['tahun'] as $i => $tahun) {
                $record = ['npsn' => $npsn, 'tahun_lulus' => (int) $tahun];

                foreach ($kolom as $k) {
                    $record[$k] = (int) ($data[$k][$i] ?? 0);
                }

                // baris kosong total tidak perlu disimpan
                $terisi = array_sum(array_intersect_key($record, array_flip($kolom)));
                if ($terisi === 0) {
                    DB::table('penelusuran_lulusan')
                        ->where('npsn', $npsn)->where('tahun_lulus', (int) $tahun)->delete();
                    continue;
                }

                if (\Illuminate\Support\Facades\Schema::hasColumn('penelusuran_lulusan', 'is_dummy')) {
                    // data asli menggantikan baris dummy dengan kunci yang sama
                    DB::table('penelusuran_lulusan')
                        ->where('npsn', $npsn)->where('tahun_lulus', (int) $tahun)
                        ->where('is_dummy', 1)->delete();
                }

                DB::table('penelusuran_lulusan')->updateOrInsert(
                    ['npsn' => $npsn, 'tahun_lulus' => (int) $tahun],
                    $record + ['updated_at' => now(), 'created_at' => now()]
                );
                $baris++;
            }
        });

        \App\Support\RiwayatUpload::catat($npsn, 'penelusuran', [
            'tahun_ajaran' => implode(', ', $data['tahun'] ?? []),
            'jumlah_baris' => $baris,
            'status' => 'berhasil',
            'catatan' => 'Hitung rekap dari responden alumni',
        ]);

        return redirect()->route('penelusuran.index')
            ->with('success', "Rekap penelusuran tersimpan untuk {$baris} tahun.");
    }

    /**
     * Isi 6 indikator otomatis dari data responden tracer (tabel alumni_bekerja).
     * Jumlah lulusan tetap manual karena file tracer hanya memuat yang menjawab.
     */
    public function hitungDariResponden()
    {
        $npsn = auth()->user()->npsn;

        $perTahun = DB::table('alumni_bekerja')
            ->where('npsn', $npsn)
            ->whereNotNull('tahun_lulus')
            ->selectRaw('tahun_lulus, COUNT(*) as responden')
            ->selectRaw("SUM(CASE WHEN status IN ('Bekerja','Melanjutkan Studi sambil Bekerja') THEN 1 ELSE 0 END) as bekerja")
            ->selectRaw('SUM(CASE WHEN masa_tunggu_bulan IS NOT NULL AND masa_tunggu_bulan <= 3 THEN 1 ELSE 0 END) as masa_tunggu')
            ->selectRaw("SUM(CASE WHEN sesuai_keahlian IN ('Selaras','Sangat Selaras') THEN 1 ELSE 0 END) as selaras")
            ->selectRaw("SUM(CASE WHEN penghasilan_diatas_umr = 'Sama dengan atau lebih dari UMP' THEN 1 ELSE 0 END) as ump")
            ->selectRaw("SUM(CASE WHEN status LIKE 'Melanjutkan Studi%' THEN 1 ELSE 0 END) as melanjutkan")
            ->selectRaw("SUM(CASE WHEN status LIKE '%Wirausaha%' THEN 1 ELSE 0 END) as wirausaha")
            ->groupBy('tahun_lulus')
            ->orderBy('tahun_lulus')
            ->get();

        if ($perTahun->isEmpty()) {
            return redirect()->route('penelusuran.index')
                ->withErrors(['responden' => 'Belum ada data responden. Unggah file tracer di halaman Upload Data.']);
        }

        DB::transaction(function () use ($perTahun, $npsn) {
            foreach ($perTahun as $r) {
                $tahun = (int) $r->tahun_lulus;
                if ($tahun < 2000 || $tahun > 2100) {
                    continue;
                }

                $sudah = DB::table('penelusuran_lulusan')
                    ->where('npsn', $npsn)->where('tahun_lulus', $tahun)->first();

                $record = [
                    'bekerja' => (int) $r->bekerja,
                    'masa_tunggu_kurang_3bulan' => (int) $r->masa_tunggu,
                    'sesuai_konsentrasi' => (int) $r->selaras,
                    'diatas_ump' => (int) $r->ump,
                    'melanjutkan' => (int) $r->melanjutkan,
                    'wirausaha' => (int) $r->wirausaha,
                    'updated_at' => now(),
                ];

                if ($sudah) {
                    DB::table('penelusuran_lulusan')
                        ->where('id', $sudah->id)->update($record);
                } else {
                    DB::table('penelusuran_lulusan')->insert($record + [
                        'npsn' => $npsn,
                        'tahun_lulus' => $tahun,
                        'jumlah_lulusan' => (int) $r->responden,
                        'created_at' => now(),
                    ]);
                }
            }
        });

        return redirect()->route('penelusuran.index')
            ->with('success', 'Rekap diisi dari ' . $perTahun->sum('responden') . ' responden pada ' . $perTahun->count() . ' tahun lulus.');
    }

    /** Jumlah responden per tahun, untuk konteks di samping angka rekap. */
    private function respondenPerTahun(string $npsn): array
    {
        return DB::table('alumni_bekerja')
            ->where('npsn', $npsn)
            ->whereNotNull('tahun_lulus')
            ->selectRaw('tahun_lulus, COUNT(*) c')
            ->groupBy('tahun_lulus')
            ->pluck('c', 'tahun_lulus')
            ->all();
    }

    /** Angka gabungan untuk kartu ringkasan. */
    private function ringkas($tersimpan): array
    {
        $sum = fn (string $k) => (int) $tersimpan->sum($k);
        $lulusan = $sum('jumlah_lulusan');
        $bekerja = $sum('bekerja');

        return [
            'lulusan' => $lulusan,
            'bekerja' => $bekerja,
            'melanjutkan' => $sum('melanjutkan'),
            'wirausaha' => $sum('wirausaha'),
            'masa_tunggu' => $sum('masa_tunggu_kurang_3bulan'),
            'sesuai_konsentrasi' => $sum('sesuai_konsentrasi'),
            'diatas_ump' => $sum('diatas_ump'),
            'persen_bekerja' => $lulusan > 0 ? round($bekerja / $lulusan * 100, 1) : 0,
            'persen_melanjutkan' => $lulusan > 0 ? round($sum('melanjutkan') / $lulusan * 100, 1) : 0,
            'persen_wirausaha' => $lulusan > 0 ? round($sum('wirausaha') / $lulusan * 100, 1) : 0,
        ];
    }
}