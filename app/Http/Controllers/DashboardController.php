<?php

namespace App\Http\Controllers;

use App\Models\MstDebitur;
use App\Models\MstSkimKur;
use App\Models\TrxPengajuanKur;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDebitur   = MstDebitur::count();
        $totalSkim      = MstSkimKur::count();
        $totalPengajuan = TrxPengajuanKur::count();
        $totalPlafonDiajukan = TrxPengajuanKur::sum('nominal_pinjaman');

        $layakCount = TrxPengajuanKur::where('status_kelayakan', 'like', '%Layak%')->count();
        $tinjauanCount = $totalPengajuan - $layakCount;

        $pengajuanTerbaru = TrxPengajuanKur::with(['debitur', 'skimKur'])
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalDebitur',
            'totalSkim',
            'totalPengajuan',
            'totalPlafonDiajukan',
            'layakCount',
            'tinjauanCount',
            'pengajuanTerbaru'
        ));
    }
}