@extends('layouts.app')

@section('content')

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-left">

            <i class="fa-solid fa-bullhorn"></i>

            <div>

                <h5>
                    Kelola Pengumuman
                </h5>

                <small>
                    Tambah dan hapus pengumuman kampus
                </small>

            </div>

        </div>

    </div>

    <!-- ALERT -->

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <!-- FORM TAMBAH -->

    <div class="custom-card mb-4">

        <h5 class="mb-4">
            Tambah Pengumuman
        </h5>

        <form action="{{ route('pengumuman.store') }}"
              method="POST">

            @csrf

            <!-- JUDUL -->

            <div class="mb-3">

                <label class="form-label">

                    Judul Pengumuman

                </label>

                <input type="text"
                       name="judul"
                       class="form-control"
                       required>

            </div>

            <!-- ISI -->

            <div class="mb-3">

                <label class="form-label">

                    Isi Pengumuman

                </label>

                <textarea name="isi"
                          rows="5"
                          class="form-control"
                          required></textarea>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                Tambah Pengumuman

            </button>

        </form>

    </div>

    <!-- DATA PENGUMUMAN -->

    <div class="custom-card">

        <h5 class="mb-4">
            Daftar Pengumuman
        </h5>

        @forelse($pengumuman as $item)

        <div class="report-card mb-4">

            <div class="report-info">

                <h5>

                    {{ $item->judul }}

                </h5>

                <p>

                    {{ $item->isi }}

                </p>

                <small>

                    {{ $item->created_at->format('d M Y') }}

                </small>

            </div>

            <!-- HAPUS -->

            <form action="{{ route('pengumuman.delete', $item->id) }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-danger">

                    Hapus

                </button>

            </form>

        </div>

        <hr>

        @empty

        <div class="alert alert-warning">

            Belum ada pengumuman.

        </div>

        @endforelse

    </div>

</div>

@endsection
