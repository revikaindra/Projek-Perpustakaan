@extends('layouts.public')

@section('content')
    <div class="text-center py-5 mb-5 animate-slide-down">
        <h1 class="fw-bold text-dark mb-2 display-6" style="letter-spacing: -1.5px;">
            Selamat Datang di <span class="text-primary">Litera Library</span>
        </h1>
        <p class="text-muted mx-auto fs-6" style="max-width: 600px; opacity: 0.8;">
            Temukan koleksi buku terbaik untuk menunjang wawasan literasi Anda melalui katalog digital kami yang lengkap.
        </p>

        <form class="d-flex justify-content-center mt-4" method="GET" action="{{ route('buku.search') }}">
            <div class="search-container col-md-8 col-lg-5">
                <div class="input-group shadow rounded-pill bg-white p-2 border">
                    <span class="input-group-text border-0 bg-transparent ps-3">
                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    </span>
                    <input name="q" class="form-control border-0 bg-transparent py-2 shadow-none"
                        placeholder="Cari judul atau penulis buku..." value="{{ request('q') }}">
                    <button class="btn btn-primary rounded-pill px-4 fw-bold">Cari</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Section Rekomendasi Pekan Ini --}}
    <div class="mb-5 animate-fade-in">
        <div class="d-flex align-items-center mb-4">
            <h5 class="fw-bold mb-0 text-dark">
                <span class="border-start border-warning border-4 ps-3">🔥 Rekomendasi Pekan Ini</span>
            </h5>
            <hr class="flex-grow-1 ms-3 opacity-10">
        </div>

        <div class="row g-3">
            @forelse($bukuPopuler as $pop)
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white hover-populer">
                        <div class="row g-0 h-100">
                            <div class="col-md-5 col-12">
                                <img src="{{ $pop->cover ? asset('storage/' . $pop->cover) : asset('img/default.png') }}"
                                    class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 140px;">
                            </div>
                            <div class="col-md-7 col-12 d-flex flex-column">
                                <div class="card-body p-2 d-flex flex-column h-100">
                                    <span class="badge bg-warning text-dark mb-1"
                                        style="font-size: 0.6rem; width: fit-content;">TOP RATED</span>
                                    <h6 class="fw-bold mb-0 text-truncate" style="font-size: 0.85rem;"
                                        title="{{ $pop->judul }}">
                                        {{ $pop->judul }}
                                    </h6>
                                    <p class="text-muted mb-auto" style="font-size: 0.7rem;">{{ $pop->penulis }}</p>

                                    <div class="d-flex align-items-center mt-2">
                                        <i class="fa-solid fa-star text-warning me-1" style="font-size: 0.7rem;"></i>
                                        <small class="fw-bold text-dark" style="font-size: 0.75rem;">
                                            {{ number_format($pop->ratings_avg_skor ?? 0, 1) }}
                                        </small>
                                    </div>
                                    <a href="{{ route('public.buku.detail', $pop->id_buku) }}"
                                        class="btn btn-primary btn-sm rounded-pill py-1 mt-2 fw-bold"
                                        style="font-size: 0.7rem;">
                                        Lihat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-3">
                    <p class="text-muted">Belum ada buku untuk direkomendasikan.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
        <h5 class="fw-bold mb-0 text-dark">
            <span class="border-start border-primary border-4 ps-3">Katalog Buku</span>
        </h5>
        <span class="badge bg-light text-primary rounded-pill px-3 py-2 border">
            <i class="fa-solid fa-layer-group me-1"></i>
            {{ $buku instanceof \Illuminate\Pagination\LengthAwarePaginator ? $buku->total() : $buku->count() }} Koleksi
        </span>
    </div>

    {{-- Alert Tips Pencarian --}}
    <div class="alert alert-info border-0 shadow-sm rounded-4 d-flex align-items-center mb-4 animate-fade-in"
        style="background: rgba(13, 110, 253, 0.08);">
        <i class="fa-solid fa-circle-info text-primary fs-4 me-3"></i>
        <div>
            <span class="fw-bold text-dark d-block" style="font-size: 0.9rem;">Tips Menelusuri Katalog</span>
            <small class="text-muted">Jika buku yang Anda cari tidak terlihat di halaman ini, silakan gunakan fitur
                <strong>pencarian</strong> di atas untuk menemukannya secara instan.</small>
        </div>
    </div>

    {{-- Grid Katalog Buku --}}
    <div class="row g-4">
        @forelse ($buku as $item)
            <div class="col-6 col-md-4 col-lg-2 animate-fade-in">
                <div class="book-card h-100 shadow-sm border-0 d-flex flex-column bg-white">
                    <div class="book-image-wrapper p-2">
                        <div class="overflow-hidden rounded-4 shadow-sm">
                            <img src="{{ $item->cover ? asset('storage/' . $item->cover) : asset('img/default.png') }}"
                                class="img-fluid book-img" alt="{{ $item->judul }}">
                        </div>
                    </div>

                    <div class="p-3 pt-0 flex-grow-1 d-flex flex-column justify-content-between">
                        <div class="mb-3">
                            <h6 class="fw-bold text-dark text-truncate-2 mb-1" title="{{ $item->judul }}">
                                {{ $item->judul }}
                            </h6>
                            <p class="text-muted mb-2" style="font-size: 0.75rem;">{{ $item->penulis }}</p>

                            @php
                                $avgRating = $item->ratings->avg('skor') ?? 0;
                                $fullStars = floor($avgRating);
                                $totalRating = $item->ratings_count ?? $item->ratings->count();
                            @endphp

                            <div class="d-flex align-items-center">
                                <div class="text-warning me-1" style="font-size: 0.7rem;">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= $fullStars ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                    @endfor
                                </div>
                                <span class="text-muted fw-bold" style="font-size: 0.65rem;">
                                    {{ number_format($avgRating, 1) }}
                                    <span class="fw-normal">({{ $totalRating }} )</span>
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('public.buku.detail', $item->id_buku) }}"
                            class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold mt-auto">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="opacity-25 mb-3">
                    <i class="fa-solid fa-book-open fs-1"></i>
                </div>
                <h5 class="text-muted">Oops! Buku tidak tersedia.</h5>
            </div>
        @endforelse
    </div>

    @if ($buku instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="mt-5 d-flex justify-content-center">
            {{ $buku->appends(request()->input())->links('pagination::bootstrap-5') }}
        </div>
    @endif

    <style>
        .hover-populer {
            transition: transform 0.3s ease;
        }

        .hover-populer:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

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

        /* Desain Kartu */
        .book-card {
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            background-color: #fff;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08) !important;
        }

        /* Efek Gambar Hover */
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

        /* Animasi */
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

        /* Styling Pagination */
        .pagination .page-link {
            border-radius: 10px;
            margin: 0 3px;
            border: none;
            color: #0d6efd;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .pagination .active .page-link {
            background-color: #0d6efd;
            color: white;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }
    </style>
@endsection
