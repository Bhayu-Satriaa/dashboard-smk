<?php

namespace App\Http\Controllers;

use App\Support\DapodikSheetImporter;
use App\Support\DapodikSheetRegistry;
use App\Support\Berkas;
use App\Support\FileTahunDetector;
use App\Support\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Satu controller untuk semua sheet dapodik: daftar, detail, dan impor.
 * Definisi kolom ada di DapodikSheetRegistry.
 */
class DapodikModuleController extends Controller
{
    public const MODULES = ['mou-kerjasama', 'kompetensi-keahlian', 'data-guru', 'rombel', 'profil-sekolah'];

    public function index(Request $request, string $modul)
    {
        $def = $this->definition($modul);
        $npsn = auth()->user()->npsn;
        $search = trim((string) $request->query('search'));

        $tahunList = $this->tahunTersedia($def['table'], $npsn);
        $tahun = TahunAjaran::normal((string) $request->query('tahun', ''))
            ?? ($tahunList !== [] ? $tahunList[count($tahunList) - 1] : TahunAjaran::berjalan());

        \App\Support\Visibilitas::filter(DB::table($def['table'])->where('npsn', $npsn), $def['table'], $npsn);

        if (Schema::hasColumn($def['table'], 'tahun_ajaran')) {
            $query->where('tahun_ajaran', $tahun);
        }

        // Filter status kepegawaian khusus halaman Data Guru (PTK).
        $statusFilter = (string) $request->query('status', '');
        $statusOpsi = [];

        if ($modul === 'data-guru') {
            $statusOpsi = [
                'pppk' => 'PPPK',
                'pppk-paruh' => 'PPPK Paruh Waktu',
                'asn' => 'ASN / PNS',
                'honor' => 'Honor',
            ];

            if ($statusFilter === 'pppk') {
                $query->where('status_kepegawaian', 'PPPK');
            } elseif ($statusFilter === 'pppk-paruh') {
                $query->where('status_kepegawaian', 'PPPK Paruh Waktu');
            } elseif ($statusFilter === 'asn') {
                $query->whereIn('status_kepegawaian', ['PNS', 'ASN']);
            } elseif ($statusFilter === 'honor') {
                $query->where('status_kepegawaian', 'like', '%Honor%');
            } elseif ($statusFilter !== '') {
                $statusFilter = '';
            }
        }

        // Filter jenis PTK (Guru / Tenaga Kependidikan) untuk widget halaman Data PTK.
        $jenisFilter = (string) $request->query('jenis', '');
        if ($modul === 'data-guru') {
            if ($jenisFilter === 'guru') {
                $query->where('jenis_ptk', 'Guru');
            } elseif ($jenisFilter === 'tendik') {
                $query->where('jenis_ptk', 'Tenaga Kependidikan');
            } else {
                $jenisFilter = '';
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search, $def) {
                foreach ($def['search'] as $field) {
                    $q->orWhere($field, 'like', "%{$search}%");
                }
            });
        }

        $first = array_key_first($def['list']);
        $sortField = $def['list'][$first];

        // Jumlah dokumen MoU per mitra + ringkasan (punya/belum) untuk modul MoU.
        $dokumenPerMitra = [];
        $ringkasDokumen = null;
        $modeMou = null;
        if ($modul === 'mou-kerjasama') {
            $dokumenPerMitra = DB::table('mou_dokumen')
                ->where('npsn', $npsn)
                ->selectRaw('nama_dudi, COUNT(*) c')
                ->groupBy('nama_dudi')
                ->pluck('c', 'nama_dudi')
                ->all();

            $basis = (clone $query)->count();

            // "punya MoU" = nomor_mou terisi (bukan NULL, bukan '', bukan '-')
            $punyaNomor = (clone $query)
                ->whereNotNull('nomor_mou')
                ->whereRaw("TRIM(nomor_mou) NOT IN ('', '-')")
                ->count();

            $ringkasDokumen = [
                'total' => $basis,
                'punya' => $punyaNomor,
                'belum' => max(0, $basis - $punyaNomor),
                'berkas' => array_sum($dokumenPerMitra),
            ];

            // filter ?mou=ada (default) | belum | semua
            $modeMou = (string) request()->query('mou', 'ada');
            if ($modeMou === 'semua') {
                // tidak difilter
            } elseif ($modeMou === 'belum') {
                $query->where(fn ($w) => $w->whereNull('nomor_mou')->orWhereRaw("TRIM(nomor_mou) IN ('', '-')"));
            } else {
                $modeMou = 'ada';
                $query->whereNotNull('nomor_mou')->whereRaw("TRIM(nomor_mou) NOT IN ('', '-')");
            }
        }

