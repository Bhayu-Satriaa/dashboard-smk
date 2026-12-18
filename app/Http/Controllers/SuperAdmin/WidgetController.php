<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Support\XlsxStream;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Drill-down widget dashboard super admin:
 *   /super-admin/widget/{widget}                 -> per kab/kota (klik kota -> per sekolah)
 *   /super-admin/widget/{widget}/{npsn}          -> tabel isi sekolah + filter (mis. status PTK)
 *
 * Semua angka dihitung dari tabel yang sama dengan akun sekolah; filter kota/sekolah
 * mengubah angka yang ditampilkan.
 */
class WidgetController extends Controller
{
    /** Definisi widget: label, satuan, tabel sumber. */
    private function def(string $key): array
    {
        $defs = [
            'sekolah' => ['label' => 'Sekolah', 'unit' => 'sekolah', 'table' => null, 'icon' => 'building'],
            'siswa' => ['label' => 'Siswa Aktif', 'unit' => 'siswa', 'table' => 'peserta_didik_aktif', 'icon' => 'user-check'],
            'pkl' => ['label' => 'Peserta PKL', 'unit' => 'peserta', 'table' => 'peserta_didik_pkl', 'icon' => 'clipboard'],
            'ptk' => ['label' => 'PTK', 'unit' => 'PTK', 'table' => 'dapodik_ptk', 'icon' => 'briefcase'],
            'industri' => ['label' => 'Industri Mitra', 'unit' => 'mitra', 'table' => 'data_industri', 'icon' => 'factory'],
            'mou' => ['label' => 'MoU Kerjasama', 'unit' => 'MoU', 'table' => 'mou_kerjasama', 'icon' => 'file'],
            'alumni' => ['label' => 'Responden Alumni', 'unit' => 'responden', 'table' => 'alumni_bekerja', 'icon' => 'users'],
            'prestasi' => ['label' => 'Prestasi Siswa', 'unit' => 'prestasi', 'table' => 'prestasi_siswa', 'icon' => 'chart'],
            'tracer' => ['label' => 'Pengisian Tracer', 'unit' => 'responden', 'table' => null, 'icon' => 'clipboard-check'],
        ];

        abort_unless(isset($defs[$key]), 404);

        return $defs[$key] + ['key' => $key];
    }

    private function angka($v): string
    {
        return number_format((int) $v, 0, ',', '.');
    }

