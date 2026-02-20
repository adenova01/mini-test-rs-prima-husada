@extends('layouts.app')

@section('title', 'Data Pasien')
@section('page-title', 'Master Data - Pasien')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0"><i class="bi bi-people me-2"></i>Data Pasien</h6>
        <a href="{{ route('pasien.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Pasien
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="12%">No. RM</th>
                    <th>Nama Pasien</th>
                    <th width="15%">NIK</th>
                    <th width="10%">Tgl Lahir</th>
                    <th width="5%">JK</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasiens as $index => $pasien)
                <tr>
                    <td>{{ $pasiens->firstItem() + $index }}</td>
                    <td><code>{{ $pasien->no_rm }}</code></td>
                    <td>{{ $pasien->nama_pasien }}</td>
                    <td>{{ $pasien->nik }}</td>
                    <td>{{ $pasien->tanggal_lahir->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge {{ $pasien->jenis_kelamin == 'L' ? 'bg-info' : 'bg-danger' }}">
                            {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('pasien.edit', $pasien) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('pasien.destroy', $pasien) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data pasien.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pasiens->hasPages())
    <div class="card-footer bg-white">
        {{ $pasiens->links() }}
    </div>
    @endif
</div>
@endsection
