@extends('layouts.app')

@section('content')

<div class="main">

    <div class="topbar">

        <div>
            <h5 class="mb-0">Informasi Kampus</h5>
            <small>Berita dan informasi terbaru kampus</small>
        </div>

    </div>

    <div class="row g-4">

        <!-- BERITA -->

        <div class="col-md-6">

            <div class="table-card">

                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1"
                     class="img-fluid rounded mb-3">

                <h5>
                    Seminar Teknologi Nasional
                </h5>

                <p class="text-muted">
                    Kampus mengadakan seminar nasional teknologi bulan depan.
                </p>

                <button class="btn btn-primary">
                    Baca Selengkapnya
                </button>

            </div>

        </div>

        <!-- BERITA -->

        <div class="col-md-6">

            <div class="table-card">

                <img src="https://images.unsplash.com/photo-1513258496099-48168024aec0"
                     class="img-fluid rounded mb-3">

                <h5>
                    Lomba Inovasi Mahasiswa
                </h5>

                <p class="text-muted">
                    Pendaftaran lomba inovasi mahasiswa telah dibuka.
                </p>

                <button class="btn btn-primary">
                    Baca Selengkapnya
                </button>

            </div>

        </div>

    </div>

</div>

@endsection
