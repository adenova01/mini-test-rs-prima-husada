@extends('layouts.app')

@section('title', 'Laporan Harian')
@section('page-title', 'Laporan Harian')

@section('content')
{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="tanggal" class="form-label">Pilih Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $tanggal }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card" style="border-left-color: #3b82f6;">
            <div class="card-body">
                <p class="text-muted mb-1 small">Tanggal Laporan</p>
                <h4 class="mb-0">{{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card" style="border-left-color: #f59e0b;">
            <div class="card-body">
                <p class="text-muted mb-1 small">Total Pasien</p>
                <h3 class="mb-0">{{ number_format($totalPasien) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card" style="border-left-color: #10b981;">
            <div class="card-body">
                <p class="text-muted mb-1 small">Total Pendapatan</p>
                <h3 class="mb-0">{{ format_rupiah($totalPendapatan) }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- Detail Table --}}
<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-table me-2"></i>Detail Transaksi</h6>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th class="text-end">Total Biaya</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrasis as $index => $reg)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><code>{{ $reg->pasien->no_rm }}</code></td>
                    <td>{{ $reg->pasien->nama_pasien }}</td>
                    <td>{{ $reg->dokter->nama_dokter }}</td>
                    <td>{{ Str::limit($reg->keluhan, 40) }}</td>
                    <td>
                        <span class="badge badge-{{ $reg->status }}">{{ ucfirst($reg->status) }}</span>
                    </td>
                    <td class="text-end">
                        {{ $reg->billing ? format_rupiah($reg->billing->total_biaya) : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Tidak ada data transaksi pada tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}.
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($registrasis->count() > 0)
            <tfoot>
                <tr class="table-dark">
                    <td colspan="6" class="text-end fw-bold">Total Pendapatan</td>
                    <td class="text-end fw-bold">{{ format_rupiah($totalPendapatan) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
