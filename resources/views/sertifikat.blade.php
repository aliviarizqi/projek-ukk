@extends('layout.appadmin')

@section('title', 'Sertifikat')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">Sertifikat yang Dimiliki</h3>
        <a href="{{ route('sertifikat.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>Tambah Sertifikat
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <table class="table table-hover shadow-sm rounded-4 overflow-hidden align-middle">
        <thead class="table-info">
            <tr>
                <th>No</th>
                <th>Nama Sertifikat</th>
                <th>Tahun</th>
                <th>Penyelenggara</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sertifikat as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_sertifikat }}</td>
                    <td>{{ $item->tahun }}</td>
                    <td>{{ $item->penyelenggara }}</td>
                    <td class="text-center">
                        <a href="{{ route('sertifikat.edit', $item->id) }}" class="btn btn-warning btn-sm rounded-circle me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('sertifikat.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus sertifikat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm rounded-circle">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada sertifikat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
