@extends('layouts.app')

@section('content')

<div class="main">

    <div class="topbar">
        <h4>Notifikasi</h4>
    </div>

    <div class="custom-card">

        @forelse($notifikasi as $item)

            <div class="report-card">

                <div class="report-info">

                    <h6>{{ $item->judul }}</h6>

                    <p>{{ $item->pesan }}</p>

                    <small>
                        {{ $item->created_at->format('d M Y H:i') }}
                    </small>

                </div>

            </div>

            <hr>

        @empty

            <p>Tidak ada notifikasi</p>

        @endforelse

    </div>

</div>

@endsection