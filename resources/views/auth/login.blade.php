<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    
    <title>Login - Suara Mahasiswa</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
            width:50%;
            background:#0f2385;
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .auth-left img{
            max-width:180px;
            max-height:180px;
            object-fit:contain;
            margin-bottom:20px;
        }

        .auth-left h1{
            font-size:48px;
            margin-bottom:10px;
        }

        .auth-left p{
            font-size:20px;
            opacity:.9;
        }

        /* RIGHT */

        .auth-right{
            width:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .auth-card{
            width:100%;
            max-width:420px;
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
            margin-bottom:20px;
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

        .form-control:focus{
            border-color:#0f2385;
        }

        .btn-login{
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

        .btn-login:hover{
            background:#09175e;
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

        @media(max-width:768px){

            .auth-wrapper{
                flex-direction:column;
            }

            .auth-left,
            .auth-right{
                width:100%;
            }

            .auth-left{
                padding:50px 20px;
            }

            .auth-left h1{
                font-size:34px;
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

        <p>Aduan & Aspirasi Kampus</p>

    </div>

    <!-- RIGHT -->

    <div class="auth-right">

        <div class="auth-card">

            <h2>Selamat Datang 👋</h2>

            <p>Silahkan login untuk melanjutkan</p>

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="form-group">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>

                </div>

                <button type="submit" class="btn-login">

                    Login

                </button>

            </form>

            <div class="bottom-text">

                Belum punya akun?
                <a href="{{ route('register') }}">
                    Register
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>