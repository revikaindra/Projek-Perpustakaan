@extends('layouts.public')

@section('content')
    <div class="container py-4">
        <a href="{{ route('public.event') }}" class="text-decoration-none text-primary fw-600 mb-4 d-inline-block">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Daftar Event
        </a>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="glass-container p-3 animate-fade-in">
                    <img src="{{ asset('storage/' . $event->gambar) }}" class="img-fluid rounded-4 shadow-sm"
                        alt="{{ $event->judul }}">
                </div>
            </div>

            <div class="col-lg-7">
                <div class="glass-container p-4 p-md-5 h-100 animate-slide-up">
                    <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">
                        <i class="fa-solid fa-calendar-check me-2"></i> Pengumuman Event
                    </span>

                    <h1 class="fw-bold text-dark mb-4">{{ $event->judul }}</h1>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="d-flex flex-column gap-3">
                                <div
                                    class="d-flex align-items-center p-3 rounded-4 bg-white shadow-sm border-start border-primary border-4">
                                    <div class="icon-circle me-3">
                                        <i class="fa-solid fa-calendar-day text-primary"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Tanggal Pelaksanaan</small>
                                        <span
                                            class="fw-bold text-dark">{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}</span>
                                    </div>
                                </div>

                                <div
                                    class="d-flex align-items-center p-3 rounded-4 bg-white shadow-sm border-start border-primary border-4">
                                    <div class="icon-circle me-3">
                                        <i class="fa-solid fa-clock text-primary"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Waktu Acara</small>
                                        <span class="fw-bold text-dark">{{ $event->waktu ?? '--:-- WIB' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div
                                class="d-flex align-items-start p-3 h-100 rounded-4 bg-white shadow-sm border-start border-primary border-4">
                                <div class="icon-circle me-3">
                                    <i class="fa-solid fa-location-dot text-primary"></i>
                                </div>
                                <div style="word-break: break-word;">
                                    <small class="text-muted d-block">Lokasi Tempat</small>
                                    <span class="fw-bold text-dark">{{ $event->lokasi }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="description-section">
                        <h5 class="fw-bold mb-3">Tentang Acara</h5>

                        <p class="text-secondary leading-relaxed" style="white-space: pre-line; text-align: justify;">
                            @if ($event->deskripsi)
                                {{ $event->deskripsi }}
                            @else
                                <span class="text-muted italic">
                                    Belum ada deskripsi lengkap untuk acara ini. Silakan hubungi petugas perpustakaan untuk
                                    informasi lebih lanjut mengenai detail kegiatan, persyaratan peserta, dan agenda acara.
                                </span>
                            @endif
                        </p>
                    </div>

                    <hr class="my-4 opacity-25">

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="text-muted small">
                            <i class="fa-solid fa-circle-info me-1"></i> Datang tepat waktu ya!
                        </div>
                        <div class="share-buttons">
                            <span class="small text-muted me-2">Bagikan:</span>
                            <a href="#" class="btn btn-light btn-sm rounded-circle shadow-sm"><i
                                    class="fa-brands fa-whatsapp text-success"></i></a>
                            <a href="#" class="btn btn-light btn-sm rounded-circle shadow-sm"><i
                                    class="fa-brands fa-facebook text-primary"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* CSS Khusus Detail Event Liquid Glass */
        .glass-container {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .bg-primary-soft {
            background-color: rgba(13, 110, 253, 0.1);
        }

        .icon-circle {
            width: 45px;
            height: 45px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
        }

        .leading-relaxed {
            line-height: 1.8;
        }

        /* Animasi */
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 0.6s ease-out;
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
    </style>
@endsection
