@extends('layouts.app')

@section('title', 'Rekap Pengajuan KUR')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <span class="fw-semibold">Rekap Pengajuan &amp; Simulasi KUR UMKM</span>
            <span class="badge text-bg-secondary ms-2">{{ $pengajuans->count() }} Pengajuan</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('debitur.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            <a href="{{ route('pengajuan.create') }}" class="btn btn-primary btn-sm">+ Pengajuan Baru</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Debitur UMKM</th>
                        <th>Skim KUR</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-end">Tenor</th>
                        <th class="text-end">Angsuran / Bln</th>
                        <th class="text-end">Rasio Omzet</th>
                        <th class="text-center">Status Kelayakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuans as $trx)
                        <tr>
                            <td class="fw-semibold">{{ $trx->id_pengajuan }}</td>
                            <td>{{ $trx->tgl_pengajuan }}</td>
                            <td>{{ $trx->debitur->nama_umkm ?? $trx->id_debitur }}</td>
                            <td>{{ $trx->skimKur->jenis_kur ?? $trx->kode_skim }}</td>
                            <td class="text-end">Rp {{ number_format($trx->nominal_pinjaman, 0, ',', '.') }}</td>
                            <td class="text-end">{{ $trx->tenor_bulan }} bln</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($trx->angsuran_bulanan, 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($trx->rasio_omzet, 2, ',', '.') }}%</td>
                            <td class="text-center">
                                @if (str_contains($trx->status_kelayakan, 'Layak'))
                                    <span class="badge text-bg-success">{{ $trx->status_kelayakan }}</span>
                                @else
                                    <span class="badge text-bg-warning text-dark">{{ $trx->status_kelayakan }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Belum ada pengajuan KUR tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection