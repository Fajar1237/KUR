<?php

namespace App\Http\Controllers;

use App\Models\MstDebitur;
use App\Models\MstSkimKur;
use App\Models\TrxPengajuanKur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanKurController extends Controller
{
    public function index()
    {
        $pengajuans = TrxPengajuanKur::with(['debitur', 'skimKur'])
            ->orderByDesc('tgl_pengajuan')
            ->get();

        return view('pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        $debiturs = MstDebitur::orderBy('nama_umkm')->get();
        $skims = MstSkimKur::orderBy('plafon_maksimal')->get();

        return view('pengajuan.create', compact('debiturs', 'skims'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengajuan'     => 'required|string|max:30|unique:trx_pengajuan_kur,id_pengajuan',
            'tgl_pengajuan'    => 'required|date',
            'id_debitur'       => 'required|exists:mst_debitur,id_debitur',
            'kode_skim'        => 'required|exists:mst_skim_kur,kode_skim',
            'nominal_pinjaman' => 'required|integer|min:1000000',
            'tenor_bulan'      => 'required|integer|min:6|max:60',
        ]);

        $debitur = MstDebitur::findOrFail($validated['id_debitur']);
        $skim = MstSkimKur::findOrFail($validated['kode_skim']);

        if ($validated['nominal_pinjaman'] > $skim->plafon_maksimal) {
            return back()
                ->withInput()
                ->withErrors([
                    'nominal_pinjaman' => 'Nominal melebihi plafon maksimal ' . $skim->jenis_kur .
                        ' (Rp ' . number_format($skim->plafon_maksimal, 0, ',', '.') . ').',
                ]);
        }

        if ($validated['tenor_bulan'] > $skim->tenor_maksimal) {
            return back()
                ->withInput()
                ->withErrors([
                    'tenor_bulan' => 'Tenor melebihi batas maksimal skim ' . $skim->jenis_kur .
                        ' (' . $skim->tenor_maksimal . ' bulan).',
                ]);
        }

        $bungaBulanan = $validated['nominal_pinjaman'] * ($skim->bunga_tahunan / 100) / 12;
        $angsuranBulanan = (int) round(($validated['nominal_pinjaman'] / $validated['tenor_bulan']) + $bungaBulanan);

        $rasioOmzet = $debitur->omzet_bulanan > 0
            ? round(($angsuranBulanan / $debitur->omzet_bulanan) * 100, 2)
            : 100;

        $statusKelayakan = $rasioOmzet <= 40
            ? 'Layak / Disetujui'
            : 'Perlu Tinjauan / Ditolak';

        DB::transaction(function () use ($validated, $angsuranBulanan, $rasioOmzet, $statusKelayakan) {
            TrxPengajuanKur::create([
                'id_pengajuan'     => $validated['id_pengajuan'],
                'tgl_pengajuan'    => $validated['tgl_pengajuan'],
                'id_debitur'       => $validated['id_debitur'],
                'kode_skim'        => $validated['kode_skim'],
                'nominal_pinjaman' => $validated['nominal_pinjaman'],
                'tenor_bulan'      => $validated['tenor_bulan'],
                'angsuran_bulanan' => $angsuranBulanan,
                'rasio_omzet'      => $rasioOmzet,
                'status_kelayakan' => $statusKelayakan,
            ]);
        });

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan KUR tersimpan. Status: ' . $statusKelayakan);
    }
}