<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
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

        $sekolahAll = DB::table('tabel_sekolah')
            ->select('NPSN', 'NAMA_SEKOLAH', 'STATUS', 'KAB_KOTA')
            ->orderBy('NAMA_SEKOLAH')
            ->get();

        // Jumlah baris per NPSN dalam 1 query
        $perNpsn = collect();
        if ($def['table'] !== null) {
            $perNpsn = DB::table($def['table'])
                ->selectRaw('npsn, count(*) as n')
                ->groupBy('npsn')
                ->pluck('n', 'npsn');
        }

        $hitungSekolah = function ($s) use ($def, $perNpsn): int {
            if ($def['table'] === null) {
                return 1;
            }

            return (int) ($perNpsn[$s->NPSN] ?? 0);
        };

        // Rekap per kab/kota (selalu semua kota, yang aktif ditandai)
        $perKota = $sekolahAll->groupBy('KAB_KOTA')->map(function ($rows) use ($hitungSekolah) {
            return [
                'sekolah' => $rows->count(),
                'jumlah' => $rows->sum(fn ($s) => $hitungSekolah($s)),
            ];
        })->sortByDesc('jumlah');

        $sekolahKota = $kotaAktif === ''
            ? collect()
            : $sekolahAll->where('KAB_KOTA', $kotaAktif)
                ->map(fn ($s) => ['npsn' => $s->NPSN, 'nama' => $s->NAMA_SEKOLAH, 'status' => $s->STATUS, 'jumlah' => $hitungSekolah($s)])
                ->sortByDesc('jumlah')
                ->values();

        $totalProvinsi = $perKota->sum('jumlah');
        $totalTampil = $kotaAktif === '' ? $totalProvinsi : ($perKota[$kotaAktif]['jumlah'] ?? 0);

        return view('super-admin.widget.index', [
            'def' => $def,
            'kotaAktif' => $kotaAktif,
            'perKota' => $perKota,
            'sekolahKota' => $sekolahKota,
            'totalProvinsi' => $totalProvinsi,
            'totalTampil' => $totalTampil,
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
            'ptk' => 'Data Guru & Tenaga Kependidikan',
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
            $statusAda = DB::table($table)->where('npsn', $npsn)->whereNotNull('status')->select('status')->distinct()->orderBy('status')->pluck('status');
            $statusAktif = (string) $request->query('status', '');
            $tahunAktif = (string) $request->query('tahun', '');
            $tahunAda = DB::table($table)->where('npsn', $npsn)->whereNotNull('tahun_lulus')->distinct()->orderBy('tahun_lulus')->pluck('tahun_lulus');

            $chips[] = ['label' => 'Semua', 'count' => (clone $base)->count(), 'url' => $request->fullUrlWithQuery(['status' => null, 'tahun' => null]), 'active' => $statusAktif === '' && $tahunAktif === ''];
            foreach ($statusAda as $st) {
                $aktif = $statusAktif === $st;
                $chips[] = [
                    'label' => $st,
                    'count' => (clone $base)->where('status', $st)->count(),
                    'url' => $aktif ? $request->fullUrlWithQuery(['status' => null]) : $request->fullUrlWithQuery(['status' => $st]),
                    'active' => $aktif,
                ];
            }
            if ($statusAktif !== '') {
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
}
