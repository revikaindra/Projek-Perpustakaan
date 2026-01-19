<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Litera - Sistem Perpustakaan</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            overflow-x: hidden;
            width: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            background-color: #d9f4fa;
            font-family: "Poppins", sans-serif;
        }

        body.authenticated main.content {
            margin-left: 260px;
        }

        body.authenticated header,
        body.authenticated footer {
            margin-left: 260px;
        }

        /* --- SIDEBAR NEW STYLE --- */
        .sidebar {
            top: 0;
            left: 0;
            z-index: 1000;
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #e8f4ff, #cfe8ff);
            padding: 22px;
            box-shadow: 6px 0 18px rgba(0, 0, 0, 0.08);

            /* PENTING — sudut kanan dibuat lurus */
            border-radius: 20px 0 0 20px;

            position: fixed;
        }


        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            padding-bottom: 18px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.08);
        }

        .brand-icon {
            font-size: 28px;
            background: #ffffffaa;
            padding: 10px;
            border-radius: 14px;
        }

        .brand-text h1 {
            font-size: 22px;
            margin: 0;
            color: #2b6da8;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        .brand-text p {
            margin: 0;
            font-size: 11px;
            color: #4f6f8f;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 10px;
        }

        .sidebar nav a {
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 12px;
            color: #2d4d7a;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all .25s;
        }

        .sidebar nav a i {
            width: 18px;
            text-align: center;
        }

        .sidebar nav a:hover {
            background: #ffffff;
            color: #2b6da8;
            transform: translateX(4px);
        }

        .sidebar nav a.active {
            background: #ffffff;
            color: #2b6da8;
            border: 2px solid #bdd8ff;
        }


        /* --- HEADER FIX --- */
        .header {
            background-color: #ffffff;
            padding: 18px 30px;
            border-bottom: 2px solid #c7e9f3;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-title {
            font-size: 22px;
            font-weight: 700;
            color: #005f7d;
        }

        /* --- KONTEN AREA FIX --- */
        main.content {
            background: #c9eff6;
            padding: 35px 50px;
            min-width: 0;
            /* Tambahkan ini agar konten fleksibel */
            width: auto;
        }

        .dashboard-container {
            width: 100%;
            max-width: none;
            text-align: left !important;
        }


        .dashboard-title {
            font-size: 32px;
            font-weight: 700;
            color: #004f6e;
            margin-bottom: 6px;
        }

        .dashboard-sub {
            color: #005274;
            font-size: 15px;
            margin-bottom: 25px;
        }

        .card-info {
            margin-bottom: 20px;
            width: 100%;
        }


        /* --- CARD DASHBOARD FIX MODERN --- */
        .dashboard-wrapper {
            padding-left: 0;
        }

        .dashboard-title {
            font-size: 32px;
            font-weight: 700;
            color: #015f82;
            text-align: left;
        }

        .dashboard-sub {
            text-align: left;
            font-size: 15px;
            color: #3d5a6c;
            margin-top: -5px;
        }

        /* Card Dashboard Style */
        .card-info {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            border: 2px solid #c9eef7;
            transition: 0.3s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        .card-info:hover {
            transform: translateY(-4px);
            border-color: #8dd4e7;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }

        .card-info .icon {
            font-size: 36px;
            margin-bottom: 10px;
            color: #004e6c;
            /* lebih kontras */
        }

        .card-info h5 {
            color: #005f78;
            font-size: 15px;
            margin-bottom: 4px;
        }

        .card-info strong {
            font-size: 20px;
            color: #003a52;
        }

        /* Tombol tambah */
        .btn-primary-custom {
            background: #2F80ED;
            color: #fff;
            border-radius: 999px;
            padding: 10px 22px;
            font-weight: 600;
            border: none;
        }

        .btn-primary-custom:hover {
            background: #256BD6;
        }

        /* Badge buku */
        .badge-buku {
            background: #EAF2FF;
            color: #2F80ED;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
        }

        /* Status dipinjam */
        .status-dipinjam {
            background: #D6E4FF;
            color: #2F80ED;
            padding: 6px 14px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13px;
        }

        /* LAPORAN */
        .laporan-card {
            text-decoration: none;
        }

        .laporan-box {
            border-radius: 18px;
            border: 1px solid #e6f6fa;
            transition: 0.3s ease;
            background: #ffffff;
        }

        .laporan-box:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        /* Icon */
        .laporan-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: auto;
        }

        /* Soft colors */
        .bg-primary-soft {
            background: #e6f4ff;
            color: #0d6efd;
        }

        .bg-success-soft {
            background: #e8f8f1;
            color: #198754;
        }

        .bg-warning-soft {
            background: #fff6e5;
            color: #fd7e14;
        }




        /* --- FOOTER FIX --- */
        /* --- FOOTER FIX --- */
        footer {
            width: 100%;
            background: #ffffff !important;
            border-top: 2px solid #c7e9f3;
            color: #4C8AB8;
            padding: 15px;
            text-align: center;
            margin-top: auto !important;
            font-size: 0.875rem;
            /* Pastikan footer tidak meluber keluar */
            box-sizing: border-box;
        }
    </style>
</head>

<body class="{{ auth()->check() ? 'authenticated' : '' }}">
    <div class="d-flex min-vh-100">

        @auth
            @include('layouts.sidebar')
        @endauth

        <div class="flex-grow-1 d-flex flex-column">

            @include('layouts.header')

            <main class="content flex-grow-1">
                @yield('content')
            </main>

            @auth
                @include('layouts.footer')
            @endauth

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
    @yield('scripts')


</body>

</html>
