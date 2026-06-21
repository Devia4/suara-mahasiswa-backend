@php
use Illuminate\Support\Facades\Auth;
@endphp

@extends('layouts.app')

@section('content')

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-left">

            <i class="fa-solid fa-bars"></i>

            <div>

                <h5 class="mb-0">
                    Buat Laporan
                </h5>

                <small>
                    Laporkan keluhan atau masalah yang terjadi
                </small>

            </div>

        </div>

        <div class="topbar-right">

            <div class="notification">

                <i class="fa-regular fa-bell"></i>

                <span></span>

            </div>

            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                 width="50"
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

    <!-- CONTENT -->

    <div class="row">

        <!-- FORM -->

        <div class="col-lg-8">

            <div class="custom-card">

                <h5 class="mb-1">
                    Buat Laporan Baru
                </h5>

                <small class="text-muted">
                    Laporkan keluhan atau masalah yang terjadi
                </small>

                <form class="mt-4"
                      action="{{ route('laporan.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- KATEGORI -->

                    <div class="mb-3">

                        <label class="form-label">
                            Kategori Laporan
                        </label>

                        <select class="form-select"
                                name="kategori"
                                required>

                            <option value="">
                                Pilih kategori
                            </option>

                            <option value="Fasilitas">
                                Fasilitas
                            </option>

                            <option value="Akademik">
                                Akademik
                            </option>

                            <option value="Keamanan">
                                Keamanan
                            </option>

                            <option value="Jaringan">
                                Jaringan
                            </option>

                        </select>

                    </div>

                    <!-- JUDUL -->

                    <div class="mb-3">

                        <label class="form-label">
                            Judul Laporan
                        </label>

                        <input type="text"
                               class="form-control"
                               name="judul"
                               placeholder="Masukkan judul laporan"
                               required>

                    </div>

                    <!-- DESKRIPSI -->

                    <div class="mb-3">

                        <label class="form-label">
                            Deskripsi Laporan
                        </label>

                        <textarea class="form-control"
                                  rows="5"
                                  name="deskripsi"
                                  placeholder="Jelaskan keluhan atau masalah secara detail"
                                  required></textarea>

                    </div>

<!-- FOTO -->
<div class="mb-4">
    <label class="form-label fw-bold">
        Foto Kejadian
    </label>

    <video
        id="camera"
        width="100%"
        autoplay
        playsinline
        style="
            height:300px;
            object-fit:cover;
            border-radius:10px;
            border:1px solid #ddd;">
    </video>

    <button
        type="button"
        id="btnFoto"
        class="btn btn-primary mt-2">

        📷 Ambil Foto

    </button>
    <img
    id="previewFoto"
    style="
        display:none;
        width:100%;
        margin-top:10px;
        border-radius:10px;
        border:1px solid #ddd;">
        
    <canvas
        id="canvas"
        style="display:none;">
    </canvas>

    <input
        type="hidden"
        name="foto_base64"
        id="foto_base64">

</div>

<!-- LOKASI -->
<div class="mb-4">

    <label class="form-label fw-bold">
        Lokasi Kejadian
    </label>

    <div
        id="map"
        style="
            height:300px;
            border-radius:10px;">
    </div>

    <input
        type="hidden"
        name="latitude"
        id="latitude">

    <input
        type="hidden"
        name="longitude"
        id="longitude">

    <input
        type="text"
        class="form-control mt-2"
        name="lokasi"
        id="lokasi"
        readonly>

</div>

<button
    type="submit"
    class="btn btn-primary w-100">

    Kirim Laporan

</button>

</form>
<div class="custom-card">

    <h5 class="mb-3">
        Preview Laporan
    </h5>

    <p>Foto dan lokasi akan otomatis terdeteksi.</p>

</div>
<script>
const video = document.getElementById('camera');

navigator.mediaDevices.getUserMedia({
    video:{
        facingMode:"environment"
    }
})
.then(stream=>{
    video.srcObject = stream;
})
.catch(err=>{
    console.log(err);
});
</script>

<script>
document
.getElementById('btnFoto')
.addEventListener('click',function(){

    let canvas =
    document.getElementById('canvas');

    canvas.width =
    video.videoWidth;

    canvas.height =
    video.videoHeight;

    let ctx =
    canvas.getContext('2d');

    ctx.drawImage(
        video,
        0,
        0
    );

    let image =
    canvas.toDataURL('image/jpeg');

    document
    .getElementById('foto_base64')
    .value = image;

    let preview =
    document.getElementById('previewFoto');

    preview.src = image;
    preview.style.display = 'block';

    alert('Foto berhasil diambil');
});
</script>

<script>
var map = L.map('map');

navigator.geolocation.getCurrentPosition(
function(position){

    let lat =
    position.coords.latitude;

    let lng =
    position.coords.longitude;

    map.setView([lat,lng],18);

    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png'
    ).addTo(map);

    let marker =
    L.marker(
        [lat,lng],
        {draggable:true}
    ).addTo(map);

    document
    .getElementById('latitude')
    .value = lat;

    document
    .getElementById('longitude')
    .value = lng;

    document
    .getElementById('lokasi')
    .value =
    'https://maps.google.com/?q='
    + lat + ',' + lng;

    marker.on(
        'dragend',
        function(){

            let pos =
            marker.getLatLng();

            document
            .getElementById('latitude')
            .value = pos.lat;

            document
            .getElementById('longitude')
            .value = pos.lng;

            document
            .getElementById('lokasi')
            .value =
            'https://maps.google.com/?q='
            + pos.lat + ',' + pos.lng;
        }
    );
});
</script>
@endsection
