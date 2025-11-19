@extends('layout.appuser')

@section('content')
<div class="container mt-5 pt-4">
  <h2 class="fw-bold mb-4 text-center text-gradient">🌟 Biodata Siswa 🌟</h2>

  <div class="row g-4">
    @forelse($biodatas as $bio)
      <div class="col-md-6 col-lg-4">
        <div class="card biodata-card shadow-lg border-0 rounded-4">
          <div class="card-header bg-gradient text-white fw-semibold rounded-top-4">
            <i class="bi bi-person-circle me-2"></i>{{ $bio->nama }}
          </div>
          <div class="card-body bg-light rounded-bottom-4">
            <ul class="list-unstyled mb-3">
              <li class="mb-2"><i class="bi bi-person-badge-fill me-2 text-info"></i><strong>NIS:</strong> {{ $bio->nis }}</li>
              <li class="mb-2"><i class="bi bi-mortarboard-fill me-2 text-warning"></i><strong>Jurusan:</strong> {{ $bio->jurusan }}</li>
              <li class="mb-2"><i class="bi bi-envelope-fill me-2 text-danger"></i>{{ $bio->email }}</li>
              <li class="mb-2"><i class="bi bi-telephone-fill me-2 text-success"></i>{{ $bio->no_hp }}</li>
            </ul>
            <div class="text-center">
              <a href="#" class="btn btn-gradient btn-sm rounded-pill px-4 fw-semibold">
                <i class="bi bi-eye-fill me-1"></i>Lihat Detail
              </a>
            </div>
          </div>
        </div>
      </div>
    @empty
      <p class="text-muted text-center">Belum ada data biodata siswa.</p>
    @endforelse
  </div>
</div>
@endsection
