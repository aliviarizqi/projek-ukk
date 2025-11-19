@extends('layout.appuser')

@section('content')
<section id="sertifikat" class="mt-5 pt-5">
    <h2 class="fw-bold mb-4 text-center text-gradient">🏆 Prestasi Siswa 🏆</h2>
 <div class="container-sertifikat">
    <h2 class="judul-sertifikat">Daftar Sertifikat</h2>

    <div class="grid-sertifikat">
        @foreach ($sertifikat as $item)
            <div class="card-sertifikat">
                <h4 class="nama-sertifikat">{{ $item->nama_sertifikat }}</h4>
                <p class="penyelenggara">{{ $item->penyelenggara }}</p>
                <p class="tanggal">{{ $item->tahun }}</p>
            </div>
        @endforeach
    </div>
</div>




</section>
@endsection
