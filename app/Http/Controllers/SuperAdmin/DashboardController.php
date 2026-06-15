<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $kotaFilter = $request->query('kota');

        $daftarKota = Sekolah::distinct()
            ->whereNotNull('KAB_KOTA')
            ->orderBy('KAB_KOTA')
            ->pluck('KAB_KOTA');

        $query = Sekolah::query();

        if ($kotaFilter) {
            $query->where('KAB_KOTA', $kotaFilter);
        }

        $sekolahList = $query->orderBy('NAMA_SEKOLAH')->get();

        return view('super-admin.dashboard', compact('daftarKota', 'sekolahList', 'kotaFilter'));
    }
}
