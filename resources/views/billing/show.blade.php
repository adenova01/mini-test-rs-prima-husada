@extends('layouts.app')

@section('title', 'Detail Billing')
@section('page-title', 'Detail Billing')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                <h6 class="mb-0"><i class="bi bi-receipt me-2"></i>Billing #{{ $billing->id }}</h6>
                <span class="badge bg-success px-3 py-2">Selesai</span>
            </div>
            <div class="card-body">
                {{-- Info Pasien --}}
                <div class="row mb-4">
                    <div class="col-md-4">
                        <p class="mb-1 text-muted small">No. Rekam Medis</p>
                        <p class="fw-bold"><code>{{ $billing->registrasi->pasien->no_rm }}</code></p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1 text-muted small">Nama Pasien</p>
                        <p class="fw-bold">{{ $billing->registrasi->pasien->nama_pasien }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1 text-muted small">Dokter</p>
                        <p class="fw-bold">{{ $billing->registrasi->dokter->nama_dokter }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1 text-muted small">Tanggal</p>
                        <p>{{ $billing->registrasi->tanggal_registrasi->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-8">
                        <p class="mb-1 text-muted small">Keluhan</p>
                        <p>{{ $billing->registrasi->keluhan }}</p>
                    </div>
                </div>

                <hr>

                {{-- Detail Billing --}}
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Jenis</th>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($billing->details as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="badge {{ $detail->jenis == 'tindakan' ? 'bg-primary' : 'bg-success' }}">
                                    {{ ucfirst($detail->jenis) }}
                                </span>
                            </td>
                            <td>
                                @if($detail->tindakan)
                                    {{ $detail->tindakan->nama_tindakan }}
                                @elseif($detail->obat)
                                    {{ $detail->obat->nama_obat }}
                                @else
                                    Konsultasi Dokter
                                @endif
                            </td>
                            <td class="text-center">{{ $detail->qty }}</td>
                            <td class="text-end">{{ format_rupiah($detail->harga) }}</td>
                            <td class="text-end">{{ format_rupiah($detail->subtotal) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-dark">
                            <td colspan="5" class="text-end fw-bold fs-5">Total Biaya</td>
                            <td class="text-end fw-bold fs-5">{{ format_rupiah($billing->total_biaya) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('registrasi.show', $billing->registrasi) }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Registrasi
                </a>
                <a href="{{ route('registrasi.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list me-1"></i>Daftar Registrasi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
