@extends('layouts.app')

@section('content')

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-left">

            <i class="fa-solid fa-bullhorn"></i>

            <div>

                <h5>
                    Pengumuman Kampus
                </h5>

                <small>
                    Informasi terbaru dan resmi kampus
                </small>

            </div>

        </div>

    </div>

    <!-- LIST PENGUMUMAN -->

    <div class="announcement-wrapper">

        @forelse($pengumuman as $item)

        <div class="announcement-modern-card">

            <!-- IMAGE -->

            <div class="announcement-modern-image">

                <img src="https://picsum.photos/300/200?random={{ $item->id }}">

            </div>

            <!-- CONTENT -->

            <div class="announcement-modern-content">

                <div class="announcement-top">

                    <span class="announcement-badge">

                        {{ $item->kategori }}

                    </span>

                    <small>

                        {{ $item->created_at->format('d M Y') }}

                    </small>

                </div>

                <h3>

                    {{ $item->judul }}

                </h3>

                <p>

                    {{ $item->isi }}

                </p>

            </div>

        </div>

        @empty

        <div class="alert alert-warning">

            Belum ada pengumuman.

        </div>

        @endforelse

    </div>

</div>

<!-- STYLE -->

<style>

.announcement-wrapper{
    display:flex;
    flex-direction:column;
    gap:25px;
    margin-top:30px;
}

.announcement-modern-card{
    background:white;
    border-radius:25px;
    overflow:hidden;
    display:flex;
    gap:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
    transition:.3s;
}

.announcement-modern-card:hover{
    transform:translateY(-5px);
}

.announcement-modern-image{
    width:320px;
    min-width:320px;
    height:220px;
    overflow:hidden;
}

.announcement-modern-image img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.announcement-modern-content{
    padding:25px 25px 25px 0;
    flex:1;
}

.announcement-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.announcement-badge{
    background:#0f2385;
    color:white;
    padding:7px 16px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
}

.announcement-modern-content h3{
    font-size:34px;
    color:#0f2385;
    margin-bottom:15px;
    font-weight:700;
}

.announcement-modern-content p{
    color:#555;
    line-height:1.8;
    font-size:16px;
}

@media(max-width:768px){

    .announcement-modern-card{
        flex-direction:column;
    }

    .announcement-modern-image{
        width:100%;
        min-width:100%;
        height:220px;
    }

    .announcement-modern-content{
        padding:20px;
    }

    .announcement-modern-content h3{
        font-size:24px;
    }

}

</style>

@endsection
