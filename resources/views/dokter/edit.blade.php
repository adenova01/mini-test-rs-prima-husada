@extends('layouts.app')

@section('title', 'Edit Dokter')
@section('page-title', 'Edit Data Dokter')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Dokter: {{ $dokter->nama_dokter }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('dokter.update', $dokter) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label for="nama_dokter" class="form-label">Nama Dokter <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_dokter') is-invalid @enderror" id="nama_dokter" name="nama_dokter" value="{{ old('nama_dokter', $dokter->nama_dokter) }}" required>
                        @error('nama_dokter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="spesialisasi" class="form-label">Spesialisasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('spesialisasi') is-invalid @enderror" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" required>
                        @error('spesialisasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="tarif_konsultasi" class="form-label">Tarif Konsultasi (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('tarif_konsultasi') is-invalid @enderror" id="tarif_konsultasi" name="tarif_konsultasi" value="{{ old('tarif_konsultasi', $dokter->tarif_konsultasi) }}" min="0" step="1000" required>
                        @error('tarif_konsultasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update</button>
                        <a href="{{ route('dokter.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
