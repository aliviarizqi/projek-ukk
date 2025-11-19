@extends('layout.applogin')

 @section('title', 'Halaman Login')

 @section('content')

<div class="login-box">
    <h2>Login</h2>
    <form action="{{route('dashboard')}}" method="get">
      <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="name" class="form-control" id="name" placeholder="name" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Kata Sandi</label>
        <input type="password" class="form-control" id="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-custom mt-3">Masuk</button>
      <div class="text-center mt-3">
        <small>Belum punya akun? <a href="#" class="text-link">Daftar</a></small>
      </div>
    </form>
  </div>


 @endsection
