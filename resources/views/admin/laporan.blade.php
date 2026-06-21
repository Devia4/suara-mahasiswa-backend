@extends('layouts.app')

@section('content')

<div class="main">

    <div class="topbar">

        <div class="topbar-left">

            <i class="fa-solid fa-file-circle-check"></i>

            <div>

                <h5>
                    Approval Laporan
                </h5>

                <small>
                    Setujui atau tolak laporan mahasiswa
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

    <!-- DATA LAPORAN -->

    <div class="custom-card">

        @forelse($laporan as $item)

        <div class="report-card mb-4">

            <div class="report-left">

                @if($item->foto)

                    <img src="{{ asset('uploads/'.$item->foto) }}"
                         width="120">

                @endif

                <div class="report-info">

                    <h5>

                        {{ $item->judul }}

                    </h5>

                    <p>

                        {{ $item->deskripsi }}

                    </p>

                    <small>

                        {{ $item->kategori }}

                    </small>

                    <br>

                    <small>

                        Status:
                        <b>{{ $item->status }}</b>

                    </small>

                </div>

            </div>

            <!-- FORM STATUS -->

            <form action="{{ route('admin.laporan.status', $item->id) }}"
                  method="POST">

                @csrf

                <select name="status"
                        class="form-control mb-2">

                    <option value="menunggu"
                        {{ $item->status == 'menunggu' ? 'selected' : '' }}>

                        Menunggu

                    </option>

                    <option value="disetujui"
                        {{ $item->status == 'disetujui' ? 'selected' : '' }}>

                        Disetujui

                    </option>

                    <option value="ditolak"
                        {{ $item->status == 'ditolak' ? 'selected' : '' }}>

                        Ditolak

                    </option>

                </select>

                <button type="submit"
                        class="btn btn-primary">

                    Update Status

                </button>

            </form>

        </div>

        <hr>

        @empty

        <div class="alert alert-warning">

            Belum ada laporan.

        </div>

        @endforelse

    </div>

</div>

@endsection

