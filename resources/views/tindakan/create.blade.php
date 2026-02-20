@extends('layouts.app')

@section('title', 'Tambah Tindakan')
@section('page-title', 'Tambah Tindakan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Form Tambah Tindakan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('tindakan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama_tindakan" class="form-label">Nama Tindakan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_tindakan') is-invalid @enderror" id="nama_tindakan" name="nama_tindakan" value="{{ old('nama_tindakan') }}" required>
                        @error('nama_tindakan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="tarif" class="form-label">Tarif (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('tarif') is-invalid @enderror" id="tarif" name="tarif" value="{{ old('tarif') }}" min="0" step="1000" required>
                        @error('tarif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="{{ route('tindakan.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
