@extends('layout.appadmin')

@section('title', 'Edit Pengalaman')

@section('content')
<div class="container mt-4">
    <h4 class="fw-bold text-dark mb-3">Edit Pengalaman Magang</h4>

    <form action="{{ route('pengalaman.update', $pengalaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tempat Magang</label>
            <input type="text" name="tempat_magang" class="form-control"
                   value="{{ old('tempat_magang', $pengalaman->tempat_magang) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control"
                   value="{{ old('tanggal_mulai', $pengalaman->tanggal_mulai) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control"
                   value="{{ old('tanggal_selesai', $pengalaman->tanggal_selesai) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi', $pengalaman->deskripsi) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('pengalaman') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
