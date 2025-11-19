<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Portofolio Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('css/user.css') }}" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('user.home') }}">Portofolio Siswa</a>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('user.home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('user.biodata') }}">Biodata</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('user.karya') }}">Karya</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('user.prestasi') }}">Sertifikat</a></li>
      </ul>
    </div>
  </nav>

  <main class="pt-4 mt-4">
    @yield('content')
  </main>

  <footer class="mt-2">
    <div class="container text-center py-3 text-muted">
  </footer>
</body>
</html>

