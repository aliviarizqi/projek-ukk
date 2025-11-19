@extends('layout.appadmin')

@section('title', 'Tambah Sertifikat')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold text-primary mb-4">Tambah Sertifikat</h3>

    <form action="{{ route('sertifikat.store') }}" method="POST" class="card p-4 shadow-sm rounded-4">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Sertifikat</label>
            <input type="text" name="nama_sertifikat" class="form-control"  required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun</label>
            <input type="number" name="tahun" class="form-control"  required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penyelenggara</label>
            <input type="text" name="penyelenggara" class="form-control" required>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('sertifikat') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
