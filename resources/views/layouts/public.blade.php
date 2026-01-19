<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Litera Library</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            /* Susunan vertikal */
            background: linear-gradient(135deg, #f0f9fb 0%, #e6f7f9 50%, #d1f1f5 100%);
            background-attachment: fixed;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2c3e50;
        }

        .main-wrapper {
            flex: 1 0 auto;
        }

        .container {
            max-width: 1100px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin: 0 auto;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
            position: sticky;
            top: 0;
            z-index: 1050;
            padding: 0.8rem 0;
        }

        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-link {
            color: #4a5568 !important;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .footer-litera {
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            border-top: 1px solid rgba(255, 255, 255, 0.4);
            padding: 10px 0;
            width: 100%;
        }

        .footer-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .footer-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .location-title {
            margin: 0;
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .location-detail {
            margin: 0;
            font-size: 12px;
            color: #2b6da8;
            font-weight: 600;
        }

        .footer-copyright p {
            margin: 0;
            font-size: 12px;
            color: #64748b;
        }

        .footer-social-minimal {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .footer-social-minimal a {
            width: 35px;
            height: 35px;
            background: #ffffff;
            color: #2b6da8;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            border: 1px solid #bdd8ff;
            transition: 0.3s;
        }

        @media (max-width: 768px) {
            .footer-wrapper {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .footer-info {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" width="32" height="32"
                        class="me-2 shadow-sm rounded-circle" alt="Logo">
                    <span class="fw-bold fs-6 text-primary">Litera <span class="text-dark">Library</span></span>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon" style="width: 1rem;"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center gap-1 mt-3 mt-lg-0">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link px-3 fw-semibold">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('public.event') }}" class="nav-link px-3 fw-semibold">Event</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a href="/login" class="btn btn-primary btn-sm px-4 shadow-sm"
                                style="border-radius: 8px; font-weight: 600;">Login</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container mt-5">
            @yield('content')
        </div>
    </div>
    <footer class="footer-litera">
        <div class="container">
            <div class="footer-wrapper">
                <div class="footer-info">
                    <div class="footer-logo">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="footer-text">
                        <p class="location-title">Lokasi Perpustakaan</p>
                        <p class="location-detail">Jl. Majapahit No. 45, Kota Mojokerto</p>
                    </div>
                </div>

                <div class="footer-copyright d-none d-md-block">
                    <p>&copy; {{ date('Y') }} <strong>LITERA</strong>. All Rights Reserved.</p>
                </div>

                <div class="footer-social-minimal">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>

</html>
