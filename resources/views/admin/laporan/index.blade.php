@extends('layouts.app')

@section('content')
    <div class="dashboard-container p-4">

        <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-in">
            <div>
                <h2 class="dashboard-title fw-black mb-1">
                    <i class="fas fa-file-invoice text-primary me-2"></i>Pusat Laporan
                </h2>
                <p class="dashboard-sub">Analisis dan unduh data transaksi perpustakaan secara real-time.</p>
            </div>
            <div class="d-none d-md-block">
                
            </div>
        </div>

        <div class="row g-4 justify-content-center">

            {{-- LAPORAN PEMINJAMAN --}}
            <div class="col-md-4 animate-slide-up" style="animation-delay: 0.1s;">
                <a href="{{ route('laporan.peminjaman') }}" class="laporan-card text-decoration-none">
                    <div class="card laporan-box border-0 shadow-sm h-100 position-relative overflow-hidden">
                        <div class="card-body p-4 text-center">
                            <div class="laporan-icon bg-primary-soft mx-auto mb-4">
                                <i class="fas fa-exchange-alt"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-2">Peminjaman</h4>
                            <p class="text-muted small px-3">Pantau sirkulasi buku yang sedang dipinjam oleh anggota saat
                                ini.</p>
                            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="text-primary small fw-bold">Buka Laporan</span>
                                <i class="fas fa-arrow-right text-primary small"></i>
                            </div>
                        </div>
                        {{-- Decorative Circle --}}
                        <div class="deco-circle bg-primary opacity-05"></div>
                    </div>
                </a>
            </div>

            {{-- LAPORAN PENGEMBALIAN --}}
            <div class="col-md-4 animate-slide-up" style="animation-delay: 0.2s;">
                <a href="{{ route('laporan.pengembalian') }}" class="laporan-card text-decoration-none">
                    <div class="card laporan-box border-0 shadow-sm h-100 position-relative overflow-hidden">
                        <div class="card-body p-4 text-center">
                            <div class="laporan-icon bg-success-soft mx-auto mb-4">
                                <i class="fas fa-undo-alt"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-2">Pengembalian</h4>
                            <p class="text-muted small px-3">Lihat riwayat penyelesaian pinjaman dan ketepatan waktu
                                anggota.</p>
                            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="text-success small fw-bold">Buka Laporan</span>
                                <i class="fas fa-arrow-right text-success small"></i>
                            </div>
                        </div>
                        <div class="deco-circle bg-success opacity-05"></div>
                    </div>
                </a>
            </div>

            {{-- REKAP --}}
            <div class="col-md-4 animate-slide-up" style="animation-delay: 0.3s;">
                <a href="{{ route('laporan.rekap') }}" class="laporan-card text-decoration-none">
                    <div class="card laporan-box border-0 shadow-sm h-100 position-relative overflow-hidden">
                        <div class="card-body p-4 text-center">
                            <div class="laporan-icon bg-warning-soft mx-auto mb-4">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-2">Rekapitulasi</h4>
                            <p class="text-muted small px-3">Ringkasan total transaksi, denda terkumpul, dan statistik
                                bulanan.</p>
                            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="text-warning small fw-bold">Buka Laporan</span>
                                <i class="fas fa-arrow-right text-warning small"></i>
                            </div>
                        </div>
                        <div class="deco-circle bg-warning opacity-05"></div>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <style>
        /* Upgrade Laporan Box */
        .laporan-box {
            border-radius: 24px !important;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            background: #ffffff;
        }

        .laporan-card:hover .laporan-box {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08) !important;
        }

        .laporan-card:hover .laporan-icon {
            transform: scale(1.1) rotate(5deg);
        }

        /* Icon Styling */
        .laporan-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            transition: all 0.3s ease;
        }

        /* Soft Backgrounds */
        .bg-primary-soft {
            background-color: #eef6ff;
            color: #3b82f6;
        }

        .bg-success-soft {
            background-color: #ecfdf5;
            color: #10b981;
        }

        .bg-warning-soft {
            background-color: #fffbeb;
            color: #f59e0b;
        }

        /* Decorative element */
        .deco-circle {
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            bottom: -20px;
            right: -20px;
        }

        .opacity-05 {
            opacity: 0.05;
        }

        /* Animations */
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        .animate-slide-up {
            opacity: 0;
            animation: slideUp 0.6s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fw-black {
            font-weight: 900;
        }
    </style>
@endsection
