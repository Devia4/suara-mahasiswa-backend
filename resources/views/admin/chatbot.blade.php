@extends('layouts.app')

@section('content')

<div class="main">

    <div class="topbar">
        <h4>Kelola FAQ Bot</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="custom-card mb-4">

        <form action="/admin/chatbot/store"
              method="POST">

            @csrf

            <div class="mb-3">
                <label>Keyword</label>
                <input type="text"
                       name="keyword"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Jawaban Bot</label>
                <textarea
                    name="jawaban"
                    class="form-control"
                    rows="4"
                    required></textarea>
            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>

    <div class="custom-card">

        @foreach($chatbot as $item)

            <div class="mb-3">

                <b>{{ $item->keyword }}</b>

                <p>
                    {{ $item->jawaban }}
                </p>

                <form action="/admin/chatbot/delete/{{ $item->id }}"
                      method="POST">

                    @csrf

                    <button class="btn btn-danger btn-sm">
                        Hapus
                    </button>

                </form>

                <hr>

            </div>

        @endforeach

    </div>

</div>

@endsection