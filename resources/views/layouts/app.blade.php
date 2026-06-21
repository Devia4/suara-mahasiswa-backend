@php
use Illuminate\Support\Facades\Auth;
@endphp

<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Suara Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <!-- LOGO -->

    <div class="logo text-center">

        <img src="{{ asset('assets/images/logo.png') }}"
            alt="Logo Suara Mahasiswa"
            class="sidebar-logo">

        <h4 class="sidebar-title">
            SUARA
            <br>
            MAHASISWA
        </h4>

    </div>

    <!-- MENU -->

    <div class="menu">

    {{-- MENU MAHASISWA --}}
    @if(Auth::check() && Auth::user()->role == 'mahasiswa')

        <a href="/dashboard" class="menu-item">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <a href="/buat-laporan" class="menu-item">
            <i class="fa-solid fa-file-circle-plus"></i>
            <span>Buat Laporan</span>
        </a>

        <a href="/status-laporan" class="menu-item">
            <i class="fa-solid fa-list-check"></i>
            <span>Status</span>
        </a>

        <a href="/pengumuman" class="menu-item">
            <i class="fa-solid fa-bullhorn"></i>
            <span>Pengumuman</span>
        </a>

        <a href="/chat-admin" class="menu-item">
            <i class="fa-solid fa-comments"></i>
            <span>Chat</span>
        </a>

        <a href="/profile" class="menu-item">
            <i class="fa-solid fa-user"></i>
            <span>Profil</span>
        </a>

    @endif


    {{-- MENU ADMIN --}}
    @if(Auth::check() && Auth::user()->role == 'admin')

        <a href="/admin/dashboard" class="menu-item">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard Admin</span>
        </a>

        <a href="/admin/laporan" class="menu-item">
            <i class="fa-solid fa-file-circle-check"></i>
            <span>Kelola Laporan</span>
        </a>

        <a href="/admin/chat" class="menu-item">
            <i class="fa-solid fa-comments"></i>
            <span>Chat Mahasiswa</span>
        </a>

        <a href="/admin/pengumuman" class="menu-item">
            <i class="fa-solid fa-bullhorn"></i>
            <span>Kelola Pengumuman</span>
        </a>

        <a href="/profile" class="menu-item">
            <i class="fa-solid fa-user"></i>
            <span>Profil</span>
        </a>

    @endif


    </div>

</div>

<!-- CONTENT -->

@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</body>
</html>
