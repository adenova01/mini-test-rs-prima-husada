@extends('layouts.app')

@section('title', 'Registrasi')
@section('page-title', 'Transaksi - Registrasi')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0"><i class="bi bi-journal-text me-2"></i>Data Registrasi</h6>
        <a href="{{ route('registrasi.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Registrasi Baru
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrasis as $index => $reg)
                <tr>
                    <td>{{ $registrasis->firstItem() + $index }}</td>
                    <td><code>{{ $reg->pasien->no_rm }}</code></td>
                    <td>{{ $reg->pasien->nama_pasien }}</td>
                    <td>{{ $reg->dokter->nama_dokter }}</td>
                    <td>{{ $reg->tanggal_registrasi->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $reg->status }}">
                            {{ ucfirst($reg->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('registrasi.show', $reg) }}" class="btn btn-info btn-sm text-white">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data registrasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($registrasis->hasPages())
    <div class="card-footer bg-white">{{ $registrasis->links() }}</div>
    @endif
</div>
@endsection
