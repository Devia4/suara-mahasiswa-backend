<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Suara Mahasiswa</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Poppins,sans-serif;
        }

        body{
            background:#eef1f8;
        }

        .auth-wrapper{
            display:flex;
            min-height:100vh;
        }

        /* LEFT */

        .auth-left{
            width:40%;
            background:#0f2385;
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .auth-left img{
            width:180px;
            height:auto;
            object-fit:contain;
            margin-bottom:20px;
        }

        .auth-left h1{
            font-size:42px;
            margin-bottom:10px;
        }

        .auth-left p{
            font-size:18px;
            text-align:center;
        }

        /* RIGHT */

        .auth-right{
            width:60%;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .auth-card{
            width:100%;
            max-width:450px;
            background:white;
            padding:40px;
            border-radius:25px;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
        }

        .auth-card h2{
            font-size:30px;
            color:#0f2385;
            margin-bottom:8px;
        }

        .auth-card p{
            color:#666;
            margin-bottom:30px;
        }

        .form-group{
            margin-bottom:18px;
        }

        .form-group label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
        }

        .form-control{
            width:100%;
            padding:14px 16px;
            border:1px solid #dcdcdc;
            border-radius:12px;
            outline:none;
            font-size:15px;
        }

        .btn-register{
            width:100%;
            border:none;
            background:#0f2385;
            color:white;
            padding:14px;
            border-radius:12px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            margin-top:10px;
        }

        .bottom-text{
            text-align:center;
            margin-top:20px;
        }

        .bottom-text a{
            color:#0f2385;
            font-weight:600;
            text-decoration:none;
        }

        .error-text{
            color:red;
            font-size:14px;
            margin-top:5px;
        }

        @media(max-width:768px){

            .auth-wrapper{
                flex-direction:column;
            }

            .auth-left,
            .auth-right{
                width:100%;
            }

        }

    </style>

</head>
<body>

<div class="auth-wrapper">

    <!-- LEFT -->

    <div class="auth-left">

        <img src="{{ asset('assets/images/logo.png') }}"
     alt="Logo Suara Mahasiswa">

        <h1>SUARA MAHASISWA</h1>

        <p>
            Bergabung sekarang dan sampaikan aspirasi terbaikmu
        </p>

    </div>

    <!-- RIGHT -->

    <div class="auth-right">

        <div class="auth-card">

            <h2>Buat Akun Baru</h2>

            <p>Lengkapi data diri untuk membuat akun</p>

            <form method="POST"
                  action="{{ route('register') }}">

                @csrf

                <!-- NAMA -->

                <div class="form-group">

                    <label>Nama Lengkap</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           required>

                    @error('name')

                        <div class="error-text">
                            {{ $message }}
                        </div>

                    @enderror

                </div>
                <!-- NIM -->

                <div class="form-group">

                    <label>NIM</label>

                    <input type="text"
                        name="nim"
                        class="form-control"
                        value="{{ old('nim') }}"
                        required>

                    @error('nim')

                        <div class="error-text">
                            {{ $message }}
                        </div>

                    @enderror

                </div>
                
                <!-- EMAIL -->

                <div class="form-group">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           required>

                    @error('email')

                        <div class="error-text">
                            {{ $message }}
                        </div>

                    @enderror

                </div>



                <!-- PASSWORD -->

                <div class="form-group">

                    <label>Password</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>

                    @error('password')

                        <div class="error-text">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

                <!-- KONFIRMASI PASSWORD -->

                <div class="form-group">

                    <label>Konfirmasi Password</label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>

                </div>

                <!-- BUTTON -->

                <button type="submit"
                        class="btn-register">

                    Register

                </button>

            </form>

            <div class="bottom-text">

                Sudah punya akun?

                <a href="{{ route('login') }}">

                    Login

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
