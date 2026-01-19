@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        {{-- Header Section --}}
        <div class="mb-5">
            <h2 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">Selamat Datang Admin Litera! 👋</h2>
            <p class="text-muted">Pantau statistik dan aktivitas perpustakaan Anda dalam satu dasbor.</p>
        </div>

        {{-- Stats Grid --}}
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="stats-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-primary-soft text-primary">
                            <i class="fas fa-book"></i>
                        </div>
                        <span class="badge rounded-pill bg-primary-soft text-primary small border-0">Koleksi</span>
                    </div>
                    <h6 class="text-muted mb-1 fw-semibold small text-uppercase">Total Buku</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalBuku) }}</h2>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stats-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-success-soft text-success">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="badge rounded-pill bg-success-soft text-success small border-0">Aktif</span>
                    </div>
                    <h6 class="text-muted mb-1 fw-semibold small text-uppercase">Total Anggota</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($totalAnggota) }}</h2>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stats-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-warning-soft text-warning">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <span class="badge rounded-pill bg-warning-soft text-warning small border-0">Sirkulasi</span>
                    </div>
                    <h6 class="text-muted mb-1 fw-semibold small text-uppercase">Buku Dipinjam</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($bukuDipinjam) }}</h2>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stats-card p-4 h-100 card-highlight">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-info-soft text-info">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        @if ($eventAktif > 0)
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge rounded-pill bg-info-soft text-info small border-0">Live</span>
                                <span class="pulse-indicator"></span>
                            </div>
                        @else
                            <span class="badge rounded-pill bg-info-soft text-info small border-0">Agenda</span>
                        @endif
                    </div>
                    <h6 class="text-muted mb-1 fw-semibold small text-uppercase">Event Mendatang</h6>
                    <h2 class="fw-bold mb-0 text-info">{{ $eventAktif }}</h2>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Stats Card Glassmorphism */
        .stats-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        }

        .stats-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 15px 35px rgba(13, 110, 253, 0.1);
        }

        /* Penyeimbang Tinggi */
        .h-100 {
            height: 100%;
        }

        .card-highlight {
            border: 1px solid rgba(13, 202, 240, 0.3);
            background: rgba(240, 253, 255, 0.6);
        }

        .icon-shape {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.25rem;
        }

        /* Soft Colors */
        .bg-primary-soft {
            background: rgba(13, 110, 253, 0.1);
        }

        .bg-success-soft {
            background: rgba(25, 135, 84, 0.1);
        }

        .bg-warning-soft {
            background: rgba(255, 193, 7, 0.1);
        }

        .bg-info-soft {
            background: rgba(13, 202, 240, 0.1);
        }

        /* Pulse Indicator */
        .pulse-indicator {
            width: 8px;
            height: 8px;
            background: #0dcaf0;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(13, 202, 240, 0.7);
            }

            70% {
                box-shadow: 0 0 0 8px rgba(13, 202, 240, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(13, 202, 240, 0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection
