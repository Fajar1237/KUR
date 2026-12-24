@extends('layouts.app')

@section('title', 'Simulasi & Pengajuan KUR')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">
                Form Pengajuan &amp; Simulasi KUR UMKM
            </div>
            <div class="card-body">
                <form action="{{ route('pengajuan.store') }}" method="POST" id="formPengajuan">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="id_pengajuan" class="form-label">ID Pengajuan</label>
                            <input type="text" id="id_pengajuan" name="id_pengajuan" class="form-control" value="{{ old('id_pengajuan') }}" placeholder="KUR-2026-001" required>
                        </div>

                        <div class="col-md-6">
                            <label for="tgl_pengajuan" class="form-label">Tanggal Pengajuan</label>
                            <input type="date" id="tgl_pengajuan" name="tgl_pengajuan" class="form-control" value="{{ old('tgl_pengajuan', date('Y-m-d')) }}" required>
                        </div>

                        <div class="col-12">
                            <label for="id_debitur" class="form-label">Pilih Debitur UMKM</label>
                            <select id="id_debitur" name="id_debitur" class="form-select" required>
                                <option value="">-- Pilih Debitur --</option>
                                @foreach ($debiturs as $debitur)
                                    <option
                                        value="{{ $debitur->id_debitur }}"
                                        data-omzet="{{ $debitur->omzet_bulanan }}"
                                        {{ old('id_debitur') == $debitur->id_debitur ? 'selected' : '' }}
                                    >
                                        {{ $debitur->id_debitur }} - {{ $debitur->nama_umkm }} (Omzet: Rp {{ number_format($debitur->omzet_bulanan, 0, ',', '.') }}/bln)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="kode_skim" class="form-label">Pilih Skim KUR</label>
                            <select id="kode_skim" name="kode_skim" class="form-select" required>
                                <option value="">-- Pilih Skim KUR --</option>
                                @foreach ($skims as $skim)
                                    <option
                                        value="{{ $skim->kode_skim }}"
                                        data-plafon="{{ $skim->plafon_maksimal }}"
                                        data-bunga="{{ $skim->bunga_tahunan }}"
                                        data-tenor-max="{{ $skim->tenor_maksimal }}"
                                        {{ old('kode_skim') == $skim->kode_skim ? 'selected' : '' }}
                                    >
                                        {{ $skim->jenis_kur }} (Plafon maks: Rp {{ number_format($skim->plafon_maksimal, 0, ',', '.') }} | Bunga: {{ number_format($skim->bunga_tahunan, 2, ',', '.') }}%/thn | Tenor maks: {{ $skim->tenor_maksimal }} bln)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="nominal_pinjaman" class="form-label">Nominal Pinjaman (Rp)</label>
                            <input type="number" id="nominal_pinjaman" name="nominal_pinjaman" class="form-control" value="{{ old('nominal_pinjaman', 10000000) }}" min="1000000" step="100000" required>
                        </div>

                        <div class="col-md-6">
                            <label for="tenor_bulan" class="form-label">Tenor (Bulan)</label>
                            <input type="number" id="tenor_bulan" name="tenor_bulan" class="form-control" value="{{ old('tenor_bulan', 12) }}" min="6" max="60" required>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Ajukan &amp; Simpan Simulasi</button>
                        <a href="{{ route('debitur.index') }}" class="btn btn-outline-secondary">Kembali</a>
                        <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-dark ms-auto">Lihat Rekap Pengajuan</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-header bg-white fw-semibold py-3">
                Pratinjau Simulasi Otomatis
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Omzet Bulanan Debitur</span>
                    <span class="fw-semibold" id="previewOmzet">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Batas Aman (40% Omzet)</span>
                    <span class="fw-semibold" id="previewBatas">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Plafon Maksimal Skim</span>
                    <span class="fw-semibold" id="previewPlafon">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Estimasi Angsuran / Bulan</span>
                    <span class="fs-5 fw-bold text-primary" id="previewAngsuran">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Rasio Angsuran / Omzet</span>
                    <span class="fw-semibold" id="previewRasio">0,00%</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-3">
                    <span class="text-muted">Status Otomatis</span>
                    <span class="badge text-bg-secondary" id="previewStatus">Menunggu Input</span>
                </div>

                <div class="alert alert-light border mt-3 mb-0 small text-muted">
                    Perhitungan akhir tetap divalidasi dan dihitung ulang di sisi server (Laravel) saat disimpan.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const debiturSelect = document.getElementById('id_debitur');
    const skimSelect = document.getElementById('kode_skim');
    const nominalInput = document.getElementById('nominal_pinjaman');
    const tenorInput = document.getElementById('tenor_bulan');

    const elOmzet = document.getElementById('previewOmzet');
    const elBatas = document.getElementById('previewBatas');
    const elPlafon = document.getElementById('previewPlafon');
    const elAngsuran = document.getElementById('previewAngsuran');
    const elRasio = document.getElementById('previewRasio');
    const elStatus = document.getElementById('previewStatus');

    const fmtRp = (val) => 'Rp ' + Math.round(val).toLocaleString('id-ID');

    function hitungSimulasi() {
        const debOpt = debiturSelect.selectedOptions[0];
        const skimOpt = skimSelect.selectedOptions[0];

        const omzet = debOpt && debOpt.dataset.omzet ? Number(debOpt.dataset.omzet) : 0;
        const plafon = skimOpt && skimOpt.dataset.plafon ? Number(skimOpt.dataset.plafon) : 0;
        const bungaTahunan = skimOpt && skimOpt.dataset.bunga ? Number(skimOpt.dataset.bunga) : 0;
        const nominal = Number(nominalInput.value) || 0;
        const tenor = Number(tenorInput.value) || 0;

        elOmzet.textContent = fmtRp(omzet);
        elBatas.textContent = fmtRp(omzet * 0.4);
        elPlafon.textContent = plafon > 0 ? fmtRp(plafon) : '-';

        if (nominal <= 0 || tenor <= 0 || !skimOpt || !skimOpt.value) {
            elAngsuran.textContent = 'Rp 0';
            elRasio.textContent = '0,00%';
            elStatus.className = 'badge text-bg-secondary';
            elStatus.textContent = 'Menunggu Input';
            return;
        }

        const bungaBulanan = nominal * (bungaTahunan / 100) / 12;
        const angsuran = Math.round((nominal / tenor) + bungaBulanan);
        const rasio = omzet > 0 ? (angsuran / omzet) * 100 : 100;

        elAngsuran.textContent = fmtRp(angsuran);
        elRasio.textContent = rasio.toFixed(2).replace('.', ',') + '%';

        if (plafon > 0 && nominal > plafon) {
            elStatus.className = 'badge text-bg-danger';
            elStatus.textContent = 'Melebihi Plafon Skim';
        } else if (rasio <= 40) {
            elStatus.className = 'badge text-bg-success';
            elStatus.textContent = 'Layak / Disetujui';
        } else {
            elStatus.className = 'badge text-bg-warning text-dark';
            elStatus.textContent = 'Perlu Tinjauan / Ditolak';
        }
    }

    [debiturSelect, skimSelect, nominalInput, tenorInput].forEach((el) => {
        el.addEventListener('change', hitungSimulasi);
        el.addEventListener('input', hitungSimulasi);
    });

    hitungSimulasi();
});
</script>
@endsection