    public function index(Request $request, string $widget)
    {
        $def = $this->def($widget);
        $kotaAktif = (string) $request->query('kota', '');
        $search = trim((string) $request->query('search', ''));
        $tahunWidget = preg_match('/^\d{4}$/', (string) $request->query('tahun', '')) ? (string) $request->query('tahun') : '';

        $sekolahAll = DB::table('tabel_sekolah')
            ->select('NPSN', 'NAMA_SEKOLAH', 'STATUS', 'KAB_KOTA')
            ->orderBy('NAMA_SEKOLAH')
            ->get();

        // Jumlah baris per NPSN dalam 1 query (+ lulusan untuk widget tracer)
        $perNpsn = collect();
        $perNpsnLulusan = collect();
        if ($def['table'] !== null) {
            $perNpsn = DB::table($def['table'])
                ->selectRaw('npsn, count(*) as n')
                ->groupBy('npsn')
                ->pluck('n', 'npsn');
        } elseif ($widget === 'alumni' && $tahunWidget !== '') {
            $perNpsn = DB::table('alumni_bekerja')->where('tahun_lulus', $tahunWidget)
                ->selectRaw('npsn, count(*) as n')
                ->groupBy('npsn')
                ->pluck('n', 'npsn');
        } elseif ($widget === 'tracer') {
            $perNpsn = DB::table('alumni_bekerja')
                ->selectRaw('npsn, count(*) as n')
                ->groupBy('npsn')
                ->pluck('n', 'npsn');
            $perNpsnLulusan = DB::table('penelusuran_lulusan')
                ->selectRaw('npsn, sum(jumlah_lulusan) as n')
                ->groupBy('npsn')
                ->pluck('n', 'npsn');
        }

        $hitungSekolah = function ($s) use ($def, $widget, $perNpsn): int {
            if ($def['table'] === null && $widget !== 'tracer') {
                return 1;
            }

            return (int) ($perNpsn[$s->NPSN] ?? 0);
        };

        // Rekap per kab/kota (selalu semua kota, yang aktif ditandai)
        $perKota = $sekolahAll->groupBy('KAB_KOTA')->map(function ($rows) use ($hitungSekolah, $perNpsnLulusan) {
            $isi = $rows->sum(fn ($s) => $hitungSekolah($s));
            $lul = $rows->sum(fn ($s) => (int) ($perNpsnLulusan[$s->NPSN] ?? 0));

            return [
                'sekolah' => $rows->count(),
                'jumlah' => $isi,
                'lulusan' => $lul,
                'belum' => max(0, $lul - $isi),
                'persen' => $lul > 0 ? round(min(100, $isi / $lul * 100), 1) : 0,
            ];
        })->sortByDesc('jumlah');

        $sekolahKota = $kotaAktif === ''
            ? collect()
            : $sekolahAll->where('KAB_KOTA', $kotaAktif)
                ->map(function ($s) use ($hitungSekolah, $perNpsnLulusan) {
                    $isi = $hitungSekolah($s);
                    $lul = (int) ($perNpsnLulusan[$s->NPSN] ?? 0);

                    return [
                        'npsn' => $s->NPSN,
                        'nama' => $s->NAMA_SEKOLAH,
                        'status' => $s->STATUS,
                        'jumlah' => $isi,
                        'lulusan' => $lul,
                        'belum' => max(0, $lul - $isi),
                        'persen' => $lul > 0 ? round(min(100, $isi / $lul * 100), 1) : 0,
                    ];
                })
                ->sortByDesc('jumlah')
                ->values();

        // Pencarian: level provinsi -> cari kab/kota; level kab/kota -> cari nama sekolah / NPSN
        $totalProvinsi = $perKota->sum('jumlah');
        if ($search !== '') {
            if ($kotaAktif === '') {
                $perKota = $perKota->filter(fn ($r, $kota) => mb_stripos((string) $kota, $search) !== false);
                $sekolahKota = collect();
                $totalTampil = $perKota->sum('jumlah');
            } else {
                $sekolahKota = $sekolahKota->filter(fn ($s) => mb_stripos((string) $s['nama'], $search) !== false
                    || str_contains((string) $s['npsn'], $search))->values();
                $totalTampil = $sekolahKota->sum('jumlah');
            }
        } else {
            $totalTampil = $kotaAktif === '' ? $totalProvinsi : ($perKota[$kotaAktif]['jumlah'] ?? 0);
        }

        // Statistik kelengkapan tracer per sekolah (khusus widget tracer)
        $tracerBelum = collect();
        $tracerSummary = null;
        if ($widget === 'tracer') {
            $semuaStat = $sekolahAll->map(function ($s) use ($perNpsn, $perNpsnLulusan) {
                $isi = (int) ($perNpsn[$s->NPSN] ?? 0);
                $lul = (int) ($perNpsnLulusan[$s->NPSN] ?? 0);

                return [
                    'npsn' => $s->NPSN,
                    'nama' => $s->NAMA_SEKOLAH,
                    'kota' => $s->KAB_KOTA,
                    'status' => $s->STATUS,
                    'isi' => $isi,
                    'lulusan' => $lul,
                    'belum' => max(0, $lul - $isi),
                    'persen' => $lul > 0 ? round(min(100, $isi / $lul * 100), 1) : 0,
                ];
            })->sortBy('persen')->values();

            $lengkap = $semuaStat->filter(fn ($r) => $r['persen'] >= 100)->count();
            $belum = $semuaStat->count() - $lengkap;
            $tracerSummary = [
                'total' => $semuaStat->count(),
                'lengkap' => $lengkap,
                'belum' => $belum,
                'persen_belum' => $semuaStat->count() > 0 ? round($belum / $semuaStat->count() * 100, 1) : 0,
                'dist' => [
                    'nol' => $semuaStat->filter(fn ($r) => $r['persen'] <= 0)->count(),
                    'bawah_50' => $semuaStat->filter(fn ($r) => $r['persen'] > 0 && $r['persen'] < 50)->count(),
                    'lima_puluh' => $semuaStat->filter(fn ($r) => $r['persen'] >= 50 && $r['persen'] < 99.95)->count(),
                    'lengkap' => $lengkap,
                ],
            ];
            $tracerBelum = $semuaStat->filter(fn ($r) => $r['persen'] < 99.95)->values();
        }

        return view('super-admin.widget.index', [
            'def' => $def,
            'kotaAktif' => $kotaAktif,
            'search' => $search,
            'perKota' => $perKota,
            'sekolahKota' => $sekolahKota,
            'totalProvinsi' => $totalProvinsi,
            'totalTampil' => $totalTampil,
            'tracerBelum' => $tracerBelum,
            'tracerSummary' => $tracerSummary,
            'tahunWidget' => $tahunWidget,
        ]);
    }

