<?php

namespace App\Http\Controllers;

use App\Support\RiwayatUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Riwayat Upload Data (operator sekolah):
 * - daftar semua unggahan + hasil cut off (duplikat)
 * - toggle tampilkan / sembunyikan data hasil batch unggahan
 */
class RiwayatUploadController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $query = DB::table('riwayat_upload')->where('npsn', $npsn);

        $jenis = (string) $request->query('jenis', '');
        if ($jenis !== '' && isset(RiwayatUpload::JENIS[$jenis])) {
            $query->where('jenis', $jenis);
        }

        $status = (string) $request->query('status', '');
        if (in_array($status, ['berhasil', 'sebagian', 'duplikat', 'gagal'], true)) {
            $query->where('status', $status);
        }

        $tahun = (string) $request->query('tahun', '');
        if ($tahun !== '') {
            $query->where('tahun_ajaran', 'like', '%' . $tahun . '%');
        }

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_file', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        $riwayat = $query->orderByDesc('id')->paginate(15)->appends($request->query());

        $semua = DB::table('riwayat_upload')->where('npsn', $npsn);
        $ringkasan = [
            'total_upload' => (clone $semua)->count(),
            'total_baris' => (int) (clone $semua)->whereIn('status', ['berhasil', 'sebagian'])->sum('jumlah_baris'),
            'total_duplikat' => (int) (clone $semua)->sum('jumlah_duplikat'),
            'total_ditolak' => (clone $semua)->where('status', 'duplikat')->count(),
            'tahun' => DB::table('riwayat_upload')->where('npsn', $npsn)
                ->whereNotNull('tahun_ajaran')->where('tahun_ajaran', '!=', '')
                ->distinct()->orderByDesc('tahun_ajaran')->pluck('tahun_ajaran')->all(),
            'jumlah_sembunyi' => (clone $semua)->where('ditampilkan', 0)->count(),
        ];

        return view('riwayat-upload.index', [
            'riwayat' => $riwayat,
            'ringkasan' => $ringkasan,
            'jenis' => $jenis,
            'status' => $status,
            'tahun' => $tahun,
            'search' => $search,
            'jenisList' => RiwayatUpload::JENIS,
        ]);
    }

    public function toggle(Request $request, int $id)
    {
        $npsn = auth()->user()->npsn;
        $row = DB::table('riwayat_upload')->where('npsn', $npsn)->where('id', $id)->first();
        abort_if($row === null, 404);

        $baru = $row->ditampilkan ? 0 : 1;
        DB::table('riwayat_upload')->where('id', $id)->update([
            'ditampilkan' => $baru,
            'updated_at' => now(),
        ]);

        $label = RiwayatUpload::JENIS[$row->jenis] ?? $row->jenis;
        $pesan = $baru
            ? "Data hasil unggahan {$label} ({$row->tahun_ajaran}) sekarang DITAMPILKAN di dashboard & laporan."
            : "Data hasil unggahan {$label} ({$row->tahun_ajaran}) sekarang DISEMBUNYIKAN dari dashboard & laporan. Data tidak dihapus, bisa ditampilkan lagi kapan saja.";

        return redirect()->route('riwayat-upload.index')->with('success', $pesan);
    }
}
