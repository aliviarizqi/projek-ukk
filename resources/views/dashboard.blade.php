@extends('layout.appadmin')

@section('title', 'Dashboard')

@section('content')
<div class="alert alert-info shadow-sm">
  <h4>Selamat Datang di Dashboard Portfolio Siswa</h4>
  <p>Halaman yang berisi informasi dan data lengkap mengenai profil dan biodata siswa SMK Syafi'i Akrom.</p>
</div>

<div class="row g-4">
  <div class="col-md-4">
    <div class="card shadow text-center p-4">
      <i class="bi bi-person fs-1 text-info"></i>
      <h5>Biodata</h5>
      <p>Informasi pribadi lengkap.</p>
      <a href="{{ route('bio') }}" class="btn btn-outline-info btn-sm">Lihat</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow text-center p-4">
      <i class="bi bi-laptop fs-1 text-info"></i>
      <h5>Project</h5>
      <p>Kumpulan karya dan tugas.</p>
      <a href="{{ route('karya') }}" class="btn btn-outline-info btn-sm">Lihat</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow text-center p-4">
      <i class="bi bi-lightbulb fs-1 text-info"></i>
      <h5>Keahlian</h5>
      <p>Beberapa Keahlian Siswa</p>
      <a href="{{ route('keahlian') }}" class="btn btn-outline-info btn-sm">Lihat</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow text-center p-4">
      <i class="bi bi-briefcase fs-1 text-info"></i>
      <h5>Pengalaman</h5>
      <p>Pengalaman Magang Siswa</p>
      <a href="{{ route('pengalaman') }}" class="btn btn-outline-info btn-sm">Lihat</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow text-center p-4">
      <i class="bi bi-award fs-1 text-info"></i>
      <h5>Sertifikat</h5>
      <p>Prestasi & penghargaan Anda.</p>
      <a href="{{ route('sertifikat') }}" class="btn btn-outline-info btn-sm">Lihat</a>
    </div>
  </div>
</div>
@endsection

