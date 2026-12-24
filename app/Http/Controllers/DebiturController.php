<?php

namespace App\Http\Controllers;

use App\Models\MstDebitur;
use Illuminate\Http\Request;

class DebiturController extends Controller
{
    public function index()
    {
        $debiturs = MstDebitur::orderBy('id_debitur')->get();

        return view('debitur.index', compact('debiturs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_debitur'    => 'required|string|max:20|unique:mst_debitur,id_debitur',
            'nama_umkm'     => 'required|string|max:120',
            'omzet_bulanan' => 'required|integer|min:100000',
            'sektor_usaha'  => 'required|string|max:60',
        ]);

        MstDebitur::create($validated);

        return redirect()
            ->route('debitur.index')
            ->with('success', 'Data debitur UMKM berhasil ditambahkan.');
    }

    public function edit(string $id_debitur)
    {
        $debitur = MstDebitur::findOrFail($id_debitur);

        return view('debitur.edit', compact('debitur'));
    }

    public function update(Request $request, string $id_debitur)
    {
        $debitur = MstDebitur::findOrFail($id_debitur);

        $validated = $request->validate([
            'nama_umkm'     => 'required|string|max:120',
            'omzet_bulanan' => 'required|integer|min:100000',
            'sektor_usaha'  => 'required|string|max:60',
        ]);

        $debitur->update($validated);

        return redirect()
            ->route('debitur.index')
            ->with('success', 'Data debitur UMKM berhasil diperbarui.');
    }

    public function destroy(string $id_debitur)
    {
        $debitur = MstDebitur::findOrFail($id_debitur);

        try {
            $debitur->delete();
        } catch (\Throwable $e) {
            return redirect()
                ->route('debitur.index')
                ->withErrors(['delete' => 'Debitur tidak dapat dihapus karena sudah memiliki riwayat pengajuan KUR.']);
        }

        return redirect()
            ->route('debitur.index')
            ->with('success', 'Data debitur UMKM berhasil dihapus.');
    }
}