    public function sekolah(Request $request, string $widget, string $npsn)
    {
        $def = $this->def($widget);
        $sekolah = DB::table('tabel_sekolah')->where('NPSN', $npsn)->first();
        abort_if($sekolah === null, 404);

        if ($widget === 'sekolah') {
            return redirect()->route('super-admin.statistik.alumni', $npsn);
        }

        if ($widget === 'tracer') {
            $search = trim((string) $request->query('search', ''));
            $alumniByTahun = DB::table('alumni_bekerja')->where('npsn', $npsn)
                ->selectRaw('tahun_lulus, count(*) as n')->groupBy('tahun_lulus')->pluck('n', 'tahun_lulus');

            $q = DB::table('penelusuran_lulusan')->where('npsn', $npsn)->orderBy('tahun_lulus');
            if ($search !== '') {
                if (ctype_digit($search)) {
                    $q->where('tahun_lulus', (int) $search);
                } else {
                    $q->whereRaw('1 = 0');
                }
            }
            $rows = $q->paginate(25)->appends($request->query());
            $total = $rows->total();

            $persenDari = function ($lulusan, $isi): string {
                return $lulusan > 0
                    ? number_format(min(100, round($isi / $lulusan * 100, 1)), 1, ',', '.') . '%'
                    : '0%';
            };
            $columns = [
                'Tahun lulus' => fn ($r) => $r->tahun_lulus ?: '-',
                'Jumlah lulusan' => fn ($r) => number_format((int) $r->jumlah_lulusan, 0, ',', '.'),
                'Sudah mengisi' => fn ($r) => number_format((int) ($alumniByTahun[$r->tahun_lulus] ?? 0), 0, ',', '.'),
                'Belum mengisi' => fn ($r) => number_format(max(0, (int) $r->jumlah_lulusan - (int) ($alumniByTahun[$r->tahun_lulus] ?? 0)), 0, ',', '.'),
                'Persentase' => fn ($r) => $persenDari((int) $r->jumlah_lulusan, (int) ($alumniByTahun[$r->tahun_lulus] ?? 0)),
            ];

            $semua = DB::table('penelusuran_lulusan')->where('npsn', $npsn)->get(['tahun_lulus', 'jumlah_lulusan']);
            $lulusan = (int) $semua->sum('jumlah_lulusan');
            $isi = (int) $semua->sum(fn ($r) => (int) ($alumniByTahun[$r->tahun_lulus] ?? 0));
            $belum = max(0, $lulusan - $isi);
            $ringkasStatus = [
                'Sudah mengisi' => number_format($isi, 0, ',', '.'),
                'Belum mengisi' => number_format($belum, 0, ',', '.'),
                'Total lulusan' => number_format($lulusan, 0, ',', '.'),
                'Persentase pengisian' => $persenDari($lulusan, $isi),
            ];

            return view('super-admin.widget.sekolah', [
                'def' => $def,
                'sekolah' => $sekolah,
                'judul' => 'Pengisian Tracer Study',
                'chips' => [],
                'columns' => $columns,
                'rows' => $rows,
                'total' => $total,
                'search' => $search,
                'ringkasStatus' => $ringkasStatus,
            ]);
        }

        $table = $def['table'];
        $search = trim((string) $request->query('search', ''));
        $base = DB::table($table)->where('npsn', $npsn);

        $chips = [];
        $tambahChip = function (string $label, int $count, string $param, ?string $nilai) use (&$chips, $request) {
            $aktif = (string) $request->query($param, '') === (string) $nilai;
            $chips[] = [
                'label' => $label,
                'count' => $count,
                'url' => $aktif
                    ? $request->url()
                    : $request->fullUrlWithQuery([$param => $nilai]),
                'active' => $aktif,
            ];
        };

        $columns = [];
        $judul = match ($widget) {
            'ptk' => 'Data PTK',
            'siswa' => 'Data Peserta Didik Aktif',
            'pkl' => 'Data Peserta PKL',
            'industri' => 'Data Industri Mitra',
            'mou' => 'Data MoU Kerjasama',
            'alumni' => 'Data Responden Alumni',
            'prestasi' => 'Data Prestasi Siswa',
            default => $def['label'],
        };

        if ($widget === 'ptk') {
            $statusMap = [
                'pppk' => 'PPPK',
                'pppk-paruh' => 'PPPK Paruh Waktu',
                'asn' => 'ASN / PNS',
                'honor' => 'Honor',
            ];
            $terapkan = function ($q, string $key) {
                if ($key === 'pppk') {
                    $q->where('status_kepegawaian', 'PPPK');
                } elseif ($key === 'pppk-paruh') {
                    $q->where('status_kepegawaian', 'PPPK Paruh Waktu');
                } elseif ($key === 'asn') {
                    $q->whereIn('status_kepegawaian', ['PNS', 'ASN']);
                } elseif ($key === 'honor') {
                    $q->where('status_kepegawaian', 'like', '%Honor%');
                }
            };

            $statusAktif = (string) $request->query('status', '');
            if (!isset($statusMap[$statusAktif])) {
                $statusAktif = '';
            }

            $chips[] = ['label' => 'Semua', 'count' => (clone $base)->count(), 'url' => $request->url(), 'active' => $statusAktif === ''];
            foreach ($statusMap as $key => $label) {
                $q = clone $base;
                $terapkan($q, $key);
                $aktif = $statusAktif === $key;
                $chips[] = [
                    'label' => $label,
                    'count' => (clone $q)->count(),
                    'url' => $aktif ? $request->url() : $request->fullUrlWithQuery(['status' => $key]),
                    'active' => $aktif,
                ];
            }

            if ($statusAktif !== '') {
                $terapkan($base, $statusAktif);
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%")
                        ->orWhere('nuptk', 'like', "%{$search}%");
                });
            }

