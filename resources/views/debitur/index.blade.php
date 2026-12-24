@extends('layouts.app')

@section('title', 'Master Debitur UMKM')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">
                Tambah Debitur UMKM
            </div>
            <div class="card-body">
                <form action="{{ route('debitur.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="id_debitur" class="form-label">ID Debitur</label>
                        <input type="text" id="id_debitur" name="id_debitur" class="form-control" value="{{ old('id_debitur') }}" placeholder="DEB004" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_umkm" class="form-label">Nama UMKM</label>
                        <input type="text" id="nama_umkm" name="nama_umkm" class="form-control" value="{{ old('nama_umkm') }}" placeholder="Warung Sembako Berkah" required>
                    </div>

                    <div class="mb-3">
                        <label for="omzet_bulanan" class="form-label">Omzet per Bulan (Rp)</label>
                        <input type="number" id="omzet_bulanan" name="omzet_bulanan" class="form-control" value="{{ old('omzet_bulanan') }}" min="100000" required>
                    </div>

                    <div class="mb-3">
                        <label for="sektor_usaha" class="form-label">Sektor Usaha</label>
                        <select id="sektor_usaha" name="sektor_usaha" class="form-select" required>
                            <option value="">-- Pilih Sektor --</option>
                            @foreach (['Kuliner', 'Perdagangan', 'Jasa', 'Pertanian', 'Kerajinan', 'Lainnya'] as $sektor)
                                <option value="{{ $sektor }}" {{ old('sektor_usaha') == $sektor ? 'selected' : '' }}>{{ $sektor }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                        <a href="{{ route('pengajuan.create') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">Daftar Debitur UMKM</span>
                <span class="badge text-bg-secondary">{{ $debiturs->count() }} Debitur</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama UMKM</th>
                                <th>Sektor Usaha</th>
                                <th class="text-end">Omzet / Bulan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($debiturs as $debitur)
                                <tr>
                                    <td class="fw-semibold">{{ $debitur->id_debitur }}</td>
                                    <td>{{ $debitur->nama_umkm }}</td>
                                    <td><span class="badge text-bg-info">{{ $debitur->sektor_usaha }}</span></td>
                                    <td class="text-end">Rp {{ number_format($debitur->omzet_bulanan, 0, ',', '.') }}</td>
                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('debitur.edit', $debitur->id_debitur) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('debitur.destroy', $debitur->id_debitur) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus debitur ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data debitur.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection