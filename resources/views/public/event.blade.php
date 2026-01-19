@extends('layouts.public')

@section('content')
    <div class="mb-5">
        <h3 class="fw-bold text-primary mb-1">
            🎪 Event & Pengumuman
        </h3>
        <p class="text-muted">Ikuti berbagai kegiatan seru di Litera Library</p>
    </div>

    <div class="row g-4">
        @foreach ($events as $e)
            <div class="col-md-6 col-lg-4">
                <div class="event-card">
                    <div class="event-image-wrapper">
                        <img src="{{ asset('storage/' . $e->gambar) }}" class="event-img" alt="{{ $e->judul }}">
                        <div class="event-date-badge">
                            <i class="fa-regular fa-calendar-days me-1"></i>
                            {{ \Carbon\Carbon::parse($e->tanggal_mulai)->format('d M Y') }}
                        </div>
                    </div>

                    <div class="event-body">
                        <h5 class="fw-bold text-dark mb-2">{{ $e->judul }}</h5>

                        <div class="d-flex align-items-center text-muted small mb-3">
                            <i class="fa-solid fa-location-dot me-2 text-primary"></i>
                            {{ $e->lokasi }}
                        </div>

                        <p class="text-secondary small mb-4">
                            Jangan lewatkan kesempatan untuk bergabung dalam acara ini. Klik detail untuk informasi lebih
                            lanjut.
                        </p>

                        <div class="d-grid">
                            <a href="{{ route('public.event.detail', $e->id) }}" class="btn btn-outline-primary btn-sm rounded-pill py-2">Lihat Detail Event</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <style>
        .event-card {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .event-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 15px 35px rgba(31, 38, 135, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.9);
        }

        .event-image-wrapper {
            position: relative;
            padding: 12px;
        }

        .event-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .event-date-badge {
            position: absolute;
            top: 25px;
            right: 25px;
            background: rgba(13, 110, 253, 0.85);
            backdrop-filter: blur(5px);
            color: white;
            padding: 6px 15px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .event-body {
            padding: 15px 20px 20px;
            flex-grow: 1;
        }

        .text-primary {
            color: #0d6efd !important;
        }

        /* Animasi masuk */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .col-md-6 {
            animation: fadeInUp 0.6s ease backwards;
        }
    </style>
@endsection
