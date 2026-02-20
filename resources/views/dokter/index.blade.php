@extends('layouts.app')

@section('title', 'Data Dokter')
@section('page-title', 'Master Data - Dokter')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0"><i class="bi bi-person-badge me-2"></i>Data Dokter</h6>
        <a href="{{ route('dokter.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Dokter
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Tarif Konsultasi</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokters as $index => $dokter)
                <tr>
                    <td>{{ $dokters->firstItem() + $index }}</td>
                    <td>{{ $dokter->nama_dokter }}</td>
                    <td>{{ $dokter->spesialisasi }}</td>
                    <td>{{ format_rupiah($dokter->tarif_konsultasi) }}</td>
                    <td>
                        <a href="{{ route('dokter.edit', $dokter) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('dokter.destroy', $dokter) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data dokter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($dokters->hasPages())
    <div class="card-footer bg-white">{{ $dokters->links() }}</div>
    @endif
</div>
@endsection
