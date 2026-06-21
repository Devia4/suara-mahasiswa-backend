@extends('layouts.app')

@section('content')

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-left">

            <i class="fa-solid fa-comments"></i>

            <div>

                <h5>Chat Bot Kampus</h5>

                <small>
                    Chat otomatis bantuan kampus
                </small>

            </div>

        </div>

    </div>

    <!-- CHAT BOX -->

    <div class="chat-container">

        <!-- HEADER -->

        <div class="chat-header">

            <img src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png">

            <div>

                <h4>Campus Bot</h4>

                <small>Online</small>

            </div>

        </div>

        <!-- BODY -->

        <div class="chat-body">

            <!-- PESAN AWAL BOT -->

            <div class="chat-message bot">

                Halo 👋
                Ada yang bisa saya bantu?

            </div>

            @foreach($chat as $item)

                <!-- PESAN USER -->

                <div class="chat-message user">

    {{ $item->pertanyaan }}

</div>

@if($item->jawaban)

<div class="chat-message bot">

    {{ $item->jawaban }}

</div>

@endif

            @endforeach

        </div>

        <!-- FORM -->

        <form action="{{ route('chat.store') }}"
              method="POST"
              class="chat-form">

            @csrf

            <input type="text"
                   name="pesan"
                   placeholder="Ketik pesan..."
                   required>

            <button type="submit">

                <i class="fa-solid fa-paper-plane"></i>

            </button>

        </form>

    </div>

</div>

<style>

.chat-container{
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
    margin-top:25px;
}

.chat-header{
    padding:20px;
    border-bottom:1px solid #eee;
    display:flex;
    align-items:center;
    gap:15px;
    background:white;
}

.chat-header img{
    width:60px;
}

.chat-header h4{
    margin:0;
    font-weight:700;
}

.chat-header small{
    color:green;
    font-weight:500;
}

.chat-body{
    padding:25px;
    height:500px;
    overflow-y:auto;
    background:#f7f8fc;
    display:flex;
    flex-direction:column;
    gap:15px;
}

.chat-message{
    max-width:70%;
    padding:14px 18px;
    border-radius:18px;
    font-size:15px;
    line-height:1.5;
    word-wrap:break-word;
}

.chat-message.user{
    background:#0f2385;
    color:white;
    align-self:flex-end;
    border-bottom-right-radius:5px;
}

.chat-message.bot{
    background:white;
    border:1px solid #ddd;
    align-self:flex-start;
    border-bottom-left-radius:5px;
}

.chat-form{
    display:flex;
    border-top:1px solid #eee;
    background:white;
}

.chat-form input{
    flex:1;
    border:none;
    padding:18px;
    outline:none;
    font-size:15px;
}

.chat-form button{
    width:70px;
    border:none;
    background:#0f2385;
    color:white;
    font-size:18px;
}

.chat-form button:hover{
    background:#09195f;
}

</style>

@endsection