@extends('layout.appadmin')

@section('title', 'Keahlian')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold text-primary mb-4">Keahlian Utama</h3>

    <div class="list-group shadow-sm rounded-4">
        <div class="list-group-item d-flex align-items-center py-4">
            <div class="icon bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width:60px; height:60px;">
                <i class="bi bi-code-slash fs-4"></i>
            </div>
            <div>
                <h5 class="mb-1 fw-bold">HTML, CSS, JavaScript</h5>
                <p class="mb-0 text-muted">Membuat tampilan web responsif dan interaktif dengan struktur HTML, desain CSS, serta logika dasar JavaScript.</p>
            </div>
        </div>

        <div class="list-group-item d-flex align-items-center py-4">
            <div class="icon bg-light text-danger rounded-circle d-flex align-items-center justify-content-center me-3" style="width:60px; height:60px;">
                <i class="bi bi-layers fs-4"></i>
            </div>
            <div>
                <h5 class="mb-1 fw-bold">Laravel Framework</h5>
                <p class="mb-0 text-muted">Mengembangkan aplikasi web dinamis dengan struktur MVC menggunakan Laravel dan Blade Template Engine.</p>
            </div>
        </div>

        <div class="list-group-item d-flex align-items-center py-4">
            <div class="icon bg-light text-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width:60px; height:60px;">
                <i class="bi bi-palette fs-4"></i>
            </div>
            <div>
                <h5 class="mb-1 fw-bold">UI/UX Design (Figma)</h5>
                <p class="mb-0 text-muted">Merancang antarmuka dan pengalaman pengguna dengan pendekatan desain modern dan minimalis.</p>
            </div>
        </div>

        <div class="list-group-item d-flex align-items-center py-4">
            <div class="icon bg-light text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width:60px; height:60px;">
                <i class="bi bi-database fs-4"></i>
            </div>
            <div>
                <h5 class="mb-1 fw-bold">Database MySQL</h5>
                <p class="mb-0 text-muted">Mengelola dan merancang database relasional menggunakan MySQL untuk mendukung aplikasi berbasis data.</p>
            </div>
        </div>
    </div>
</div>
@endsection
