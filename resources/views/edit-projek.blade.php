@extends('layout.appadmin')

@section('title', 'Edit Project')

@section('content')
<h3 class="mb-4 fw-bold text-primary">Edit Project</h3>

<form action="{{ route('project.update', $project->id) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Project</label>
        <input type="text" name="nama_project" class="form-control"
               value="{{ $project->nama_project }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3" required>{{ $project->deskripsi }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control"
               value="{{ $project->tanggal }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <input type="text" name="status" class="form-control"
               value="{{ $project->status }}"
               placeholder="contoh: proses / selesai / perencanaan" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('project.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection

