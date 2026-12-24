@extends('layouts.app')

@section('title', 'Master Skim KUR')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">
                Tambah Skim KUR
            </div>
            <div class="card-body">
                <form action="{{ route('skim-kur.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="kode_skim" class="form-label">Kode Skim</label>
                        <input type="text" id="kode_skim" name="kode_skim" class="form-control" value="{{ old('kode_skim') }}" placeholder="KUR-KHUSUS" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kur" class="form-label">Jenis KUR</label>
                        <input type="text" id="jenis_kur" name="jenis_kur" class="form-control" value="{{ old('jenis_kur') }}" placeholder="Super Mikro / Mikro / Kecil" required>
                    </div>

                    <div class="mb-3">
                        <label for="plafon_maksimal" class="form-label">Plafon Maksimal (Rp)</label>
                        <input type="number" id="plafon_maksimal" name="plafon_maksimal" class="form-control" value="{{ old('plafon_maksimal') }}" min="1000000" required>
                    </div>

                    <div class="mb-3">
                        <label for="bunga_tahunan" class="form-label">Bunga per Tahun (%)</label>
                        <input type="number" step="0.01" id="bunga_tahunan" name="bunga_tahunan" class="form-control" value="{{ old('bunga_tahunan', 6) }}" min="0" max="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="tenor_maksimal" class="form-label">Tenor Maksimal (Bulan)</label>
                        <input type="number" id="tenor_maksimal" name="tenor_maksimal" class="form-control" value="{{ old('tenor_maksimal', 36) }}" min="6" max="60" required>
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
                <span class="fw-semibold">Daftar Skim KUR</span>
                <span class="badge text-bg-secondary">{{ $skims->count() }} Skim</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Jenis KUR</th>
                                <th class="text-end">Plafon Maksimal</th>
                                <th class="text-end">Bunga / Thn</th>
                                <th class="text-end">Tenor Maks</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($skims as $skim)
                                <tr>
                                    <td class="fw-semibold">{{ $skim->kode_skim }}</td>
                                    <td>{{ $skim->jenis_kur }}</td>
                                    <td class="text-end">Rp {{ number_format($skim->plafon_maksimal, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($skim->bunga_tahunan, 2, ',', '.') }}%</td>
                                    <td class="text-end">{{ $skim->tenor_maksimal }} bln</td>
                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('skim-kur.edit', $skim->kode_skim) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('skim-kur.destroy', $skim->kode_skim) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus skim KUR ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data skim KUR.</td>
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