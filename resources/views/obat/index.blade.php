@extends('layouts.app')

@section('title', 'Data Obat')
@section('page-title', 'Master Data - Obat')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0"><i class="bi bi-capsule me-2"></i>Data Obat</h6>
        <a href="{{ route('obat.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Obat
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Obat</th>
                    <th>Harga</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($obats as $index => $obat)
                <tr>
                    <td>{{ $obats->firstItem() + $index }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ format_rupiah($obat->harga) }}</td>
                    <td>
                        <a href="{{ route('obat.edit', $obat) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('obat.destroy', $obat) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data obat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($obats->hasPages())
    <div class="card-footer bg-white">{{ $obats->links() }}</div>
    @endif
</div>
@endsection
