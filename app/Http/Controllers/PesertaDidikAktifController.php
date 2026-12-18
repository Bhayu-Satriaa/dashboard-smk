<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikAktif;
use App\Support\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PesertaDidikAktifController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $kompetensiFilter = $request->query('konsentrasi');
        $kelasFilter = $request->query('kelas');
        $jkFilter = $request->query('jk');
        $rombelFilter = $request->query('rombel');
        $search = $request->query('search');
        $sortField = $request->query('sort', 'nama');
        $sortDir = $request->query('dir', 'asc');

        $allowedSorts = ['nama', 'nisn', 'nipd', 'kelas', 'konsentrasi_keahlian', 'jk', 'agama'];
        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'nama';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        $tahunList = Schema::hasColumn('peserta_didik_aktif', 'tahun_ajaran')
            ? \App\Support\Visibilitas::filter(PesertaDidikAktif::where('npsn', $npsn), 'peserta_didik_aktif', $npsn)->whereNotNull('tahun_ajaran')
                ->distinct()->orderBy('tahun_ajaran')->pluck('tahun_ajaran')->all()
            : [];
        $tahun = TahunAjaran::normal((string) $request->query('tahun_ajaran', ''))
            ?? ($tahunList !== [] ? $tahunList[count($tahunList) - 1] : TahunAjaran::berjalan());

        $query = \App\Support\Visibilitas::filter(PesertaDidikAktif::where('npsn', $npsn), 'peserta_didik_aktif', $npsn);

        if ($tahunList !== []) {
            $query->where('tahun_ajaran', $tahun);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('nipd', 'like', "%{$search}%");
            });
        }

        if ($jkFilter === 'L' || $jkFilter === 'P') {
            $query->where('jk', $jkFilter);
        }

        if ($kompetensiFilter) {
            $query->where('konsentrasi_keahlian', $kompetensiFilter);
        }

        if ($kelasFilter) {
            $query->where('kelas', $kelasFilter);
        }

        if ($rombelFilter) {
            $query->where('rombel', $rombelFilter);
        }

        $data = $query->orderBy($sortField, $sortDir)
                    ->paginate(15)
                    ->appends([
                        'search' => $search,
                        'konsentrasi' => $kompetensiFilter,
                        'kelas' => $kelasFilter,
                        'jk' => $jkFilter,
                        'rombel' => $rombelFilter,
                        'tahun_ajaran' => $tahun,
                        'sort' => $sortField,
                        'dir' => $sortDir,
                    ]);

        $kompetensiList = \App\Support\Visibilitas::filter(PesertaDidikAktif::where('npsn', $npsn), 'peserta_didik_aktif', $npsn)
                        ->distinct()
                        ->pluck('konsentrasi_keahlian')
                        ->filter()
                        ->sort()
                        ->values()
                        ->toArray();

        $kelasList = ['X', 'XI', 'XII'];

        $rombelQuery = \App\Support\Visibilitas::filter(PesertaDidikAktif::where('npsn', $npsn), 'peserta_didik_aktif', $npsn);
        if ($kelasFilter) {
            $rombelQuery->where('kelas', $kelasFilter);
        }
        if ($tahunList !== []) {
            $rombelQuery->where('tahun_ajaran', $tahun);
        }
        $rombelList = $rombelQuery->distinct()->pluck('rombel')->filter()->sort()->values()->toArray();

        // Angka kartu mengikuti tahun ajaran terpilih (sama dengan basis tabel).
        $basis = \App\Support\Visibilitas::filter(PesertaDidikAktif::where('npsn', $npsn), 'peserta_didik_aktif', $npsn);
        if ($tahunList !== []) {
            $basis->where('tahun_ajaran', $tahun);
        }

        $totalSiswa = (clone $basis)->count();
        $totalLaki = (clone $basis)->where('jk', 'L')->count();
        $totalPerempuan = (clone $basis)->where('jk', 'P')->count();
        $totalKelasX = (clone $basis)->where('kelas', 'X')->count();
        $totalKelasXI = (clone $basis)->where('kelas', 'XI')->count();
        $totalKelasXII = (clone $basis)->where('kelas', 'XII')->count();
        $totalRombel = (clone $basis)->distinct()->count('rombel');

        $stats = compact('totalSiswa', 'totalLaki', 'totalPerempuan', 'totalKelasX', 'totalKelasXI', 'totalKelasXII', 'totalRombel');

        $perJk = (clone $basis)
            ->selectRaw('jk, COUNT(*) c')->groupBy('jk')->pluck('c', 'jk')->all();

        $perKelas = (clone $basis)
            ->selectRaw("UPPER(TRIM(kelas)) k, COUNT(*) c")->groupBy('k')->pluck('c', 'k')->all();

        $totalKelompok = array_sum($perJk);

        return view('peserta-aktif.index', compact(
            'data', 'kompetensiList', 'kelasList', 'rombelList', 'kompetensiFilter', 'kelasFilter',
            'jkFilter', 'rombelFilter', 'perJk', 'perKelas', 'totalKelompok',
            'search', 'sortField', 'sortDir', 'stats', 'tahun', 'tahunList'
        ));
    }

    public function show($id)
    {
        $item = PesertaDidikAktif::where('npsn', auth()->user()->npsn)->findOrFail($id);

        $groups = $this->detailGroups($item);

        return view('peserta-aktif.show', compact('item', 'groups'));
    }

    /**
     * Kelompokkan seluruh data tersimpan untuk halaman detail.
     * Field kosong tetap ditampilkan sebagai "—" supaya operator tahu datanya memang tidak ada.
     */
    private function detailGroups(PesertaDidikAktif $item): array
    {
        $v = fn (string $key) => $item->{$key};

        return [
            'Identitas' => [
                'Nama' => $v('nama'),
                'NISN' => $v('nisn'),
                'NIPD' => $v('nipd'),
                'NIK' => $v('nik'),
                'No KK' => $v('no_kk'),
                'Jenis kelamin' => $v('jk') === 'L' ? 'Laki-laki' : ($v('jk') === 'P' ? 'Perempuan' : null),
                'Tempat lahir' => $v('tempat_lahir'),
                'Tanggal lahir' => $item->tanggal_lahir
                    ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y')
                    : null,
                'Agama' => $v('agama'),
                'Kebutuhan khusus' => $v('kebutuhan_khusus'),
                'Anak ke-' => $v('anak_ke'),
                'Jumlah saudara kandung' => $v('jml_saudara'),
                'Sekolah asal' => $v('sekolah_asal'),
            ],
            'Kelas & konsentrasi' => [
                'Kelas' => $v('kelas'),
                'Konsentrasi keahlian' => $v('konsentrasi_keahlian'),
                'Rombel' => $v('rombel'),
            ],
            'Alamat' => [
                'Alamat' => $v('alamat'),
                'RT / RW' => trim(($v('rt') ?? '') . ' / ' . ($v('rw') ?? ''), ' /'),
                'Dusun' => $v('dusun'),
                'Kelurahan' => $v('kelurahan'),
                'Kecamatan' => $v('kecamatan'),
                'Kode pos' => $v('kode_pos'),
                'Jarak rumah ke sekolah (KM)' => $v('jarak_rumah_km'),
                'Lintang / Bujur' => trim(($v('lintang') ?? '') . ' / ' . ($v('bujur') ?? ''), ' /'),
            ],
            'Kontak & tempat tinggal' => [
                'Telepon' => $v('telepon'),
                'HP' => $v('hp'),
                'Email' => $v('email'),
                'Jenis tinggal' => $v('jenis_tinggal'),
                'Alat transportasi' => $v('alat_transportasi'),
            ],
            'Data ayah' => [
                'Nama' => $v('ayah_nama'),
                'Tahun lahir' => $v('ayah_tahun_lahir'),
                'Jenjang pendidikan' => $v('ayah_jenjang_pendidikan'),
                'Pekerjaan' => $v('ayah_pekerjaan'),
                'Penghasilan' => $v('ayah_penghasilan'),
                'NIK' => $v('ayah_nik'),
            ],
            'Data ibu' => [
                'Nama' => $v('ibu_nama'),
                'Tahun lahir' => $v('ibu_tahun_lahir'),
                'Jenjang pendidikan' => $v('ibu_jenjang_pendidikan'),
                'Pekerjaan' => $v('ibu_pekerjaan'),
                'Penghasilan' => $v('ibu_penghasilan'),
                'NIK' => $v('ibu_nik'),
            ],
            'Data wali' => [
                'Nama' => $v('wali_nama'),
                'Tahun lahir' => $v('wali_tahun_lahir'),
                'Jenjang pendidikan' => $v('wali_jenjang_pendidikan'),
                'Pekerjaan' => $v('wali_pekerjaan'),
                'Penghasilan' => $v('wali_penghasilan'),
                'NIK' => $v('wali_nik'),
            ],
            'Bantuan & dokumen' => [
                'Penerima KPS' => $v('penerima_kps'),
                'No KPS' => $v('no_kps'),
                'Penerima KIP' => $v('penerima_kip'),
                'Nomor KIP' => $v('nomor_kip'),
                'Nama di KIP' => $v('nama_di_kip'),
                'Nomor KKS' => $v('nomor_kks'),
                'Layak PIP' => $v('layak_pip'),
                'Alasan layak PIP' => $v('alasan_layak_pip'),
                'SKHUN' => $v('skhun'),
                'No peserta UN' => $v('no_peserta_un'),
                'No seri ijazah' => $v('no_seri_ijazah'),
                'No registrasi akta lahir' => $v('no_reg_akta_lahir'),
            ],
            'Data fisik & bank' => [
                'Berat badan' => $v('berat_badan'),
                'Tinggi badan' => $v('tinggi_badan'),
                'Lingkar kepala' => $v('lingkar_kepala'),
                'Bank' => $v('bank'),
                'No rekening' => $v('no_rekening'),
                'Rekening atas nama' => $v('rekening_atas_nama'),
            ],
        ];
    }

    public function destroy($id)
    {
        $item = PesertaDidikAktif::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $item->delete();

        return redirect()->route('peserta-aktif.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
