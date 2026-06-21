@php
use Illuminate\Support\Facades\Auth;
@endphp

@extends('layouts.app')

@section('content')

<div class="main">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-left">

            <i class="fa-solid fa-user"></i>

            <div>

                <h5 class="mb-0">
                Profil {{ ucfirst(Auth::user()->role) }}
            </h5>

                <small>
                    Kelola informasi akun anda
                </small>

            </div>

        </div>

    </div>

    <div class="row">

        <!-- KIRI -->

        <div class="col-lg-4">

            <div class="custom-card text-center">

                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                     class="rounded-circle mb-3"
                     width="120">

                <h4>
                    {{ Auth::user()->name }}
                </h4>

                <p class="text-muted mb-1">
                    {{ Auth::user()->email }}
                </p>

                <small class="text-primary">
                    {{ ucfirst(Auth::user()->role) }}
                </small>

                @if(Auth::user()->role == 'mahasiswa')

                    <div class="row mt-4">

                        <div class="col-12 text-center">

                            <h5>
                                {{ App\Models\Laporan::where('user_id', Auth::id())->count() }}
                            </h5>

                            <small class="text-muted">
                                Total Laporan
                            </small>

                        </div>

                    </div>

                    @endif

                <div class="d-grid gap-2 mt-4">

                    <button type="button"
                            onclick="document.getElementById('form-profile').scrollIntoView({behavior:'smooth'})"
                            class="btn btn-primary">

                        Edit Profil

                    </button>

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button type="submit"
                                class="btn btn-light">

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- KANAN -->

        <div class="col-lg-8">

            <div class="custom-card">

                <h5 class="mb-4">
                    Informasi Akun
                </h5>

                <form method="POST"
                      action="{{ route('profile.update') }}"
                      id="form-profile">

                    @csrf

                    <div class="row">

                        <!-- NAMA -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                            name="name"
                            class="form-control"
                            value="{{ Auth::user()->name }}"
                            required>

                        </div>

                        @if(Auth::user()->role == 'mahasiswa')

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                NIM
                            </label>

                            <input type="text"
                                name="nim"
                                class="form-control"
                                value="{{ Auth::user()->nim }}">

                        </div>

                        @endif

                        <!-- EMAIL -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ Auth::user()->email }}"
                                   required>

                        </div>

                        <!-- ROLE -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Role
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ ucfirst(Auth::user()->role) }}"
                                   readonly>

                        </div>

                        <!-- STATUS -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="Aktif"
                                   readonly>

                        </div>

                    </div>

                    <button type="submit"
                            class="btn btn-primary">

                        Simpan Perubahan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection