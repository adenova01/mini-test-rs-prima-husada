@extends('layouts.app')

@section('title', 'Data Tindakan')
@section('page-title', 'Master Data - Tindakan')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0"><i class="bi bi-clipboard2-pulse me-2"></i>Data Tindakan</h6>
        <a href="{{ route('tindakan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Tindakan
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Tindakan</th>
                    <th>Tarif</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tindakans as $index => $tindakan)
                <tr>
                    <td>{{ $tindakans->firstItem() + $index }}</td>
                    <td>{{ $tindakan->nama_tindakan }}</td>
                    <td>{{ format_rupiah($tindakan->tarif) }}</td>
                    <td>
                        <a href="{{ route('tindakan.edit', $tindakan) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('tindakan.destroy', $tindakan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data tindakan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tindakans->hasPages())
    <div class="card-footer bg-white">{{ $tindakans->links() }}</div>
    @endif
</div>
@endsection
