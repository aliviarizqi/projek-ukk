@extends('layout.appadmin')

@section('title', 'Daftar Project')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark mb-0">Daftar Project</h4>
    <a href="{{ route('project.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Project
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
       <tr>
           <th scope="col" style="width: 60px;">No</th>
           <th scope="col">Nama Project</th>
           <th scope="col">Deskripsi</th>
           <th scope="col" style="width: 140px;">Tanggal</th>
           <th scope="col" style="width: 140px;">Status</th>
           <th scope="col" style="width: 140px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($project as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_project }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>{{ $item->tanggal }}</td>
            <td>{{ $item->status }}</td>
            <td>
                <a href="{{ route('project.edit', $item->id) }}" class="btn btn-warning btn-sm"> <i class="bi bi-pencil-square"></i> Edit</a>
                <form action="{{ route('project.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus project ini?')"> <i class="bi bi-trash"></i> </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
