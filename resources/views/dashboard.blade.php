@extends('layouts.app')

@section('title', 'Dashboard KUR')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Pengajuan &amp; Simulasi KUR UMKM</h4>
        <p class="text-muted mb-0 small">Ringkasan debitur, skim KUR, dan kelayakan rasio angsuran terhadap omzet.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">+ Simulasi &amp; Pengajuan</a>
        <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-dark">Rekap Pengajuan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Debitur UMKM</div>
                <div class="fs-3 fw-bold">{{ $totalDebitur }}</div>
                <div class="small mt-1">
                    <a href="{{ route('debitur.index') }}" class="text-decoration-none">Kelola debitur &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Skim KUR Aktif</div>
                <div class="fs-3 fw-bold">{{ $totalSkim }}</div>
                <div class="small mt-1">
                    <a href="{{ route('skim-kur.index') }}" class="text-decoration-none">Atur plafon &amp; bunga &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Pengajuan</div>
                <div class="fs-3 fw-bold">{{ $totalPengajuan }}</div>
                <div class="small mt-1">
                    <span class="text-success">{{ $layakCount }} Layak</span> &middot;
                    <span class="text-warning-emphasis">{{ $tinjauanCount }} Tinjauan</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Nominal Diajukan</div>
                <div class="fs-4 fw-bold text-primary">Rp {{ number_format($totalPlafonDiajukan, 0, ',', '.') }}</div>
                <div class="small text-muted mt-1">Akumulasi simulasi KUR</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold">5 Pengajuan KUR Terbaru</span>
        <a href="{{ route('pengajuan.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Debitur</th>
                        <th>Skim</th>
                        <th class="text-end">Angsuran / Bln</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanTerbaru as $trx)
                        <tr>
                            <td class="fw-semibold">{{ $trx->id_pengajuan }}</td>
                            <td>{{ $trx->tgl_pengajuan }}</td>
                            <td>{{ $trx->debitur->nama_umkm ?? $trx->id_debitur }}</td>
                            <td>{{ $trx->skimKur->jenis_kur ?? $trx->kode_skim }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($trx->angsuran_bulanan, 0, ',', '.') }}</td>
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
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada pengajuan tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection