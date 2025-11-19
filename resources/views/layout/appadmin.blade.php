<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> @yield('title', 'Halaman Admin') </title>
     <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
     <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
     <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
     <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">

</head>
<body>

    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="p-3">
            <div>
                <h4 class="text-white mb-4">
                    <i class="bi bi-person-badge"></i> <span class="text-info">Portfolio</span>
                </h4>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a href="{{ url('/dashboard') }}" class="nav-link">
                            <i class="bi bi-house me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('bio') }}" class="nav-link">
                            <i class="bi bi-person me-2"></i>Biodata</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('karya') }}" class="nav-link">
                            <i class="bi bi-laptop me-2"></i>Project</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('keahlian') }}" class="nav-link">
                            <i class="bi bi-lightbulb me-2"></i>Keahlian</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('sertifikat') }}" class="nav-link">
                            <i class="bi bi-award me-2"></i>Sertifikat</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengalaman') }}" class="nav-link">
                            <i class="bi bi-briefcase me-2"></i>Pengalaman</a>
                    </li>
                </ul>
            </div>
            <div class="text-center mt-3">
                <small>&copy; 2025 Portfolio</small>
            </div>
        </nav>

        <!-- Main Content -->
        <div id="content" class="flex-grow-1">
            <div id="topbar">
                <button id="menu-toggle" class="btn btn-sm d-md-none"><i class="bi bi-list"></i></button>
                <h6 class="mb-0">@yield('title')</h6>
            </div>

            <div class="p-3">
                @yield('content')
            </div>
        </div>
    </div>






<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/jquery.min.js') }}"></script>

</body>
</html>

