@extends('layout.appadmin')

@section('title', 'Tambah Biodata')

@section('content')
<div class="card shadow p-4">
   <form action="{{ route('biodata.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nama">Nama</label>
        <input type="text" name="nama" class="form-control">
    </div>

    <div class="mb-3">
        <label for="nis">NIS</label>
        <input type="text" name="nis" class="form-control">
    </div>

    <div class="mb-3">
        <label for="jurusan">Jurusan</label>
       <select name="jurusan" class="form-control" required>
            <option value="" disabled selected>Pilih Jurusan</option>
            <option value="PPLG">PPLG</option>
            <option value="TJKT">TJKT</option>
            <option value="busana">Busana</option>
            <option value="TKRO">TKRO</option>
            <option value="TBSM">TBSM</option>
      </select>

    </div>

    <div class="mb-3">
        <label for="email">Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label for="no_hp">No. HP</label>
        <input type="text" name="no_hp" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

</div>
@endsection


