@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4 py-4 animate-fade-in">

        {{-- Alert Peringatan Keterlambatan --}}
        @php
            $adaKeterlambatan = $peminjamanAktif->contains(function ($pinjam) {
                return \Carbon\Carbon::parse($pinjam->tanggal_kembali)->startOfDay()->isPast();
            });
        @endphp

        @if ($adaKeterlambatan)
            <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center p-3 mb-4 animate-fade-in"
                role="alert">
                <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 45px; height: 45px;">
                    <i class="fas fa-exclamation-triangle fs-5"></i>
                </div>
                <div>
                    <h6 class="alert-heading fw-bold mb-1">Peringatan Keterlambatan!</h6>
                    <p class="mb-0 small">Ada buku yang melewati batas waktu pengembalian. Mohon segera mengembalikan buku ke
                        perpustakaan untuk menghindari denda lebih lanjut.</p>
                </div>
            </div>
        @endif

        {{-- Header Selamat Datang --}}
        <div class="mb-4">
            <h3 class="fw-bold" style="color:#1f3c4d">Halo, {{ Auth::user()->name }}! 👋</h3>
            <p class="text-muted">Akses layanan perpustakaan digital dalam satu dashboard.</p>
        </div>

        {{-- Ringkasan Kartu --}}
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-gradient-primary text-white h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75">Buku Dipinjam</p>
                            <h2 class="fw-bold mb-0">{{ $peminjamanAktif->sum(fn($q) => $q->detail->sum('jumlah')) }}</h2>
                        </div>
                        <i class="fas fa-book-reader fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-start border-primary border-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Peminjaman</p>
                            <h2 class="fw-bold mb-0" style="color:#1f3c4d">{{ $totalPinjam }}</h2>
                        </div>
                        <i class="fas fa-history fa-2x text-light"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-start border-danger border-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Kembali Terdekat</p>
                            @php
                                $terdekat = $peminjamanAktif->min('tanggal_kembali');
                            @endphp
                            @if ($terdekat)
                                <h5 class="fw-bold mb-0 text-danger">
                                    <i class="fas fa-calendar-day me-1"></i>
                                    {{ \Carbon\Carbon::parse($terdekat)->format('d M Y') }}
                                </h5>
                            @else
                                <h5 class="fw-bold mb-0 text-muted">
                                    <i class="fas fa-minus-circle me-1"></i> Tidak Ada
                                </h5>
                            @endif
                        </div>
                        <i class="fas fa-clock-rotate-left fa-2x text-light" style="opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Konten Utama: Tabel & Rekomendasi --}}
        <div class="row g-4">
            {{-- Tabel Pinjaman Aktif (Kiri) --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Buku Yang Anda Bawa</h5>
                        <a href="{{ route('anggota.buku') }}"
                            class="btn btn-sm btn-link text-decoration-none text-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Buku</th>
                                        <th>Tenggat Kembali</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($peminjamanAktif as $pinjam)
                                        @foreach ($pinjam->detail as $detail)
                                            <tr>
                                                <td class="ps-4">
                                                    <span class="fw-bold text-dark d-block">
                                                        {{ $detail->buku->judul ?? 'Judul Tidak Tersedia' }}
                                                    </span>
                                                    {{-- Kode Buku telah dihapus --}}
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        @php
                                                            $tanggalSeharusnyaKembali = \Carbon\Carbon::parse(
                                                                $pinjam->tanggal_kembali,
                                                            )->startOfDay();
                                                            $hariIni = now()->startOfDay();
                                                            $hariTerlambat = $hariIni->gt($tanggalSeharusnyaKembali)
                                                                ? $tanggalSeharusnyaKembali->diffInDays($hariIni)
                                                                : 0;
                                                            $isOverdue = $hariTerlambat > 0;
                                                            $dendaDetail = $hariTerlambat * 2000 * $detail->jumlah;
                                                        @endphp
                                                        <span
                                                            class="fw-semibold {{ $isOverdue ? 'text-danger' : 'text-primary' }}">
                                                            {{ $tanggalSeharusnyaKembali->format('d M Y') }}
                                                        </span>
                                                        @if ($isOverdue)
                                                            <small class="text-danger fw-bold" style="font-size: 11px;">
                                                                <i class="fas fa-coins me-1"></i> Denda: Rp
                                                                {{ number_format($dendaDetail, 0, ',', '.') }}
                                                            </small>
                                                            <small class="text-muted" style="font-size: 10px;">Terlambat
                                                                {{ $hariTerlambat }} hari</small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if (isset($detail->buku_id))
                                                        <a href="{{ route('public.buku.detail', $detail->buku_id) }}"
                                                            class="btn btn-sm btn-light rounded-pill border shadow-sm px-3">
                                                            <i class="fas fa-info-circle me-1 text-primary"></i> Info Buku
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-5">
                                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png"
                                                    width="50" class="opacity-25 mb-3">
                                                <p class="text-muted mb-0 small">Tidak ada pinjaman aktif.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rekomendasi Buku (Kanan) --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-4">Rekomendasi Buku</h5>
                        <div class="flex-grow-1">
                            @foreach ($bukuTerbaru as $buku)
                                <div class="d-flex align-items-center mb-4 transition-hover">
                                    <div class="me-3">
                                        @if ($buku->cover)
                                            <img src="{{ asset('storage/' . $buku->cover) }}" class="rounded shadow-sm"
                                                style="width: 50px; height: 70px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center shadow-sm"
                                                style="width: 50px; height: 70px;">
                                                <i class="fas fa-book"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div style="flex: 1;">
                                        <h6 class="mb-1 fw-bold text-dark small">{{ Str::limit($buku->judul, 35) }}</h6>
                                        <p class="text-muted mb-2" style="font-size: 11px;">{{ $buku->pengarang }}</p>
                                        <a href="{{ route('public.buku.detail', $buku->id_buku) }}"
                                            class="text-primary text-decoration-none small fw-bold"
                                            style="font-size: 10px;">
                                            LIHAT <i class="fas fa-chevron-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-auto">
                            <hr>
                            <a href="{{ route('anggota.katalog') }}"
                                class="btn btn-outline-primary w-100 rounded-pill btn-sm">Buka Katalog</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #1f3c4d 0%, #4C8AB8 100%);
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        .transition-hover {
            transition: transform 0.2s;
            cursor: pointer;
        }

        .transition-hover:hover {
            transform: scale(1.02);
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
