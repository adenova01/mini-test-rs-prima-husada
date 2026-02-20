@extends('layouts.app')

@section('title', 'Detail Registrasi')
@section('page-title', 'Detail Registrasi')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-journal-text me-2"></i>Informasi Registrasi</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td width="30%" class="text-muted">No. Rekam Medis</td>
                        <td><code>{{ $registrasi->pasien->no_rm }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nama Pasien</td>
                        <td><strong>{{ $registrasi->pasien->nama_pasien }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">NIK</td>
                        <td>{{ $registrasi->pasien->nik }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dokter</td>
                        <td>{{ $registrasi->dokter->nama_dokter }} ({{ $registrasi->dokter->spesialisasi }})</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tarif Konsultasi</td>
                        <td>{{ format_rupiah($registrasi->dokter->tarif_konsultasi) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal Registrasi</td>
                        <td>{{ $registrasi->tanggal_registrasi->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keluhan</td>
                        <td>{{ $registrasi->keluhan }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            <span class="badge badge-{{ $registrasi->status }} px-3 py-2">
                                {{ ucfirst($registrasi->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Billing Info --}}
        @if($registrasi->billing)
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-receipt me-2"></i>Informasi Billing</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrasi->billing->details as $detail)
                        <tr>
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
                            <td colspan="4" class="text-end fw-bold">Total Biaya</td>
                            <td class="text-end fw-bold">{{ format_rupiah($registrasi->billing->total_biaya) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-gear me-2"></i>Aksi</h6>
            </div>
            <div class="card-body">
                @if($registrasi->status === 'menunggu' && !$registrasi->billing)
                    <a href="{{ route('billing.create', $registrasi) }}" class="btn btn-success w-100 mb-2">
                        <i class="bi bi-receipt-cutoff me-1"></i>Buat Billing
                    </a>
                @elseif($registrasi->billing)
                    <a href="{{ route('billing.show', $registrasi->billing) }}" class="btn btn-info w-100 mb-2 text-white">
                        <i class="bi bi-receipt me-1"></i>Lihat Billing
                    </a>
                @endif
                <a href="{{ route('registrasi.index') }}" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
