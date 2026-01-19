@extends(auth()->check() && auth()->user()->role == 'anggota' ? 'layouts.app' : 'layouts.public')

@section('content')
    {{-- Tombol Kembali --}}
    <div class="mb-4">
        @auth
            @if (auth()->user()->role == 'anggota')
                <a href="{{ route('anggota.katalog') }}" class="text-decoration-none text-primary fw-bold">
                    <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Katalog
                </a>
            @else
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-primary fw-bold">
                    <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Dashboard
                </a>
            @endif
        @else
            <a href="{{ route('home') }}" class="text-decoration-none text-primary fw-bold">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        @endauth
    </div>

    <div class="row g-5">
        {{-- KOLOM KIRI: COVER --}}
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px; z-index: 10;">
                <div class="glass-card p-3 animate-slide-up">
                    <img src="{{ $buku->cover ? asset('storage/' . $buku->cover) : asset('img/default.png') }}"
                        class="img-fluid rounded-4 shadow-lg w-100" style="max-height: 500px; object-fit: cover;"
                        alt="{{ $buku->judul }}">
                </div>

                <div class="mt-4 text-center">
                    @if ($buku->stok > 0)
                        <span class="badge bg-success-soft text-success px-4 py-2 rounded-pill fs-6">
                            <i class="fa-solid fa-check-circle me-2"></i> Tersedia ({{ $buku->stok }} Buku)
                        </span>
                    @else
                        <span class="badge bg-danger-soft text-danger px-4 py-2 rounded-pill fs-6">
                            <i class="fa-solid fa-times-circle me-2"></i> Sedang Dipinjam Semua
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: INFO & RATING --}}
        <div class="col-lg-8">
            <div class="glass-card p-4 p-md-5 animate-slide-up" style="animation-delay: 0.2s;">
                <div class="mb-2">
                    <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">
                        {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                    </span>
                </div>

                <h1 class="fw-bold text-dark display-6 mb-2">{{ $buku->judul }}</h1>
                <h5 class="text-muted mb-4">Karya {{ $buku->penulis }}</h5>

                <hr class="my-4 opacity-25">

                {{-- Row Info Tambahan --}}
                <div class="row g-4 mb-5">
                    <div class="col-6 col-md-4">
                        <div class="info-item">
                            <small class="text-muted d-block mb-1">Tahun Terbit</small>
                            <span class="fw-bold fs-5 text-dark">{{ $buku->tahun_terbit }}</span>
                        </div>
                    </div>
                </div>

                {{-- Sinopsis --}}
                <div class="synopsis-section mb-5">
                    <h5 class="fw-bold mb-3 border-start border-primary border-4 ps-3">Sinopsis Buku</h5>
                    <div class="text-secondary leading-relaxed fs-5">
                        {!! nl2br(e($buku->sinopsis)) !!}
                    </div>
                </div>

                {{-- Rating Section --}}
                <div class="rating-section mt-5 pt-4 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 border-start border-warning border-4 ps-3">Ulasan Pembaca</h5>
                        <div class="d-flex align-items-center">
                            <div class="text-warning fs-4 me-2">
                                @php
                                    $avgRating = $buku->ratings->avg('skor') ?? 0;
                                    $fullStars = floor($avgRating);
                                @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $fullStars ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                @endfor
                            </div>
                            <span class="fw-bold fs-5">({{ number_format($avgRating, 1) }})</span>
                        </div>
                    </div>

                    <div class="row g-4">
                        @forelse ($buku->ratings as $rating)
                            <div class="col-12">
                                <div class="p-3 rounded-4 bg-white bg-opacity-50 shadow-sm border border-white">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                                style="width: 40px; height: 40px; font-weight: bold;">
                                                {{ strtoupper(substr($rating->anggota->nama ?? 'A', 0, 1)) }}
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0">{{ $rating->anggota->nama ?? 'Anonim' }}</h6>
                                                <small
                                                    class="text-muted">{{ $rating->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                        <div class="text-warning small">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i
                                                    class="{{ $i <= $rating->skor ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-secondary mb-0 italic" style="font-size: 0.95rem;">
                                        "{{ $rating->ulasan ?? 'Memberikan rating tanpa ulasan.' }}"
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <p class="text-muted italic">Belum ada ulasan untuk buku ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Tips Section --}}
                <div class="mt-5 p-4 rounded-4 bg-light border-0 d-flex align-items-center">
                    <div class="me-3 fs-3 text-warning">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <div class="small text-muted">
                        Ingin meminjam buku ini? Silakan kunjungi meja layanan perpustakaan kami.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
        }

        .bg-primary-soft {
            background-color: rgba(13, 110, 253, 0.1);
        }

        .bg-success-soft {
            background-color: rgba(25, 135, 84, 0.1);
        }

        .bg-danger-soft {
            background-color: rgba(220, 53, 69, 0.1);
        }

        .leading-relaxed {
            line-height: 1.8;
            text-align: justify;
        }

        .animate-slide-up {
            animation: slideUp 0.6s ease-out backwards;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection
