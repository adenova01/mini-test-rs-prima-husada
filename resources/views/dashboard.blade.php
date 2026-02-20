@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #3b82f6;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 small">Total Pasien</p>
                        <h3 class="mb-0">{{ number_format($totalPasien) }}</h3>
                    </div>
                    <div class="text-primary opacity-50">
                        <i class="bi bi-people" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #f59e0b;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 small">Registrasi Hari Ini</p>
                        <h3 class="mb-0">{{ number_format($totalRegistrasiHariIni) }}</h3>
                    </div>
                    <div class="text-warning opacity-50">
                        <i class="bi bi-journal-text" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #ef4444;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 small">Menunggu Periksa</p>
                        <h3 class="mb-0">{{ number_format($totalMenunggu) }}</h3>
                    </div>
                    <div class="text-danger opacity-50">
                        <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card" style="border-left-color: #10b981;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 small">Pendapatan Hari Ini</p>
                        <h3 class="mb-0" style="font-size: 1.25rem;">{{ format_rupiah($pendapatanHariIni) }}</h3>
                    </div>
                    <div class="text-success opacity-50">
                        <i class="bi bi-cash-stack" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Registrasi Terbaru</h6>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrasiTerbaru as $reg)
                <tr>
                    <td><code>{{ $reg->pasien->no_rm }}</code></td>
                    <td>{{ $reg->pasien->nama_pasien }}</td>
                    <td>{{ $reg->dokter->nama_dokter }}</td>
                    <td>{{ $reg->tanggal_registrasi->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $reg->status }}">
                            {{ ucfirst($reg->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data registrasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
