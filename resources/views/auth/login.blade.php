@extends('layouts.auth')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #d9f4fa 0%, #cfe8ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-box {
            width: 90%;
            max-width: 950px;
            margin: auto;
            background: white;
            display: flex;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .left-side {
            width: 50%;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .left-side::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(43, 109, 168, 0.3), rgba(0, 0, 0, 0.5));
        }

        .right-side {
            width: 50%;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h3 {
            color: #2b6da8;
            letter-spacing: 2px;
            margin-bottom: 0;
        }

        h5 {
            color: #4f6f8f;
            font-size: 14px;
            letter-spacing: 4px;
            margin-bottom: 30px;
        }

        .form-group {
            position: relative;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e0e6ed;
            background-color: #f8fbff;
        }

        /* Posisi Ikon Mata */
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 38px;
            cursor: pointer;
            color: #a0aec0;
            transition: 0.2s;
            z-index: 10;
        }

        .toggle-password:hover {
            color: #2b6da8;
        }

        .btn-login {
            width: 100%;
            font-weight: bold;
            letter-spacing: 2px;
            padding: 12px;
            border-radius: 10px;
            background-color: #2b6da8;
            border: none;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #1a4d7a;
            transform: translateY(-2px);
        }

        .announcement-box {
            background-color: #f0f7ff;
            border-left: 4px solid #2b6da8;
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: left;
        }

        .announcement-box p {
            font-size: 12px;
            color: #4f6f8f;
            margin-bottom: 0;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .left-side {
                display: none;
            }

            .right-side {
                width: 100%;
                padding: 40px 20px;
            }
        }
    </style>

    <div class="login-box">
        <div class="left-side" style="background-image: url('/images/perpustakaan.jpg');"></div>

        <div class="right-side text-center">
            <div class="mb-3">
                <img src="/images/logo.png" width="70" alt="Logo">
            </div>

            <h3>LITERA</h3>
            <h5>PERPUSTAKAAN</h5>

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="text-start mb-3">
                    <label class="small fw-bold text-secondary mb-1">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required
                        autofocus>
                </div>

                <div class="text-start mb-4 form-group">
                    <label class="small fw-bold text-secondary mb-1">PASSWORD</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••"
                        required>
                    <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                </div>

                @error('loginError')
                    <div class="alert alert-danger py-2 mb-3" style="font-size: 13px;">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                @enderror

                <button type="submit" class="btn btn-primary btn-login shadow">LOGIN KE AKUN</button>
            </form>

            <div class="announcement-box shadow-sm">
                <div class="d-flex">
                    <i class="fas fa-info-circle text-primary me-2 mt-1"></i>
                    <p>
                        <strong>Belum menjadi anggota?</strong> Silahkan datang ke perpustakaan untuk mendapatkan
                        <b>Email</b> dan <b>Password</b> yang digunakan untuk login ke account masing-masing.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Script JavaScript untuk Toggle Password --}}
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function(e) {
            // Toggle tipe input antara password dan text
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            // Toggle ikon antara mata dan mata dicoret
            this.classList.toggle('fa-eye-slash');
        });
    </script>
@endsection