        $data = $query->orderBy($sortField)->paginate(20)->appends(['search' => $search, 'mou' => request('mou'), 'status' => $statusFilter, 'jenis' => $jenisFilter]);

        // Widget ringkasan Data PTK: total & pecah per jenis/status (untuk tahun terpilih).
        $widgetPtk = null;
        if ($modul === 'data-guru' && $def['table'] === 'dapodik_ptk') {
            \App\Support\Visibilitas::filter(DB::table('dapodik_ptk')->where('npsn', $npsn), 'dapodik_ptk', $npsn);
            if (Schema::hasColumn('dapodik_ptk', 'tahun_ajaran')) {
                $wq->where('tahun_ajaran', $tahun);
            }
            $widgetPtk = [
                'total' => (clone $wq)->count(),
                'guru' => (clone $wq)->where('jenis_ptk', 'Guru')->count(),
                'tendik' => (clone $wq)->where('jenis_ptk', 'Tenaga Kependidikan')->count(),
                'pppk' => (clone $wq)->where('status_kepegawaian', 'PPPK')->count(),
                'pppk_paruh' => (clone $wq)->where('status_kepegawaian', 'PPPK Paruh Waktu')->count(),
                'asn' => (clone $wq)->whereIn('status_kepegawaian', ['PNS', 'ASN'])->count(),
                'honor' => (clone $wq)->where('status_kepegawaian', 'like', '%Honor%')->count(),
            ];
        }

