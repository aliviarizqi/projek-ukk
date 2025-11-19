@extends('layout.appadmin')

@section('title', 'Tambah Pengalaman')

@section('content')
<div class="container mt-4">
    <h4 class="fw-bold text-dark mb-3">Tambah Pengalaman Magang</h4>

    <form action="{{ route('pengalaman.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tempat Magang</label>
            <input type="text" name="tempat_magang" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pengalaman') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
