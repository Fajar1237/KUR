@extends('layouts.app')

@section('title', 'Edit Debitur UMKM')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">
                Edit Data Debitur ({{ $debitur->id_debitur }})
            </div>
            <div class="card-body">
                <form action="{{ route('debitur.update', $debitur->id_debitur) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">ID Debitur</label>
                        <input type="text" class="form-control" value="{{ $debitur->id_debitur }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="nama_umkm" class="form-label">Nama UMKM</label>
                        <input type="text" id="nama_umkm" name="nama_umkm" class="form-control" value="{{ old('nama_umkm', $debitur->nama_umkm) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="omzet_bulanan" class="form-label">Omzet per Bulan (Rp)</label>
                        <input type="number" id="omzet_bulanan" name="omzet_bulanan" class="form-control" value="{{ old('omzet_bulanan', $debitur->omzet_bulanan) }}" min="100000" required>
                    </div>

                    <div class="mb-3">
                        <label for="sektor_usaha" class="form-label">Sektor Usaha</label>
                        <select id="sektor_usaha" name="sektor_usaha" class="form-select" required>
                            @foreach (['Kuliner', 'Perdagangan', 'Jasa', 'Pertanian', 'Kerajinan', 'Lainnya'] as $sektor)
                                <option value="{{ $sektor }}" {{ old('sektor_usaha', $debitur->sektor_usaha) == $sektor ? 'selected' : '' }}>{{ $sektor }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('debitur.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection