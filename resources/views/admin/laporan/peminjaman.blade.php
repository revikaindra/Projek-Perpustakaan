@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4 animate-fade-in">

        {{-- Header Laporan --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div class="d-flex align-items-center">
                {{-- Tombol Kembali --}}
                <a href="{{ route('laporan.index') }}"
                    class="btn btn-white shadow-sm rounded-circle me-3 d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px;">
                    <i class="fas fa-arrow-left text-primary"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0" style="color:#1f3c4d">
                        Laporan Peminjaman
                    </h3>
                    <p class="text-muted small mb-0">Pantau aktivitas sirkulasi buku berdasarkan rentang waktu dan nama
                        anggota.</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                    <i class="fas fa-print me-1"></i> Cetak Laporan
                </button>
            </div>
        </div>

        {{-- FILTER BOX --}}
        <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
            <div class="card-header border-0 bg-white pt-3">
                <h6 class="fw-bold mb-0 text-secondary"><i class="fas fa-filter me-2"></i>Parameter Pencarian</h6>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    {{-- Pencarian Nama/ID --}}
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Cari Anggota</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i
                                    class="fas fa-search text-muted"></i></span>
                            <input type="text" name="cari" value="{{ request('cari') }}"
                                class="form-control border-start-0 bg-light" placeholder="Nama atau ID...">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Dari Tanggal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i
                                    class="far fa-calendar-alt text-muted"></i></span>
                            <input type="date" name="dari" value="{{ request('dari') }}"
                                class="form-control border-start-0 bg-light">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Sampai Tanggal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i
                                    class="far fa-calendar-check text-muted"></i></span>
                            <input type="date" name="sampai" value="{{ request('sampai') }}"
                                class="form-control border-start-0 bg-light">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 rounded-pill flex-grow-1 shadow-sm">
                                <i class="fas fa-sync-alt me-1"></i> Update Data
                            </button>
                            <a href="{{ route('laporan.peminjaman') }}" class="btn btn-light px-3 rounded-pill border"
                                title="Reset Filter">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- DATA TABEL --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8fbff; border-bottom: 2px solid #eef2f7;">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small fw-bold" width="50">NO</th>
                            <th class="py-3 text-secondary small fw-bold">ANGGOTA</th>
                            <th class="py-3 text-secondary small fw-bold">WAKTU PINJAM</th>
                            <th class="py-3 text-secondary small fw-bold">KOLEKSI BUKU</th>
                            <th class="py-3 text-secondary small fw-bold text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman as $p)
                            <tr>
                                <td class="ps-4 text-muted fw-bold">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $p->anggota->nama }}</div>
                                    <span class="badge bg-light text-secondary border fw-normal"
                                        style="font-size: 10px;">ID: {{ $p->anggota->id_anggota }}</span>
                                </td>
                                <td>
                                    <div class="small mb-1">
                                        <span class="text-muted" style="width: 25px; display:inline-block">In:</span>
                                        <span
                                            class="fw-semibold">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</span>
                                    </div>
                                    <div class="small">
                                        <span class="text-muted" style="width: 25px; display:inline-block">Out:</span>
                                        <span
                                            class="fw-semibold text-danger">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($p->detail as $d)
                                            <div class="badge-buku shadow-sm">
                                                <i class="fas fa-book me-1 text-primary"></i>
                                                {{ $d->buku->judul }} <span
                                                    class="badge bg-white text-primary ms-1 shadow-xs">{{ $d->jumlah }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if ($p->status == 'dipinjam')
                                        <span
                                            class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 rounded-pill py-2">
                                            <i class="fas fa-hourglass-half me-1"></i> Dipinjam
                                        </span>
                                    @else
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle px-3 rounded-pill py-2">
                                            <i class="fas fa-check-circle me-1"></i> Kembali
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="opacity-25 mb-3"><i class="fas fa-search fa-3x"></i></div>
                                    <h6 class="text-muted">Data tidak ditemukan</h6>
                                    <small class="text-muted">Coba ubah kata kunci atau rentang tanggal.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .badge-buku {
            background: #ffffff;
            color: #2b6da8;
            border: 1px solid #d1e9ff;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            display: flex;
            align-items: center;
        }

        .shadow-xs {
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .input-group-text {
            border: 1px solid #e0e6ed;
        }

        .form-control {
            border: 1px solid #e0e6ed;
        }

        .btn-white {
            background: #ffffff;
            border: 1px solid #eef2f7;
            transition: all 0.3s ease;
        }

        .btn-white:hover {
            background: #f8fbff;
            transform: translateX(-3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1) !important;
        }

        @media print {

            .btn-white,
            .btn-outline-primary {
                display: none !important;
            }
        }

        @media print {

            .sidebar,
            .navbar,
            .btn,
            .card-header,
            form,
            .input-group-text {
                display: none !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                border-radius: 0 !important;
            }

            body {
                background: white !important;
                padding: 0 !important;
            }

            .container-fluid {
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            table {
                width: 100% !important;
                font-size: 10px;
            }

            .badge {
                color: black !important;
                border: 1px solid #ccc !important;
            }
        }
    </style>
@endsection
