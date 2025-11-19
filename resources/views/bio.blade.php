@extends('layout.appadmin')

@section('title', 'Biodata')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0">Biodata Siswa</h4>
        <a href="{{ route('insert') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Tambah Data
        </a>
    </div>
  @if(session('success'))
   <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
 @endif

 <table class="table table-striped table-bordered align-middle text-center">
    <thead class="table-dark">
        <tr>
           <th>Nama</th>
           <th>NIS</th>
           <th>Jurusan</th>
           <th>Email</th>
           <th>No. HP</th>
           <th>Aksi</th>
        </tr>
    </thead>
      <tbody>
    @foreach ($biodata as $item)
        <tr>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->nis }}</td>
            <td>{{ $item->jurusan }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->no_hp }}</td>
            <td>
               <a href="{{ route('biodata.edit', $item->id) }}" class="btn btn-warning btn-sm">
                   <i class="bi bi-pencil-square"></i> Edit
               </a>

            <form action="{{ route('biodata.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
               @csrf
               @method('DELETE')
               <button type="submit" class="btn btn-danger btn-sm">
               <i class="bi bi-trash"></i>
               </button>
            </form>

            </td>
        </tr>
    @endforeach
</tbody>

</table>

@endsection

