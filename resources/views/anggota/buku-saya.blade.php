@extends('layouts.app')

@section('content')
    <div class="dashboard-container">
        <div class="mb-4">
            <h2 class="dashboard-title">Buku Saya</h2>
            <p class="dashboard-sub">Daftar buku yang sedang Anda bawa. Jangan lupa dikembalikan tepat waktu ya!</p>
        </div>

        <div class="row g-4">
            @forelse($peminjamanAktif as $item)
                @foreach($item->detail as $detail)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3 h-100"
                            style="background: #ffffff; border: 1px solid #e6f6fa !important;">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <img src="{{ $detail->buku && $detail->buku->cover ? asset('storage/' . $detail->buku->cover) : 'https://via.placeholder.com/80x120?text=No+Cover' }}"
                                        class="rounded-3 shadow-sm"
                                        style="width: 85px; height: 115px; object-fit: cover; border: 1px solid #eee;">
                                </div>

                                <div class="flex-grow-1">
                                    <div class="mb-2">
                                        <span class="badge px-3 py-2"
                                            style="background-color: #fff6e5; color: #fd7e14; border-radius: 8px; font-size: 11px;">
                                            <i class="fas fa-clock me-1"></i> Sedang Dipinjam
                                        </span>
                                    </div>

                                    <h6 class="fw-bold mb-1" style="color: #2b6da8; font-size: 17px; line-height: 1.4;">
                                        {{ $detail->buku->judul ?? 'Judul Tidak Tersedia' }}
                                    </h6>

                                    <p class="text-muted mb-0" style="font-size: 13px;">
                                        <i class="far fa-calendar-alt me-1"></i> Batas Kembali:
                                    </p>
                                    <p class="mb-0" style="font-size: 15px;">
                                        <span class="text-danger fw-bold">
                                            {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 rounded-4" style="background: #ffffff; border: 2px dashed #c7e9f3;">
                        <i class="fas fa-book-reader fa-3x mb-3" style="color: #c7e9f3;"></i>
                        <p class="text-muted">Saat ini Anda tidak sedang meminjam buku apapun.</p>
                        <a href="{{ route('anggota.katalog') }}" class="btn btn-primary-custom">Cari Buku Sekarang</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
