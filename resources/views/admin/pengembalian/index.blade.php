@extends('layouts.app')

@section('content')
    <div class="p-4" style="min-height: 100vh;">
        <div class="container-fluid animate-fade-in">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h3 class="fw-bold text-primary mb-1">
                        <i class="fa-solid fa-rotate-left me-2"></i>Pengembalian Buku
                    </h3>
                    <p class="text-muted small mb-0">Kelola buku yang harus segera kembali ke rak.</p>
                </div>
                <div class="badge bg-white text-primary border px-3 py-2 rounded-pill shadow-sm">
                    <i class="fas fa-calendar-day me-2"></i>{{ date('d M Y') }}
                </div>
            </div>

            {{-- Table Card --}}
            <div class="card border-0 shadow-sm luxury-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-secondary small fw-bold border-0" width="50">NO</th>
                                <th class="py-3 text-secondary small fw-bold border-0">PEMINJAM</th>
                                <th class="py-3 text-secondary small fw-bold border-0">DETAIL KOLEKSI</th>
                                <th class="py-3 text-secondary small fw-bold border-0">TENGGAT</th>
                                <th class="py-3 text-secondary small fw-bold border-0">STATUS DENDA</th>
                                <th class="py-3 text-secondary small fw-bold border-0 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjaman as $p)
                                @php
                                    // 1. Logika Murni Tanggal (Mengabaikan Jam agar 11 ke 12 = 1 Hari)
                                    $tenggat = \Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay();
                                    $hariIni = now()->startOfDay();

                                    $terlambat = 0;
                                    if ($hariIni->gt($tenggat)) {
                                        $terlambat = $tenggat->diffInDays($hariIni);
                                    }

                                    // 2. Hitung Denda (Hari x 2000 x Jumlah Buku)
                                    $jumlahBuku = $p->detail->sum('jumlah');
                                    $denda = $terlambat * 2000 * $jumlahBuku;
                                @endphp

                                <tr class="{{ $denda > 0 ? 'bg-late-warning' : '' }}">
                                    <td class="ps-4 fw-bold text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $p->anggota->nama }}</div>
                                        <small class="text-muted">ID: #{{ $p->anggota->id_anggota }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            @foreach ($p->detail as $d)
                                                <div class="badge-buku-item">
                                                    <i class="fas fa-book-open me-2 text-primary opacity-50"></i>
                                                    {{ $d->buku->judul ?? 'Judul Tidak Ditemukan' }}
                                                    <span
                                                        class="badge bg-secondary-subtle text-dark ms-1">{{ $d->jumlah }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-bold {{ $denda > 0 ? 'text-danger' : 'text-dark' }}">
                                            {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                                        </div>
                                        @if ($terlambat > 0)
                                            <small class="text-danger fw-bold">Terlambat {{ $terlambat }} hari</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($denda > 0)
                                            <div class="denda-box">
                                                <span class="currency">Rp</span>
                                                <span class="amount">{{ number_format($denda, 0, ',', '.') }}</span>
                                            </div>
                                        @else
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3">
                                                <i class="fas fa-check me-1"></i> Aman
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('pengembalian.store') }}" method="POST"
                                            id="form-kembali-{{ $p->id_peminjaman }}">
                                            @csrf
                                            <input type="hidden" name="peminjaman_id" value="{{ $p->id_peminjaman }}">
                                            <button type="button"
                                                onclick="konfirmasiKembali('{{ $p->id_peminjaman }}', '{{ $p->anggota->nama }}', '{{ number_format($denda, 0, ',', '.') }}')"
                                                class="btn btn-primary rounded-pill btn-sm px-4 fw-bold shadow-sm btn-return">
                                                Proses Kembali
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="mb-3 opacity-25">
                                            <i class="fas fa-check-double fa-4x"></i>
                                        </div>
                                        <h5 class="text-muted">Semua buku sudah kembali!</h5>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Tambahkan SweetAlert2 Library --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Fungsi Pop-up Konfirmasi
        function konfirmasiKembali(id, nama, denda) {
            let textDenda = denda != "0" ? "Total denda yang harus dibayar: Rp " + denda :
                "Buku dikembalikan tepat waktu (Tanpa Denda).";

            Swal.fire({
                title: 'Konfirmasi Pengembalian',
                html: `Peminjam: <b>${nama}</b><br><small class="text-muted">${textDenda}</small>`,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Proses Sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-kembali-' + id).submit();
                }
            })
        }

        // Notifikasi Berhasil
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    </script>

    <style>
        .luxury-card {
            background: white;
            border-radius: 20px;
        }

        .bg-late-warning {
            background-color: rgba(220, 38, 38, 0.03) !important;
        }

        .badge-buku-item {
            font-size: 0.75rem;
            color: #4b5563;
            background: #f3f4f6;
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 2px;
        }

        .denda-box {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #dc2626;
            padding: 4px 10px;
            border-radius: 8px;
            font-weight: 700;
        }

        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection
