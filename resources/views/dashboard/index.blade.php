@php
use Illuminate\Support\Facades\Auth;
@endphp

@extends('layouts.app')

@section('content')

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-left">


            <div>

                <h5 class="mb-0">
                    Dashboard
                </h5>

                <small>
                    Selamat datang kembali,
                    {{ Auth::user()->name }} 👋
                </small>

            </div>

        </div>

        <div class="topbar-right">

            @php
            $jumlahNotif = \App\Models\Notifikasi::where(
                'user_id',
                Auth::id()
            )->where(
                'is_read',
                false
            )->count();
            @endphp

            <a href="{{ route('notifikasi') }}"
            class="notification position-relative me-3">

                <i class="fa-regular fa-bell"></i>

                @if($jumlahNotif > 0)

                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill">

                        {{ $jumlahNotif }}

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

                    {{ Auth::user()->role }}

                </small>

            </div>

        </div>

    </div>

    <!-- WELCOME -->

    <div class="custom-card welcome-card">

        <div>

            <h2>

                Halo,
                {{ Auth::user()->name }} 👋

            </h2>

            <p>
                Selamat datang di Suara Mahasiswa
            </p>

        </div>

        <div class="custom-card">

            <small>
                Informasi Akun
            </small>

            <h6>

                {{ ucfirst(Auth::user()->role) }}

            </h6>

        </div>

    </div>

    <!-- MENU CEPAT -->

<!-- MENU CEPAT -->
<div class="quick-menu">

    @if(Auth::user()->role == 'mahasiswa')

        <a href="{{ route('laporan.create') }}" class="quick-item text-decoration-none">

            <i class="fa-solid fa-file-circle-plus"></i>

            <h6>Buat Laporan</h6>

            <p>Laporkan keluhan anda</p>

        </a>

        <a href="{{ route('laporan.status') }}" class="quick-item text-decoration-none">

            <i class="fa-solid fa-list-check"></i>

            <h6>Status Laporan</h6>

            <p>Lihat status laporan</p>

        </a>

        <a href="{{ route('chat.index') }}" class="quick-item text-decoration-none">

            <i class="fa-solid fa-comments"></i>

            <h6>Chat Admin</h6>

            <p>Kirim pesan ke admin</p>

        </a>

    @else

        <div class="quick-item">

            <i class="fa-solid fa-users"></i>

            <h6>Total User</h6>

            <p>{{ \App\Models\User::count() }} User</p>

        </div>

        <div class="quick-item">

            <i class="fa-solid fa-file-lines"></i>

            <h6>Total Laporan</h6>

            <p>{{ \App\Models\Laporan::count() }} Laporan</p>

        </div>

        <a href="/admin/pengumuman"
           class="quick-item text-decoration-none">

            <i class="fa-solid fa-bullhorn"></i>

            <h6>Kelola Pengumuman</h6>

            <p>Tambah dan kelola pengumuman</p>

        </a>

        <a href="{{ route('admin.laporan') }}"
           class="quick-item text-decoration-none">

            <i class="fa-solid fa-list-check"></i>

            <h6>Status Laporan</h6>

            <p>Kelola status laporan</p>

        </a>

    @endif

</div>

 <div class="custom-card">

    <div class="section-title">

        <h5>Notifikasi</h5>

        <a href="{{ route('notifikasi') }}">
            Lihat Semua
        </a>

    </div>

    <div class="report-card">

        <div class="report-left">

            <img src="https://cdn-icons-png.flaticon.com/512/1827/1827392.png">

            <div class="report-info">

                @if(Auth::user()->role == 'admin')

                    <h6>Laporan Baru</h6>

                    <p>
                        Ada laporan baru dari mahasiswa
                    </p>

                @else

                    <h6>Status Laporan</h6>

                    <p>
                        Laporan anda sedang diproses
                    </p>

                @endif

                <small>
                    {{ now()->format('d M Y') }}
                </small>

            </div>

        </div>

    </div>

</div>

@endsection
