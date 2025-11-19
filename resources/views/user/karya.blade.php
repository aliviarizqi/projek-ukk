@extends('layout.appuser')

@section('content')
<section id="karya" class="mt-5 pt-5">
  <div class="container">
    <h2 class="fw-bold mb-4 text-center text-gradient">💻 Karya Siswa 💻</h2>
    <div class="row g-4">
      @forelse($projects as $project)
        <div class="col-md-4">
          <div class="card p-3 text-center">
            <i class="bi bi-laptop fs-1 text-primary"></i>
            <h5 class="mt-3 fw-bold">{{ $project->nama_project }}</h5>
            <p class="text-muted">{{ Str::limit($project->deskripsi,120) }}</p>
            <p class="small text-muted">{{ $project->tanggal }}</p>
          </div>
        </div>
      @empty
        <p class="text-center text-muted">Belum ada karya.</p>
      @endforelse
    </div>
  </div>
</section>
@endsection
