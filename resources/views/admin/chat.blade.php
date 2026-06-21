@extends('layouts.app')

@section('content')

<div class="main">

    <div class="topbar">

        <div class="topbar-left">

            <i class="fa-solid fa-comments"></i>

            <div>

                <h5>Chat Mahasiswa</h5>

                <small>
                    Balas pesan mahasiswa
                </small>

            </div>

        </div>

    </div>

    <div class="custom-card">

        @foreach($chat as $item)

        <div class="mb-4">

            <h6>

                User ID:
                {{ $item->user_id }}

            </h6>

            <p>

                <b>Pertanyaan:</b>
                {{ $item->pertanyaan }}

            </p>

            <p>

                <b>Balasan:</b>

                {{ $item->jawaban ?? '-' }}

            </p>

            <form action="{{ route('admin.chat.balas', $item->id) }}"
                  method="POST">

                @csrf

                <textarea name="balasan_admin"
                          class="form-control mb-2"
                          rows="3"
                          placeholder="Balas admin..."></textarea>

                <button class="btn btn-primary">

                    Kirim Balasan

                </button>

            </form>

            <hr>

        </div>

        @endforeach

    </div>

</div>

@endsection