        return view('dapodik.index', [
            'widgetPtk' => $widgetPtk,
            'jenisFilter' => $jenisFilter,
            'ringkasDokumen' => $ringkasDokumen,
            'modeMou' => $modeMou ?? null,
            'def' => $def,
            'slug' => $modul,
            'data' => $data,
            'search' => $search,
            'tahun' => $tahun,
            'tahunList' => $tahunList,
            'statusFilter' => $statusFilter,
            'statusOpsi' => $statusOpsi,
            'dokumenPerMitra' => $dokumenPerMitra,
        ]);
    }

    public function show(string $modul, int $id)
    {
        $def = $this->definition($modul);
        $item = DB::table($def['table'])
            ->where('npsn', auth()->user()->npsn)
            ->find($id);

        abort_if($item === null, 404);

        return view('dapodik.show', [
            'def' => $def,
            'slug' => $modul,
            'item' => $item,
            'groups' => $this->groups($def, $item),
            'related' => $this->related($modul, $item),
            'dokumenMou' => $modul === 'mou-kerjasama' ? $this->dokumenMou($item) : collect(),
            'meta' => $this->meta($def, $item),
            'raw' => $this->raw($item),
        ]);
    }

    /* ------------------------------------------------------------ impor --- */

    public function importForm(Request $request, string $kind)
    {
        $this->assertKind($kind);

        return view('dapodik.import', [
            'kind' => $kind,
            'tahun' => TahunAjaran::normal((string) $request->query('tahun', '')) ?? TahunAjaran::berjalan(),
            'tahunList' => TahunAjaran::daftar(6),
            'sheets' => array_map(
                fn ($slug) => DapodikSheetRegistry::get($slug),
                DapodikSheetRegistry::forFile($kind)
            ),
        ]);
    }

    public function importPreview(Request $request, string $kind)
    {
        $this->assertKind($kind);

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:20480',
        ], [
            'file.mimes' => 'File harus .xlsx atau .xls hasil unduhan dapodik.',
        ]);

        $tahun = TahunAjaran::normal((string) $request->input('tahun', '')) ?? TahunAjaran::berjalan();
        $npsnAuth = auth()->user()->npsn;
        $hashFile = \App\Support\RiwayatUpload::hashFile($request->file('file')->getPathname());
        $namaFile = $request->file('file')->getClientOriginalName();
        $jenisUpload = $kind === 'profil' ? 'profil_sekolah' : 'data_sekolah';

        if ($prev = \App\Support\RiwayatUpload::hashSama($npsnAuth, $hashFile)) {
            \App\Support\RiwayatUpload::catat($npsnAuth, $jenisUpload, [
                'nama_file' => $namaFile,
                'hash_file' => $hashFile,
                'tahun_ajaran' => $tahun,
                'status' => 'duplikat',
                'catatan' => 'Cut off: file identik dengan unggahan #' . $prev->id,
            ]);

            return back()->withErrors([
                'file' => 'Cut off: file ini identik dengan unggahan sebelumnya (' . $prev->nama_file . ', '
                    . \Illuminate\Support\Carbon::parse($prev->created_at)->format('d/m/Y H:i') . '). Data tidak diproses.',
            ]);
        }

        // Tahun menurut tanggal unduh file. Bisa berbeda dari tahun yang dipilih
        // kalau file lama baru diunduh sekarang, jadi hanya jadi peringatan.
        $tahunFile = FileTahunDetector::tahunAjaranDapodik($request->file('file')->getPathname());

        $path = $request->file('file')->store('dapodik/tmp', 'local');
        session([
            "dapodik.upload.{$kind}" => $path,
            "dapodik.tahun.{$kind}" => $tahun,
            "dapodik.tahun_file.{$kind}" => $tahunFile,
            "dapodik.hash.{$kind}" => $hashFile,
            "dapodik.nama.{$kind}" => $namaFile,
        ]);

        $abs = Storage::disk('local')->path($path);
        $npsn = auth()->user()->npsn;
        $results = [];

        \App\Support\DapodikSheetRegistry::$tahunKonteks = $tahun;

        foreach (DapodikSheetRegistry::forFile($kind) as $slug) {
            $def = DapodikSheetRegistry::get($slug);
            try {
                $read = DapodikSheetImporter::read($abs, $slug, $tahun);
                $results[] = [
                    'slug' => $slug,
                    'label' => $def['label'],
                    'ok' => true,
                    'sheet' => $read['sheet'],
                    'valid' => count($read['rows']),
                    'errors' => count($read['errors']),
                    'matched' => $read['matched'],
                    'old' => $this->hitungLama($def['table'], $npsn, $tahun),
                ];
            } catch (\Throwable $e) {
                $results[] = [
                    'slug' => $slug,
                    'label' => $def['label'],
                    'ok' => false,
                    'message' => $e->getMessage(),
                    'old' => $this->hitungLama($def['table'], $npsn, $tahun),
                ];
            }
        }

        return view('dapodik.preview', [
            'kind' => $kind,
            'tahun' => $tahun,
            'tahunFile' => $tahunFile,
            'file' => $request->file('file')->getClientOriginalName(),
            'results' => $results,
        ]);
    }

    public function importStore(string $kind)
    {
        $this->assertKind($kind);

        $path = session("dapodik.upload.{$kind}");
        abort_if(!$path || !Storage::disk('local')->exists($path), 419, 'Sesi unggah berakhir. Ulangi unggah file.');

        $tahun = session("dapodik.tahun.{$kind}") ?? TahunAjaran::berjalan();
        $tahunFile = session("dapodik.tahun_file.{$kind}");
        $hashFile = session("dapodik.hash.{$kind}");
        $namaFile = session("dapodik.nama.{$kind}");

        if ($tahunFile !== null && $tahunFile !== $tahun && !request()->boolean('konfirmasi_tahun')) {
            return back()->withErrors([
                'konfirmasi_tahun' => "File ini bertanda tahun ajaran {$tahunFile}, sedangkan Anda mengimpor ke {$tahun}. "
                    . 'Centang konfirmasi bila data ini memang untuk tahun ajaran tersebut.',
            ]);
        }

        $abs = Storage::disk('local')->path($path);
        $npsn = auth()->user()->npsn;
        $jenisUpload = $kind === 'profil' ? 'profil_sekolah' : 'data_sekolah';

        if ($hashFile && ($prev = \App\Support\RiwayatUpload::hashSama($npsn, $hashFile))) {
            Storage::disk('local')->delete($path);
            session()->forget(["dapodik.upload.{$kind}", "dapodik.tahun.{$kind}", "dapodik.tahun_file.{$kind}", "dapodik.hash.{$kind}", "dapodik.nama.{$kind}"]);

            return redirect()->route('upload.index')->withErrors([
                'file' => 'Cut off: file ini identik dengan unggahan #' . $prev->id . '. Data tidak diproses.',
            ]);
        }

        $riwayatId = \App\Support\RiwayatUpload::catat($npsn, $jenisUpload, [
            'nama_file' => $namaFile,
            'hash_file' => $hashFile,
            'tahun_ajaran' => $tahun,
            'status' => 'berhasil',
            'meta' => json_encode(['kind' => $kind]),
        ]);

        $saved = [];
        $failed = [];
        $totalDisimpan = 0;
        $totalDuplikat = 0;
        $totalBaris = 0;
        $semuaDuplikat = true;

        foreach (DapodikSheetRegistry::forFile($kind) as $slug) {
            $def = DapodikSheetRegistry::get($slug);
            try {
                $cutoff = null;
                $read = DapodikSheetImporter::import($abs, $slug, $npsn, $tahun, $cutoff, $riwayatId);
                $totalDisimpan += (int) $read['saved'];
                $totalBaris += (int) ($cutoff['total'] ?? 0);
                $totalDuplikat += (int) ($cutoff['duplikat'] ?? 0);
                if (($cutoff['total'] ?? 0) > 0 && empty($cutoff['semua_duplikat']) || (int) $read['saved'] > 0) {
                    $semuaDuplikat = false;
                }
                $ket = number_format($read['saved'], 0, ',', '.') . ' baris';
                if (($cutoff['duplikat'] ?? 0) > 0) {
                    $ket .= ' (' . number_format($cutoff['duplikat'], 0, ',', '.') . ' duplikat dilewati)';
                }
                $saved[] = $def['label'] . ': ' . $ket;
            } catch (\Throwable $e) {
                $failed[] = $def['label'] . ' — ' . $e->getMessage();
            }
        }

        Storage::disk('local')->delete($path);
        session()->forget(["dapodik.upload.{$kind}", "dapodik.tahun.{$kind}", "dapodik.tahun_file.{$kind}", "dapodik.hash.{$kind}", "dapodik.nama.{$kind}"]);

        if ($semuaDuplikat && $totalDuplikat > 0 && $totalDisimpan === 0 && $failed === []) {
            \Illuminate\Support\Facades\DB::table('riwayat_upload')->where('id', $riwayatId)->update([
                'status' => 'duplikat',
                'jumlah_baris' => 0,
                'jumlah_duplikat' => $totalDuplikat,
                'jumlah_dilewati' => $totalDuplikat,
                'catatan' => 'Cut off: semua ' . $totalDuplikat . ' baris identik dengan data lama tahun ' . $tahun,
                'updated_at' => now(),
            ]);

            return redirect()->route('upload.index')->withErrors([
                'file' => 'Cut off: semua ' . $totalDuplikat . ' baris identik dengan data lama tahun ajaran ' . $tahun . '. Tidak ada data yang disimpan.',
            ]);
        }

        $statusUpload = $totalDuplikat > 0 ? 'sebagian' : ($failed !== [] ? 'gagal' : 'berhasil');
        \Illuminate\Support\Facades\DB::table('riwayat_upload')->where('id', $riwayatId)->update([
            'jumlah_baris' => $totalDisimpan,
            'jumlah_duplikat' => $totalDuplikat,
            'jumlah_dilewati' => $totalDuplikat,
            'status' => $statusUpload,
            'catatan' => trim(($totalDuplikat > 0 ? $totalDuplikat . ' duplikat dilewati' : '') . ($failed !== [] ? ' · gagal: ' . implode('; ', $failed) : '')),
            'updated_at' => now(),
        ]);

        if ($kind === 'sekolah') {
            $link = \App\Support\PklSiswaLinker::sync($npsn);
            if ($link['cocok'] > 0 || $link['tanpa_siswa'] > 0) {
                $saved[] = "PKL tersambung: {$link['cocok']} cocok"
                    . ($link['tanpa_siswa'] > 0 ? ", {$link['tanpa_siswa']} tanpa data siswa" : '');
            }
        }

        $message = "Impor tahun ajaran {$tahun} selesai. " . implode(' · ', $saved);
        if ($failed !== []) {
            $message .= ' | Gagal: ' . implode('; ', $failed);
        }
        if ($totalDuplikat > 0) {
            session()->flash('warning', "Cut off: {$totalDuplikat} baris identik dengan data lama dilewati.");
        }

        return redirect()->route('upload.index')->with('success', $message);
    }

    /* ----------------------------------------------------------- helper --- */

    private function definition(string $modul): array
    {
        abort_unless(in_array($modul, self::MODULES, true), 404);
        $def = DapodikSheetRegistry::get($modul);
        abort_if($def === null, 404);

        return $def;
    }

    /** @return array<int, string> */
    private function tahunTersedia(string $table, string $npsn): array
    {
        if (!Schema::hasColumn($table, 'tahun_ajaran')) {
            return [];
        }

        return DB::table($table)
            ->where('npsn', $npsn)
            ->whereNotNull('tahun_ajaran')
            ->distinct()
            ->orderBy('tahun_ajaran')
            ->pluck('tahun_ajaran')
            ->all();
    }

    private function hitungLama(string $table, string $npsn, string $tahun): int
    {
        $q = DB::table($table)->where('npsn', $npsn);

        return Schema::hasColumn($table, 'tahun_ajaran')
            ? $q->where('tahun_ajaran', $tahun)->count()
            : $q->count();
    }

    private function assertKind(string $kind): void
    {
        abort_unless(in_array($kind, ['sekolah', 'profil'], true), 404);
    }

    /**
     * Dokumen MoU disimpan di tabel terpisah (mou_dokumen) supaya tidak hilang
     * saat file dapodik diimpor ulang.
     */
    private function dokumenMou(object $item)
    {
        return DB::table('mou_dokumen')
            ->where('npsn', $item->npsn)
            ->where('nama_dudi', $item->nama_dudi)
            ->where(function ($q) use ($item) {
                $q->where('nomor_mou', $item->nomor_mou ?? '')->orWhereNull('nomor_mou');
            })
            ->orderByDesc('created_at')
            ->get();
    }

    public function unggahDokumenMou(Request $request, int $id)
    {
        $item = DB::table('mou_kerjasama')
            ->where('npsn', auth()->user()->npsn)
            ->find($id);

        abort_if($item === null, 404);

        $request->validate([
            'dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'dokumen.required' => 'Pilih file dokumen MoU dulu.',
            'dokumen.mimes' => 'Dokumen harus PDF atau gambar (jpg/png).',
            'dokumen.max' => 'Ukuran dokumen maksimal 10 MB.',
        ]);

        $path = Berkas::simpan($request->file('dokumen'), 'mou');

        DB::table('mou_dokumen')->insert([
            'npsn' => $item->npsn,
            'nama_dudi' => $item->nama_dudi,
            'nomor_mou' => $item->nomor_mou,
            'dokumen' => $path,
            'nama_asli' => $request->file('dokumen')->getClientOriginalName(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Dokumen MoU berhasil diunggah.');
    }

    /**
     * Tautan antar halaman: MoU menunjuk ke industri mitra yang sama namanya.
     * PKL tidak punya NISN, jadi relasi ke siswa dikerjakan di halaman PKL.
     */
    private function related(string $modul, object $item): ?array
    {
        if ($modul !== 'mou-kerjasama' || empty($item->nama_dudi)) {
            return null;
        }

        $industri = DB::table('data_industri')
            ->where('npsn', $item->npsn)
            ->where('nama_industri', $item->nama_dudi)
            ->select('id', 'nama_industri')
            ->first();

        return $industri === null ? null : [
            'label' => 'Data industri',
            'text' => $industri->nama_industri,
            'url' => route('data-industri.edit', $industri->id),
        ];
    }

    /** Baris identitas singkat di bawah judul: 3 kolom pertama yang terisi. */
    private function meta(array $def, object $item): array
    {
        $meta = [];
        foreach (array_slice(array_values($def['list']), 1) as $field) {
            $value = $item->{$field} ?? null;
            if ($value === null || $this->isBlank((string) $value)) {
                continue;
            }
            $meta[] = $this->display($field, $value);
            if (count($meta) === 3) {
                break;
            }
        }

        return $meta;
    }

    private function groups(array $def, object $item): array
    {
        $groups = [];
        foreach ($def['detail'] as $title => $fields) {
            $rows = [];
            foreach ($fields as $label => $field) {
                $value = $item->{$field} ?? null;
                if ($value === null || $this->isBlank((string) $value)) {
                    continue;
                }
                $rows[] = [
                    'label' => $label,
                    'value' => $this->display($field, $value),
                    'chips' => $this->chips($field, $value),
                    'mono' => in_array($field, ['nuptk', 'nik', 'nip', 'nomor_mou', 'no_mou', 'npwp', 'npwp_dudi', 'no_telepon_industri', 'telp_kantor', 'telp_contact', 'fax', 'kode_pos'], true),
                ];
            }
            if ($rows !== []) {
                $groups[$title] = $rows;
            }
        }

        return $groups;
    }

    /**
     * Kolom yang isinya daftar dipisah koma (mapel, kompetensi, tugas tambahan)
     * lebih mudah dibaca sebagai chip daripada satu paragraf panjang.
     *
     * @return array<int, string>
     */
    private function chips(string $field, $value): array
    {
        $listFields = ['mengajar', 'kompetensi', 'tugas_tambahan'];

        if (!in_array($field, $listFields, true)) {
            return [];
        }

        $parts = array_filter(array_map('trim', explode(',', (string) $value)), fn ($v) => $v !== '');

        return count($parts) > 1 ? array_values($parts) : [];
    }

    private function display(string $field, $value): string
    {
        if (str_starts_with($field, 'tanggal') || str_starts_with($field, 'tgl_') || $field === 'tmt_kerja') {
            return $this->tanggal((string) $value);
        }

        if (in_array($field, ['besar_bantuan', 'dana_pendamping'], true)) {
            return 'Rp ' . number_format((float) $value, 0, ',', '.');
        }

        if (in_array($field, ['jjm', 'total_jjm', 'jam_tugas_tambahan'], true)) {
            return is_numeric($value) ? rtrim(rtrim(number_format((float) $value, 1, ',', '.'), '0'), ',') . ' jam' : (string) $value;
        }

        if ($field === 'jk') {
            return match (strtoupper(trim((string) $value))) {
                'L' => 'Laki-laki',
                'P' => 'Perempuan',
                default => (string) $value,
            };
        }

        return (string) $value;
    }

    /** Tanggal satu format: 9 Januari 1996. */
    private function tanggal(string $value): string
    {
        $ts = strtotime($value);
        if (!$ts) {
            return $value;
        }

        static $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }

    private function raw(object $item): array
    {
        $json = $item->raw_json ?? null;
        if (!$json) {
            return [];
        }
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return [];
        }

        // "No" hanya nomor baris excel, bukan identitas data.
        unset($decoded['No']);

        return array_filter($decoded, fn ($v) => !is_scalar($v) || !$this->isBlank((string) $v));
    }

    /** Nilai pengisi dari excel seperti "-", "-,-,-", atau "0" untuk kolom teks. */
    private function isBlank(string $value): bool
    {
        return trim($value) === '' || preg_match('/^[\-,\.\s]+$/', $value) === 1;
    }
}
