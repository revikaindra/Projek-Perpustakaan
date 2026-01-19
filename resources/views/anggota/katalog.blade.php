@extends('layouts.app')

@section('content')
    <div class="dashboard-container">
        {{-- Hero/Title Section --}}
        <div class="text-center py-4 mb-5 animate-slide-down">
            <h2 class="fw-bold text-dark mb-2 display-6" style="letter-spacing: -1.5px;">
                <span class="text-primary">Katalog</span> Buku
            </h2>
            {{-- Bar Pencarian --}}
            <form action="{{ route('anggota.katalog') }}" method="GET" class="d-flex justify-content-center mt-4">
                <div class="search-container col-md-8 col-lg-6">
                    <div class="input-group shadow-sm rounded-pill bg-white p-2 border">
                        <span class="input-group-text border-0 bg-transparent ps-3">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 bg-transparent py-2 shadow-none"
                            placeholder="Cari judul buku atau kategori..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Cari</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Alert Tips --}}
        <div class="alert alert-info border-0 shadow-sm rounded-4 d-flex align-items-center mb-4 animate-fade-in"
            style="background: rgba(13, 110, 253, 0.08);">
            <i class="fas fa-info-circle text-primary fs-4 me-3"></i>
            <div>
                <span class="fw-bold text-dark d-block" style="font-size: 0.9rem;">Tips Pencarian</span>
                <small class="text-muted">Gunakan kata kunci judul atau kategori untuk hasil lebih akurat. Buku yang Anda
                    cari mungkin berada di halaman selanjutnya.</small>
            </div>
        </div>

        {{-- Daftar Buku --}}
        <div class="row g-4">
            @forelse($buku as $b)
                <div class="col-6 col-md-4 col-lg-3 animate-fade-in">
                    <div class="book-card h-100 shadow-sm border-0 d-flex flex-column bg-white overflow-hidden">
                        {{-- Cover: Bersih dengan Efek Zoom --}}
                        <div class="book-image-wrapper p-2">
                            <div class="overflow-hidden rounded-4 shadow-sm">
                                @if ($b->cover)
                                    <img src="{{ asset('storage/' . $b->cover) }}" class="img-fluid book-img"
                                        alt="{{ $b->judul }}">
                                @else
                                    <div class="book-img bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-book fa-3x text-muted opacity-25"></i>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-3 pt-0 flex-grow-1 d-flex flex-column justify-content-between">
                            <div class="mb-3">
                                <span class="badge bg-light text-primary rounded-pill px-2 mb-2 border"
                                    style="font-size: 0.65rem;">
                                    {{ $b->kategori->nama_kategori ?? 'Umum' }}
                                </span>

                                <h6 class="fw-bold text-dark text-truncate-2 mb-1" title="{{ $b->judul }}">
                                    {{ $b->judul }}
                                </h6>

                                <p class="text-muted small mb-2">Tersedia: <span
                                        class="text-dark fw-bold">{{ $b->stok }} eks</span></p>

                                {{-- Statistik Rating --}}
                                @php
                                    $avgRating = $b->ratings->avg('skor') ?? 0;
                                    $fullStars = floor($avgRating);
                                    $totalRating = $b->ratings_count ?? $b->ratings->count();
                                @endphp
                                <div class="d-flex align-items-center">
                                    <div class="text-warning me-1" style="font-size: 0.7rem;">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $fullStars ? 'fas' : 'far' }} fa-star"></i>
                                        @endfor
                                    </div>
                                    <span class="text-muted fw-bold" style="font-size: 0.65rem;">
                                        {{ number_format($avgRating, 1) }}
                                        <span class="fw-normal">({{ $totalRating }} ulasan)</span>
                                    </span>
                                </div>
                            </div>

                            <a href="{{ route('public.buku.detail', $b->id_buku) }}"
                                class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold mt-auto">
                                Detail Buku
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-search fa-3x text-muted opacity-25 mb-3"></i>
                    <h5 class="fw-bold text-dark">Buku Tidak Ditemukan</h5>
                    <p class="text-muted">Coba gunakan kata kunci lain atau kembali ke katalog utama.</p>
                    <a href="{{ route('anggota.katalog') }}" class="btn btn-primary rounded-pill px-4 btn-sm">Reset
                        Pencarian</a>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $buku->appends(request()->input())->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <style>
        /* Kontrol Baris Judul */
        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-size: 0.85rem;
            line-height: 1.4;
            height: 2.8em;
        }

        /* Kartu Buku */
        .book-card {
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08) !important;
        }

        /* Gambar & Animasi */
        .book-img {
            height: 220px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.6s ease, filter 0.6s ease;
        }

        .book-card:hover .book-img {
            transform: scale(1.1);
            filter: brightness(0.9);
        }

        /* Animasi Masuk */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-slide-down {
            animation: slideDown 0.7s ease-out;
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        .pagination .page-link {
            border-radius: 10px;
            margin: 0 3px;
            border: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
    </style>
@endsection
