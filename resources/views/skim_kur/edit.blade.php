@extends('layouts.app')

@section('title', 'Edit Skim KUR')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">
                Edit Data Skim KUR ({{ $skim->kode_skim }})
            </div>
            <div class="card-body">
                <form action="{{ route('skim-kur.update', $skim->kode_skim) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Kode Skim</label>
                        <input type="text" class="form-control" value="{{ $skim->kode_skim }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kur" class="form-label">Jenis KUR</label>
                        <input type="text" id="jenis_kur" name="jenis_kur" class="form-control" value="{{ old('jenis_kur', $skim->jenis_kur) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="plafon_maksimal" class="form-label">Plafon Maksimal (Rp)</label>
                        <input type="number" id="plafon_maksimal" name="plafon_maksimal" class="form-control" value="{{ old('plafon_maksimal', $skim->plafon_maksimal) }}" min="1000000" required>
                    </div>

                    <div class="mb-3">
                        <label for="bunga_tahunan" class="form-label">Bunga per Tahun (%)</label>
                        <input type="number" step="0.01" id="bunga_tahunan" name="bunga_tahunan" class="form-control" value="{{ old('bunga_tahunan', $skim->bunga_tahunan) }}" min="0" max="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="tenor_maksimal" class="form-label">Tenor Maksimal (Bulan)</label>
                        <input type="number" id="tenor_maksimal" name="tenor_maksimal" class="form-control" value="{{ old('tenor_maksimal', $skim->tenor_maksimal) }}" min="6" max="60" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('skim-kur.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection