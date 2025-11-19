@extends('layout.appadmin')

@section('title', 'Edit Biodata')

@section('content')
<div class="container mt-4">
    <h4 class="fw-bold text-dark mb-3">Edit Biodata Siswa</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong><br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


<div class="card shadow p-4">
    <form action="{{ route('biodata.update', $biodata->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- ini penting untuk mengubah POST jadi PUT --}}

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $biodata->nama }}">
        </div>

        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control" value="{{ $biodata->nis }}">
        </div>

        <div class="mb-3">
            <label for="jurusan" class="form-label">Jurusan</label>
           <select name="jurusan" class="form-control">
              <option value="PPLG" {{ $biodata->jurusan == 'PPLG' ? 'selected' : '' }}>PPLG</option>
              <option value="TJKT" {{ $biodata->jurusan == 'TJKT' ? 'selected' : '' }}>TJKT</option>
              <option value="Busana" {{ $biodata->jurusan == 'Busana' ? 'selected' : '' }}>Busana</option>
              <option value="TKRO" {{ $biodata->jurusan == 'TKRO' ? 'selected' : '' }}>TKRO</option>
              <option value="TBSM" {{ $biodata->jurusan == 'TBSM' ? 'selected' : '' }}>TBSM</option>
           </select>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $biodata->email }}">
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No. HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ $biodata->no_hp }}">
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('biodata.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

</div>
@endsection

