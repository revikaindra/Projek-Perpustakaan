@extends('layouts.app')

@section('content')
    <div class="p-4" style="min-height: 100vh;">
        <div class="container-fluid animate-fade-in">

            {{-- Header Section --}}
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">
                        <i class="fa-solid fa-right-left me-2"></i>Sirkulasi Peminjaman
                    </h3>
                    <p class="text-muted small mb-0">Pantau buku yang sedang beredar dan kelola tenggat waktu kembali.</p>
                </div>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Transaksi
                </a>
            </div>

            {{-- Table Card --}}
            <div class="card border-0 shadow-sm luxury-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-secondary small fw-bold border-0" width="50">NO</th>
                                <th class="py-3 text-secondary small fw-bold border-0">PEMINJAM</th>
                                <th class="py-3 text-secondary small fw-bold border-0">KOLEKSI BUKU</th>
                                <th class="py-3 text-secondary small fw-bold border-0 text-center">PERIODE</th>
                                <th class="py-3 text-secondary small fw-bold border-0 text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjaman as $p)
                                @php
                                    // Logika hitung keterlambatan sederhana
                                    $isLate =
                                        $p->status == 'dipinjam' && now() > \Carbon\Carbon::parse($p->tanggal_kembali);
                                @endphp
                                <tr class="{{ $isLate ? 'bg-danger-soft' : '' }}">
                                    <td class="ps-4 fw-bold text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle me-3">
                                                {{ substr($p->anggota->nama, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $p->anggota->nama }}</div>
                                                <small class="text-muted">ID: #{{ $p->anggota->id_anggota }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($p->detail as $d)
                                                <span class="badge-buku-custom">
                                                    <i class="fas fa-book me-1 opacity-50"></i>
                                                    {{ $d->buku->judul }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="small fw-bold text-dark">
                                            {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M') }}
                                            <i class="fas fa-long-arrow-alt-right mx-2 text-primary"></i>
                                            {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                                        </div>
                                        @if ($isLate)
                                            <span class="text-danger fw-bold" style="font-size: 0.7rem;">
                                                <i class="fas fa-exclamation-triangle"></i> TERLAMBAT
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($p->status == 'dipinjam')
                                            <span class="status-pill status-dipinjam">
                                                <span class="dot-pulse"></span> Sedang Dipinjam
                                            </span>
                                        @else
                                            <span class="status-pill status-kembali">
                                                <i class="fas fa-check-circle me-1"></i> Selesai
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="opacity-25 mb-3">
                                            <i class="fas fa-folder-open fa-4x"></i>
                                        </div>
                                        <p class="text-muted fw-bold">Belum ada aktivitas peminjaman saat ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Card & Table Styling */
        .luxury-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05) !important;
        }

        .bg-danger-soft {
            background-color: rgba(220, 53, 69, 0.03) !important;
        }

        /* Avatar & Badge */
        .avatar-circle {
            width: 38px;
            height: 38px;
            background: #eef2ff;
            color: #4f46e5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .badge-buku-custom {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.75rem;
            color: #475569;
            font-weight: 500;
        }

        /* Status Pills */
        .status-pill {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
        }

        .status-dipinjam {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .status-kembali {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .dot-pulse {
            width: 8px;
            height: 8px;
            background: #fbbf24;
            border-radius: 50%;
            margin-right: 8px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.7);
            }

            70% {
                transform: scale(1);
                box-shadow: 0 0 0 6px rgba(251, 191, 36, 0);
            }

            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(251, 191, 36, 0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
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
