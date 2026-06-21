@php
use Illuminate\Support\Facades\Auth;
@endphp

@extends('layouts.app')

@section('content')

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-left">

            <i class="fa-solid fa-list"></i>

            <div>

                <h5 class="mb-0">
                    Status Laporan
                </h5>

                <small>
                    Lihat perkembangan laporan anda
                </small>

            </div>

        </div>

        <div class="topbar-right">

            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                 width="45"
                 class="rounded-circle">

            <div>

                <h6 class="mb-0">

                    {{ Auth::user()->name }}

                </h6>

                <small>

                    {{ ucfirst(Auth::user()->role) }}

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

    <!-- LAPORAN -->

    <div class="custom-card">

        <h5 class="mb-4">
            Riwayat Laporan
        </h5>

        @forelse($laporan as $item)

        <div class="report-card mb-4">

            <div class="report-left">

                @if($item->foto)

                    <img src="{{ asset('uploads/'.$item->foto) }}"
                         width="100">

                @else

                    <img src="https://picsum.photos/100">

                @endif

                <div class="report-info">

                    <h6>

                        {{ $item->judul }}

                    </h6>

                    <p>

                        {{ $item->deskripsi }}

                    </p>

                    <small>

                        {{ $item->kategori }}
                        •
                        {{ $item->created_at->format('d M Y') }}

                    </small>

                </div>

            </div>

            <!-- STATUS -->

            @if($item->status == 'menunggu')

                <div class="status pending">

                    Menunggu

                </div>

            

            @elseif($item->status == 'disetujui')

                <div class="status selesai">

                    Selesai

                </div>

            @else

                <div class="status ditolak">

                    Ditolak

                </div>

            @endif

        </div>

        @empty

        <div class="alert alert-warning">

            Belum ada laporan.

        </div>

        @endforelse

    </div>

</div>

@endsection
