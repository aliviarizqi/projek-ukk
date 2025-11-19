@extends('layout.appadmin')

@section('title', 'Tambah Project')

@section('content')
<div class="card shadow p-4">
    <h4 class="fw-bold text-primary mb-3">Tambah Project</h4>

    <form action="{{ route('project.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_project" class="form-label">Nama Project</label>
            <input type="text" name="nama_project" id="nama_project" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <textarea name="status" id="status" rows="3" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('project.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
