@extends('layout.appadmin')

@section('title', 'Pengalaman Magang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark mb-0">Daftar Pengalaman Magang</h4>
    <a href="{{ route('pengalaman.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Pengalaman
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped table-bordered align-middle text-center">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Tempat</th>
            <th>Periode</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pengalaman as $index => $item)
        <tr>
           <td>{{ $index + 1 }}</td>
           <td>{{ $item->tempat_magang }}</td>
           <td>{{ $item->tanggal_mulai }} - {{ $item->tanggal_selesai }}</td>
           <td class="text-start">{{ $item->deskripsi }}</td>
           <td>
           <a href="{{ route('pengalaman.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
           <form action="{{ route('pengalaman.destroy', $item->id) }}" method="POST" class="d-inline">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
           </form>
           </td>
       </tr>
    @empty
      <tr>
         <td colspan="5" class="text-center">Belum ada data pengalaman</td>
     </tr>
        @endforelse
    </tbody>

</table>
@endsection
