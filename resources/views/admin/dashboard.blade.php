@php
use Illuminate\Support\Facades\Auth;
use App\Models\Notifikasi;
@endphp

@extends('layouts.app')

@section('content')

<div class="main">

    <div class="topbar">

        <div class="topbar-left">

            <div>

                <h5 class="mb-0">
                    Dashboard Admin
                </h5>

                <small>
                    Selamat datang kembali,
                    {{ Auth::user()->name }} 👋
                </small>

            </div>

        </div>

        <div class="topbar-right">

<a href="{{ route('notifikasi') }}"
   class="notification me-3 position-relative">

    <i class="fa-regular fa-bell"></i>

    @php
    $unreadNotif = \App\Models\Notifikasi::where(
        'user_id',
        Auth::id()
    )->where(
        'is_read',
        false
    )->count();
    @endphp
    @if($unreadNotif > 0)

    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill">
        {{ $unreadNotif }}
    </span>

    @endif

</a>

    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
         width="45"
         class="rounded-circle">

            <div>

                <h6 class="mb-0">
                    {{ Auth::user()->name }}
                </h6>

                <small>
                    Admin
                </small>

            </div>

        </div>

    </div>

    <!-- WELCOME -->

    <div class="custom-card welcome-card">

        <div>

            <h2>
                Halo, {{ Auth::user()->name }} 👋
            </h2>

            <p>
                Selamat datang di Dashboard Admin
            </p>

        </div>

    </div>

    <!-- MENU CEPAT -->

    <div class="quick-menu">

        <div class="quick-item">

            <i class="fa-solid fa-users"></i>

            <h6>Total User</h6>

            <p>
                {{ $totalUser }} User
            </p>

        </div>

        <div class="quick-item">

            <i class="fa-solid fa-file-lines"></i>

            <h6>Total Laporan</h6>

            <p>
                {{ $totalLaporan }} Laporan
            </p>

        </div>

        <a href="/admin/pengumuman"
   class="quick-item text-decoration-none">

    <i class="fa-solid fa-bullhorn"></i>

    <h6>Kelola Pengumuman</h6>

    <p>
        Tambah dan kelola pengumuman
    </p>

</a>

        <a href="{{ route('admin.laporan') }}"
           class="quick-item text-decoration-none">

            <i class="fa-solid fa-list-check"></i>

            <h6>Status Laporan</h6>

            <p>
                Kelola status laporan
            </p>

        </a>

    </div>

    <!-- NOTIFIKASI -->

    <div class="custom-card">

        <div class="section-title">

            <h5>
                Notifikasi
            </h5>

            <a href="{{ route('notifikasi') }}">
                Lihat Semua
            </a>

        </div>

       @php
        $notifikasi = Notifikasi::where(
            'user_id',
            Auth::id()
        )->latest()->first();
        @endphp

@if($notifikasi)

<div class="report-card">

    <div class="report-left">

        <img src="https://cdn-icons-png.flaticon.com/512/1827/1827392.png">

        <div class="report-info">

            <h6>{{ $notifikasi->judul }}</h6>

            <p>{{ $notifikasi->pesan }}</p>

            <small>
                {{ $notifikasi->created_at->format('d M Y') }}
            </small>

        </div>

    </div>

</div>

@endif

    </div>

</div>

@endsection