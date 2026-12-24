<?php

namespace App\Http\Controllers;

use App\Models\MstSkimKur;
use Illuminate\Http\Request;

class SkimKurController extends Controller
{
    public function index()
    {
        $skims = MstSkimKur::orderBy('plafon_maksimal')->get();

        return view('skim_kur.index', compact('skims'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_skim'       => 'required|string|max:20|unique:mst_skim_kur,kode_skim',
            'jenis_kur'       => 'required|string|max:50',
            'plafon_maksimal' => 'required|integer|min:1000000',
            'bunga_tahunan'   => 'required|numeric|min:0|max:100',
            'tenor_maksimal'  => 'required|integer|min:6|max:60',
        ]);

        MstSkimKur::create($validated);

        return redirect()
            ->route('skim-kur.index')
            ->with('success', 'Data skim KUR berhasil ditambahkan.');
    }

    public function edit(string $kode_skim)
    {
        $skim = MstSkimKur::findOrFail($kode_skim);

        return view('skim_kur.edit', compact('skim'));
    }

    public function update(Request $request, string $kode_skim)
    {
        $skim = MstSkimKur::findOrFail($kode_skim);

        $validated = $request->validate([
            'jenis_kur'       => 'required|string|max:50',
            'plafon_maksimal' => 'required|integer|min:1000000',
            'bunga_tahunan'   => 'required|numeric|min:0|max:100',
            'tenor_maksimal'  => 'required|integer|min:6|max:60',
        ]);

        $skim->update($validated);

        return redirect()
            ->route('skim-kur.index')
            ->with('success', 'Data skim KUR berhasil diperbarui.');
    }

    public function destroy(string $kode_skim)
    {
        $skim = MstSkimKur::findOrFail($kode_skim);

        try {
            $skim->delete();
        } catch (\Throwable $e) {
            return redirect()
                ->route('skim-kur.index')
                ->withErrors(['delete' => 'Skim KUR tidak dapat dihapus karena sudah digunakan pada pengajuan.']);
        }

        return redirect()
            ->route('skim-kur.index')
            ->with('success', 'Data skim KUR berhasil dihapus.');
    }
}