            $query = $base->orderBy('nama');
            $columns = [
                'Nama' => fn ($r) => ($r->nama ?: '-') . ((int) ($r->is_dummy ?? 0) === 1 ? ' [dummy]' : ''),
                'NIP' => fn ($r) => $r->nip ?: '-',
                'NUPTK' => fn ($r) => $r->nuptk ?: '-',
                'JK' => fn ($r) => $r->jk ?: '-',
                'Status kepegawaian' => fn ($r) => $r->status_kepegawaian ?: '-',
                'Jenis PTK' => fn ($r) => $r->jenis_ptk ?: '-',
                'Mengajar' => fn ($r) => $r->mengajar ?: '-',
            ];
        } elseif ($widget === 'siswa') {
            $kelasAda = DB::table($table)->where('npsn', $npsn)->whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
            $jkAda = DB::table($table)->where('npsn', $npsn)->whereNotNull('jk')->distinct()->orderBy('jk')->pluck('jk');
            $kelasAktif = (string) $request->query('kelas', '');
            $jkAktif = (string) $request->query('jk', '');

            $chips[] = ['label' => 'Semua', 'count' => (clone $base)->count(), 'url' => $request->url(), 'active' => $kelasAktif === '' && $jkAktif === ''];
            foreach ($kelasAda as $k) {
                $aktif = $kelasAktif === (string) $k && $jkAktif === '';
                $chips[] = [
                    'label' => 'Kelas ' . $k,
                    'count' => (clone $base)->where('kelas', $k)->count(),
                    'url' => $aktif ? $request->url() : $request->fullUrlWithQuery(['kelas' => $k, 'jk' => null]),
                    'active' => $aktif,
                ];
            }
            if ($kelasAktif !== '') {
                $base->where('kelas', $kelasAktif);
            }
            if ($jkAktif !== '') {
                $base->where('jk', $jkAktif);
            }
            foreach ($jkAda as $jk) {
                $aktif = $jkAktif === (string) $jk;
                $chips[] = [
                    'label' => $jk === 'L' ? 'Laki-laki' : ($jk === 'P' ? 'Perempuan' : $jk),
                    'count' => (clone $base)->where('jk', $jk)->count(),
                    'url' => $aktif ? $request->fullUrlWithQuery(['jk' => null]) : $request->fullUrlWithQuery(['jk' => $jk]),
                    'active' => $aktif,
                ];
            }

            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%");
                });
            }
            $query = $base->orderBy('nama');
            $columns = [
                'Nama' => fn ($r) => $r->nama ?: '-',
                'NISN' => fn ($r) => $r->nisn ?: '-',
                'JK' => fn ($r) => $r->jk ?: '-',
                'Kelas' => fn ($r) => $r->kelas ?: '-',
                'Rombel' => fn ($r) => $r->rombel ?: '-',
                'Konsentrasi' => fn ($r) => $r->konsentrasi_keahlian ?: '-',
            ];
        } elseif ($widget === 'pkl') {
            $statusAda = DB::table($table)->where('npsn', $npsn)->whereNotNull('status')->distinct()->orderBy('status')->pluck('status');
            $statusAktif = (string) $request->query('status', '');
            $chips[] = ['label' => 'Semua', 'count' => (clone $base)->count(), 'url' => $request->url(), 'active' => $statusAktif === ''];
            foreach ($statusAda as $st) {
                $aktif = $statusAktif === $st;
                $chips[] = [
                    'label' => $st,
                    'count' => (clone $base)->where('status', $st)->count(),
                    'url' => $aktif ? $request->url() : $request->fullUrlWithQuery(['status' => $st]),
                    'active' => $aktif,
                ];
            }
            if ($statusAktif !== '') {
                $base->where('status', $statusAktif);
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_peserta', 'like', "%{$search}%")->orWhere('nama_industri', 'like', "%{$search}%");
                });
            }
            $query = $base->orderBy('nama_peserta');
            $columns = [
                'Nama peserta' => fn ($r) => $r->nama_peserta ?: '-',
                'Kelas' => fn ($r) => $r->kelas ?: '-',
                'Industri' => fn ($r) => $r->nama_industri ?: '-',
                'Periode' => fn ($r) => trim(($r->tanggal_mulai ?: '-') . ' s.d. ' . ($r->tanggal_selesai ?: '-')),
                'Pembimbing' => fn ($r) => $r->nama_pembimbing_1 ?: '-',
                'Status' => fn ($r) => $r->status ?: '-',
            ];
        } elseif ($widget === 'industri') {
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_industri', 'like', "%{$search}%")->orWhere('bidang_usaha', 'like', "%{$search}%");
                });
            }
            $query = $base->orderBy('nama_industri');
            $columns = [
                'Nama industri' => fn ($r) => $r->nama_industri ?: '-',
                'Bidang usaha' => fn ($r) => $r->bidang_usaha ?: '-',
                'Kecamatan' => fn ($r) => $r->kecamatan ?: '-',
                'Kelurahan' => fn ($r) => $r->kelurahan ?: '-',
                'Telepon' => fn ($r) => $r->no_telepon_industri ?: '-',
                'Email' => fn ($r) => $r->email_industri ?: '-',
            ];
        } elseif ($widget === 'mou') {
            $nomorAktif = (string) $request->query('nomor', 'semua');
            $punyaExpr = fn ($q) => $q->whereNotNull('nomor_mou')->whereRaw("TRIM(nomor_mou) NOT IN ('', '-')");
            $chips[] = ['label' => 'Semua', 'count' => (clone $base)->count(), 'url' => $request->fullUrlWithQuery(['nomor' => null]), 'active' => $nomorAktif === 'semua' || $nomorAktif === ''];
            $chips[] = ['label' => 'Punya nomor MoU', 'count' => $punyaExpr(clone $base)->count(), 'url' => $request->fullUrlWithQuery(['nomor' => 'ada']), 'active' => $nomorAktif === 'ada'];
            $belum = (clone $base)->where(fn ($w) => $w->whereNull('nomor_mou')->orWhereRaw("TRIM(nomor_mou) IN ('', '-')"))->count();
            $chips[] = ['label' => 'Belum ada nomor', 'count' => $belum, 'url' => $request->fullUrlWithQuery(['nomor' => 'belum']), 'active' => $nomorAktif === 'belum'];
            if ($nomorAktif === 'ada') {
                $punyaExpr($base);
            } elseif ($nomorAktif === 'belum') {
                $base->where(fn ($w) => $w->whereNull('nomor_mou')->orWhereRaw("TRIM(nomor_mou) IN ('', '-')"));
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_dudi', 'like', "%{$search}%")->orWhere('nomor_mou', 'like', "%{$search}%");
                });
            }
            $query = $base->orderBy('nama_dudi');
            $columns = [
                'Mitra' => fn ($r) => $r->nama_dudi ?: '-',
                'Jenis kerjasama' => fn ($r) => $r->jenis_kerjasama ?: '-',
                'Nomor MoU' => fn ($r) => $r->nomor_mou ?: '-',
                'Periode' => fn ($r) => trim(($r->tgl_mulai ?: '-') . ' s.d. ' . ($r->tgl_selesai ?: '-')),
                'Contact person' => fn ($r) => $r->contact_person ?: '-',
            ];
        } elseif ($widget === 'alumni') {
            $statusAda = DB::table($table)->where('npsn', $npsn)->whereNotNull('status')->where('status', '!=', '')
                ->select('status')->distinct()->orderBy('status')->pluck('status');
            $adaKosong = DB::table($table)->where('npsn', $npsn)
                ->where(fn ($w) => $w->whereNull('status')->orWhere('status', ''))->exists();
            $statusAktif = (string) $request->query('status', '');
            $tahunAktif = (string) $request->query('tahun', '');
            $tahunAda = DB::table($table)->where('npsn', $npsn)->whereNotNull('tahun_lulus')->distinct()->orderBy('tahun_lulus')->pluck('tahun_lulus');

            $chips[] = ['label' => 'Semua', 'count' => (clone $base)->count(), 'url' => $request->fullUrlWithQuery(['status' => null, 'tahun' => null]), 'active' => $statusAktif === '' && $tahunAktif === ''];
            if ($adaKosong) {
                $aktif = $statusAktif === 'kosong';
                $chips[] = [
                    'label' => 'Tidak diisi',
                    'count' => (clone $base)->where(fn ($w) => $w->whereNull('status')->orWhere('status', ''))->count(),
                    'url' => $aktif ? $request->fullUrlWithQuery(['status' => null]) : $request->fullUrlWithQuery(['status' => 'kosong']),
                    'active' => $aktif,
                ];
            }
            foreach ($statusAda as $st) {
                $aktif = $statusAktif === $st;
                $chips[] = [
                    'label' => $st,
                    'count' => (clone $base)->where('status', $st)->count(),
                    'url' => $aktif ? $request->fullUrlWithQuery(['status' => null]) : $request->fullUrlWithQuery(['status' => $st]),
                    'active' => $aktif,
                ];
            }
            if ($statusAktif === 'kosong') {
                $base->where(fn ($w) => $w->whereNull('status')->orWhere('status', ''));
            } elseif ($statusAktif !== '') {
                $base->where('status', $statusAktif);
            }
            if ($tahunAktif !== '' && $tahunAda->contains($tahunAktif)) {
                $base->where('tahun_lulus', $tahunAktif);
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_alumni', 'like', "%{$search}%")->orWhere('nama_perusahaan', 'like', "%{$search}%");
                });
            }
            $query = $base->orderBy('nama_alumni');
            $columns = [
                'Nama alumni' => fn ($r) => $r->nama_alumni ?: '-',
                'Tahun lulus' => fn ($r) => $r->tahun_lulus ?: '-',
                'Status' => fn ($r) => $r->status ?: '-',
                'Perusahaan / PT' => fn ($r) => $r->nama_perusahaan ?: ($r->nama_pt ?: '-'),
                'Posisi / jurusan' => fn ($r) => $r->posisi ?: ($r->jurusan ?: '-'),
            ];
            $opsiTahun = $tahunAda->map(fn ($th) => [
                'label' => 'Angkatan ' . $th,
                'count' => (clone $base)->where('tahun_lulus', $th)->count(),
                'url' => $request->fullUrlWithQuery(['tahun' => $th]),
                'active' => $tahunAktif === (string) $th,
            ])->all();
            $chips = array_merge($chips, $opsiTahun);
        } elseif ($widget === 'prestasi') {
            $kategoriAda = DB::table($table)->where('npsn', $npsn)->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
            $katAktif = (string) $request->query('kategori', '');
            $chips[] = ['label' => 'Semua', 'count' => (clone $base)->count(), 'url' => $request->url(), 'active' => $katAktif === ''];
            foreach ($kategoriAda as $kat) {
                $aktif = $katAktif === $kat;
                $chips[] = [
                    'label' => $kat,
                    'count' => (clone $base)->where('kategori', $kat)->count(),
                    'url' => $aktif ? $request->url() : $request->fullUrlWithQuery(['kategori' => $kat]),
                    'active' => $aktif,
                ];
            }
            if ($katAktif !== '') {
                $base->where('kategori', $katAktif);
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_siswa', 'like', "%{$search}%")->orWhere('nama_lomba', 'like', "%{$search}%");
                });
            }
            $query = $base->orderByDesc('tahun')->orderBy('nama_siswa');
            $columns = [
                'Nama siswa' => fn ($r) => $r->nama_siswa ?: '-',
                'Lomba' => fn ($r) => $r->nama_lomba ?: '-',
                'Tahun' => fn ($r) => $r->tahun ?: '-',
                'Kategori' => fn ($r) => $r->kategori ?: '-',
                'Tingkat' => fn ($r) => $r->tingkat_lomba ?: '-',
                'Juara' => fn ($r) => $r->juara ?: '-',
            ];
        } else {
            abort(404);
        }

        $rows = $query->paginate(25)->appends($request->query());
        $total = $rows->total();

        // Ringkasan status PTK untuk kartu mini di halaman detail
        $ringkasStatus = [];
        if ($widget === 'ptk') {
            $ringkasStatus = DB::table($table)->where('npsn', $npsn)
                ->selectRaw('status_kepegawaian, count(*) as n')
                ->groupBy('status_kepegawaian')->orderByDesc('n')->pluck('n', 'status_kepegawaian')->all();
        }

        return view('super-admin.widget.sekolah', [
            'def' => $def,
            'sekolah' => $sekolah,
            'judul' => $judul,
            'chips' => $chips,
            'columns' => $columns,
            'rows' => $rows,
            'total' => $total,
            'search' => $search,
            'ringkasStatus' => $ringkasStatus,
        ]);
    }


    // ===================== EXPORT EXCEL (provinsi / kab-kota / sekolah) =====================

    /**
     * Export level provinsi (tanpa ?kota) atau level kab/kota (?kota=Samarinda).
     */
    public function export(Request $request, string $widget)
    {
        $def = $this->def($widget);
        $kota = trim((string) $request->query('kota', ''));

        $search = trim((string) $request->query('search', ''));

        $sekolahAll = DB::table('tabel_sekolah')
            ->select('NPSN', 'NAMA_SEKOLAH', 'STATUS', 'KAB_KOTA')
            ->orderBy('NAMA_SEKOLAH')
            ->get()
            ->keyBy('NPSN');

        $npsnList = $kota === ''
            ? $sekolahAll->pluck('NPSN')->all()
            : $sekolahAll->where('KAB_KOTA', $kota)->pluck('NPSN')->values()->all();

        if ($npsnList === [] && $kota !== '') {
            abort(404);
        }

        if ($search !== '') {
            $kandidat = $sekolahAll->whereIn('NPSN', $npsnList);
            if ($kota === '') {
                $cocok = $kandidat->filter(fn ($s) => mb_stripos((string) $s->KAB_KOTA, $search) !== false);
            } else {
                $cocok = $kandidat->filter(fn ($s) => mb_stripos((string) $s->NAMA_SEKOLAH, $search) !== false
                    || str_contains((string) $s->NPSN, $search));
            }
            $npsnList = $cocok->pluck('NPSN')->values()->all();
            // hasil kosong tetap menghasilkan file Excel berisi header saja (bukan 404)
            if ($kota !== '' && $npsnList === []) {
                $npsnList = ['-'];
            }
        }

        if ($widget === 'tracer') {
            $alumniMap = DB::table('alumni_bekerja')->selectRaw('npsn, count(*) as n')->groupBy('npsn')->pluck('n', 'npsn');
            $lulusanMap = DB::table('penelusuran_lulusan')->selectRaw('npsn, sum(jumlah_lulusan) as n')->groupBy('npsn')->pluck('n', 'npsn');
            $headers = ['No', 'NPSN', 'Nama Sekolah', 'Kab/Kota', 'Status Sekolah', 'Jumlah Lulusan', 'Sudah Mengisi', 'Belum Mengisi', 'Persen Pengisian'];
            $list = $sekolahAll->whereIn('NPSN', $npsnList)->sortBy('NAMA_SEKOLAH')->values();
            $rows = (function () use ($list, $alumniMap, $lulusanMap) {
                $i = 0;
                foreach ($list as $s) {
                    $i++;
                    $lul = (int) ($lulusanMap[$s->NPSN] ?? 0);
                    $isi = (int) ($alumniMap[$s->NPSN] ?? 0);
                    $belum = max(0, $lul - $isi);
                    $pct = $lul > 0 ? number_format(min(100, round($isi / $lul * 100, 1)), 1, ',', '.') . '%' : '0%';
                    yield [$i, $s->NPSN, $s->NAMA_SEKOLAH, $s->KAB_KOTA, $s->STATUS, $lul, $isi, $belum, $pct];
                }
            })();
        } elseif ($widget === 'sekolah') {
            $headers = ['No', 'NPSN', 'Nama Sekolah', 'Kab/Kota', 'Status Sekolah', 'Jumlah Sekolah'];
            $list = $sekolahAll->whereIn('NPSN', $npsnList)->sortBy('NAMA_SEKOLAH')->values();
            $rows = (function () use ($list) {
                $i = 0;
                foreach ($list as $s) {
                    $i++;
                    yield [$i, $s->NPSN, $s->NAMA_SEKOLAH, $s->KAB_KOTA, $s->STATUS, 1];
                }
            })();
        } else {
            [$modHeaders, $extract] = $this->kolomModul($widget);
            $headers = array_merge(['No', 'NPSN', 'Nama Sekolah', 'Kab/Kota', 'Status Sekolah'], $modHeaders);
            $query = DB::table($def['table'])->whereIn('npsn', $npsnList)->orderBy('npsn')->orderBy('id');
            if ($widget === 'alumni' && preg_match('/^\d{4}$/', (string) $request->query('tahun', ''))) {
                $query->where('tahun_lulus', (string) $request->query('tahun'));
            }
            $rows = (function () use ($query, $sekolahAll, $extract) {
                $i = 0;
                foreach ($query->cursor() as $r) {
                    $i++;
                    $s = $sekolahAll[$r->npsn] ?? null;
                    $base = [$i, $r->npsn, $s->NAMA_SEKOLAH ?? '-', $s->KAB_KOTA ?? '-', $s->STATUS ?? '-'];
                    foreach ($extract as $fn) {
                        $base[] = $fn($r);
                    }
                    yield $base;
                }
            })();
        }

        $label = $kota === '' ? 'semua-kab-kota' : self::slug($kota);
        $filename = 'bkk-' . $widget . '-' . $label . '-' . date('Y-m-d') . '.xlsx';

        $path = XlsxStream::write($headers, $rows, $def['label']);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Export level sekolah (ikut filter aktif: status, kelas, jk, nomor, kategori, tahun, search).
     */
    public function exportSekolah(Request $request, string $widget, string $npsn)
    {
        abort_if($widget === 'sekolah', 404);
        $def = $this->def($widget);
        $sekolah = DB::table('tabel_sekolah')->where('NPSN', $npsn)->first();
        abort_if($sekolah === null, 404);

        if ($widget === 'tracer') {
            $alumniByTahun = DB::table('alumni_bekerja')->where('npsn', $npsn)
                ->selectRaw('tahun_lulus, count(*) as n')->groupBy('tahun_lulus')->pluck('n', 'tahun_lulus');
            $q = DB::table('penelusuran_lulusan')->where('npsn', $npsn)->orderBy('tahun_lulus');
            $search = trim((string) $request->query('search', ''));
            if ($search !== '') {
                if (ctype_digit($search)) {
                    $q->where('tahun_lulus', (int) $search);
                } else {
                    $q->whereRaw('1 = 0');
                }
            }
            $headers = ['No', 'NPSN', 'Nama Sekolah', 'Kab/Kota', 'Status Sekolah', 'Tahun Lulus', 'Jumlah Lulusan', 'Sudah Mengisi', 'Belum Mengisi', 'Persen Pengisian'];
            $rows = (function () use ($q, $sekolah, $alumniByTahun) {
                $i = 0;
                foreach ($q->cursor() as $r) {
                    $i++;
                    $lul = (int) $r->jumlah_lulusan;
                    $isi = (int) ($alumniByTahun[$r->tahun_lulus] ?? 0);
                    $belum = max(0, $lul - $isi);
                    $pct = $lul > 0 ? number_format(min(100, round($isi / $lul * 100, 1)), 1, ',', '.') . '%' : '0%';
                    yield [$i, $sekolah->NPSN, $sekolah->NAMA_SEKOLAH, $sekolah->KAB_KOTA, $sekolah->STATUS, $r->tahun_lulus, $lul, $isi, $belum, $pct];
                }
            })();
            $filename = 'bkk-tracer-' . $npsn . '-' . self::slug($sekolah->NAMA_SEKOLAH) . '-' . date('Y-m-d') . '.xlsx';
            $path = XlsxStream::write($headers, $rows, $def['label']);

            return response()->download($path, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        }

        $query = DB::table($def['table'])->where('npsn', $npsn);
        $this->applyFilters($query, $widget, $request);
        $query->orderBy('id');

        [$modHeaders, $extract] = $this->kolomModul($widget);
        $headers = array_merge(['No', 'NPSN', 'Nama Sekolah', 'Kab/Kota', 'Status Sekolah'], $modHeaders);

        $rows = (function () use ($query, $sekolah, $extract) {
            $i = 0;
            foreach ($query->cursor() as $r) {
                $i++;
                $base = [$i, $sekolah->NPSN, $sekolah->NAMA_SEKOLAH, $sekolah->KAB_KOTA, $sekolah->STATUS];
                foreach ($extract as $fn) {
                    $base[] = $fn($r);
                }
                yield $base;
            }
        })();

        $filename = 'bkk-' . $widget . '-' . $npsn . '-' . self::slug($sekolah->NAMA_SEKOLAH) . '-' . date('Y-m-d') . '.xlsx';
        $path = XlsxStream::write($headers, $rows, $def['label']);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private static function slug(string $s): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-') ?: 'data';
    }

    /**
     * Filter yang sama dengan halaman detail sekolah.
     */
    private function applyFilters($base, string $widget, Request $request): void
    {
        $search = trim((string) $request->query('search', ''));

        if ($widget === 'tracer') {
            if ($search !== '') {
                ctype_digit($search) ? $base->where('tahun_lulus', (int) $search) : $base->whereRaw('1 = 0');
            }
        } elseif ($widget === 'ptk') {
            $key = (string) $request->query('status', '');
            if ($key === 'pppk') {
                $base->where('status_kepegawaian', 'PPPK');
            } elseif ($key === 'pppk-paruh') {
                $base->where('status_kepegawaian', 'PPPK Paruh Waktu');
            } elseif ($key === 'asn') {
                $base->whereIn('status_kepegawaian', ['PNS', 'ASN']);
            } elseif ($key === 'honor') {
                $base->where('status_kepegawaian', 'like', '%Honor%');
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%")
                        ->orWhere('nuptk', 'like', "%{$search}%");
                });
            }
        } elseif ($widget === 'siswa') {
            $kelas = (string) $request->query('kelas', '');
            $jk = (string) $request->query('jk', '');
            if ($kelas !== '') {
                $base->where('kelas', $kelas);
            }
            if ($jk !== '') {
                $base->where('jk', $jk);
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%");
                });
            }
        } elseif ($widget === 'pkl') {
            $status = (string) $request->query('status', '');
            if ($status !== '') {
                $base->where('status', $status);
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_peserta', 'like', "%{$search}%")->orWhere('nama_industri', 'like', "%{$search}%");
                });
            }
        } elseif ($widget === 'industri') {
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_industri', 'like', "%{$search}%")->orWhere('bidang_usaha', 'like', "%{$search}%");
                });
            }
        } elseif ($widget === 'mou') {
            $nomor = (string) $request->query('nomor', 'semua');
            if ($nomor === 'ada') {
                $base->whereNotNull('nomor_mou')->whereRaw("TRIM(nomor_mou) NOT IN ('', '-')");
            } elseif ($nomor === 'belum') {
                $base->where(fn ($w) => $w->whereNull('nomor_mou')->orWhereRaw("TRIM(nomor_mou) IN ('', '-')"));
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_dudi', 'like', "%{$search}%")->orWhere('nomor_mou', 'like', "%{$search}%");
                });
            }
        } elseif ($widget === 'alumni') {
            $status = (string) $request->query('status', '');
            $tahun = (string) $request->query('tahun', '');
            if ($status === 'kosong') {
                $base->where(fn ($w) => $w->whereNull('status')->orWhere('status', ''));
            } elseif ($status !== '') {
                $base->where('status', $status);
            }
            if ($tahun !== '') {
                $base->where('tahun_lulus', $tahun);
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_alumni', 'like', "%{$search}%")->orWhere('nama_perusahaan', 'like', "%{$search}%");
                });
            }
        } elseif ($widget === 'prestasi') {
            $kategori = (string) $request->query('kategori', '');
            if ($kategori !== '') {
                $base->where('kategori', $kategori);
            }
            if ($search !== '') {
                $base->where(function ($q) use ($search) {
                    $q->where('nama_siswa', 'like', "%{$search}%")->orWhere('nama_lomba', 'like', "%{$search}%");
                });
            }
        }
    }

    /**
     * Header + pengambil nilai kolom modul untuk export (sama dengan kolom di tabel detail).
     *
     * @return array{0: array<int,string>, 1: array<int, \Closure>}
     */
    private function kolomModul(string $widget): array
    {
        return match ($widget) {
            'ptk' => [[
                'Nama', 'NIP', 'NUPTK', 'JK', 'Status kepegawaian', 'Jenis PTK', 'Mengajar',
            ], [
                fn ($r) => ($r->nama ?: '-') . ((int) ($r->is_dummy ?? 0) === 1 ? ' [dummy]' : ''),
                fn ($r) => $r->nip ?: '-',
                fn ($r) => $r->nuptk ?: '-',
                fn ($r) => $r->jk ?: '-',
                fn ($r) => $r->status_kepegawaian ?: '-',
                fn ($r) => $r->jenis_ptk ?: '-',
                fn ($r) => $r->mengajar ?: '-',
            ]],
            'siswa' => [[
                'Nama', 'NISN', 'JK', 'Kelas', 'Rombel', 'Konsentrasi',
            ], [
                fn ($r) => $r->nama ?: '-',
                fn ($r) => $r->nisn ?: '-',
                fn ($r) => $r->jk ?: '-',
                fn ($r) => $r->kelas ?: '-',
                fn ($r) => $r->rombel ?: '-',
                fn ($r) => $r->konsentrasi_keahlian ?: '-',
            ]],
            'pkl' => [[
                'Nama peserta', 'Kelas', 'Industri', 'Periode', 'Pembimbing', 'Status',
            ], [
                fn ($r) => $r->nama_peserta ?: '-',
                fn ($r) => $r->kelas ?: '-',
                fn ($r) => $r->nama_industri ?: '-',
                fn ($r) => trim(($r->tanggal_mulai ?: '-') . ' s.d. ' . ($r->tanggal_selesai ?: '-')),
                fn ($r) => $r->nama_pembimbing_1 ?: '-',
                fn ($r) => $r->status ?: '-',
            ]],
            'industri' => [[
                'Nama industri', 'Bidang usaha', 'Kecamatan', 'Kelurahan', 'Telepon', 'Email',
            ], [
                fn ($r) => $r->nama_industri ?: '-',
                fn ($r) => $r->bidang_usaha ?: '-',
                fn ($r) => $r->kecamatan ?: '-',
                fn ($r) => $r->kelurahan ?: '-',
                fn ($r) => $r->no_telepon_industri ?: '-',
                fn ($r) => $r->email_industri ?: '-',
            ]],
            'mou' => [[
                'Mitra', 'Jenis kerjasama', 'Nomor MoU', 'Periode', 'Contact person',
            ], [
                fn ($r) => $r->nama_dudi ?: '-',
                fn ($r) => $r->jenis_kerjasama ?: '-',
                fn ($r) => $r->nomor_mou ?: '-',
                fn ($r) => trim(($r->tgl_mulai ?: '-') . ' s.d. ' . ($r->tgl_selesai ?: '-')),
                fn ($r) => $r->contact_person ?: '-',
            ]],
            'alumni' => [[
                'Nama alumni', 'Tahun lulus', 'Status', 'Perusahaan / PT', 'Posisi / jurusan',
            ], [
                fn ($r) => $r->nama_alumni ?: '-',
                fn ($r) => $r->tahun_lulus ?: '-',
                fn ($r) => $r->status ?: '-',
                fn ($r) => $r->nama_perusahaan ?: ($r->nama_pt ?: '-'),
                fn ($r) => $r->posisi ?: ($r->jurusan ?: '-'),
            ]],
            'prestasi' => [[
                'Nama siswa', 'Lomba', 'Tahun', 'Kategori', 'Tingkat', 'Juara',
            ], [
                fn ($r) => $r->nama_siswa ?: '-',
                fn ($r) => $r->nama_lomba ?: '-',
                fn ($r) => $r->tahun ?: '-',
                fn ($r) => $r->kategori ?: '-',
                fn ($r) => $r->tingkat_lomba ?: '-',
                fn ($r) => $r->juara ?: '-',
            ]],
            default => [[], []],
        };
    }
}

