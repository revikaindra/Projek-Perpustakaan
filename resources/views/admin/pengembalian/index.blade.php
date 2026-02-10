@extends('layouts.app')

@section('content')
    <div class="p-4" style="min-height: 100vh;">
        <div class="container-fluid animate-fade-in">

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h3 class="fw-bold text-primary mb-1">
                        Pengembalian Buku
                    </h3>
                    <p class="text-muted small mb-0">Kelola buku yang harus segera kembali ke rak.</p>
                </div>
                <div class="badge bg-white text-primary border px-3 py-2 rounded-pill shadow-sm">
                    <i class="fas fa-calendar-day me-2"></i>{{ date('d M Y') }}
                </div>
            </div>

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
                                    $tenggat = \Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay();
                                    $hariIni = now()->startOfDay();

                                    $terlambat = 0;
                                    if ($hariIni->gt($tenggat)) {
                                        $terlambat = $tenggat->diffInDays($hariIni);
                                    }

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
                                        <button type="button"
                                            class="btn btn-primary rounded-pill btn-sm px-4 fw-bold shadow-sm btn-return"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalKembali{{ $p->id_peminjaman }}">
                                            Proses Kembali
                                        </button>

                                        <!-- Modal Pengembalian -->
                                        <div class="modal fade" id="modalKembali{{ $p->id_peminjaman }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content border-0 shadow rounded-4">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title fw-bold">Proses Pengembalian</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('pengembalian.store') }}" method="POST"
                                                        id="form-kembali-{{ $p->id_peminjaman }}">
                                                        @csrf
                                                        <input type="hidden" name="peminjaman_id" value="{{ $p->id_peminjaman }}">
                                                        <div class="modal-body text-start p-4">
                                                            <div class="mb-3">
                                                                <p class="mb-1"><strong>Peminjam:</strong> {{ $p->anggota->nama }}</p>
                                                                <p class="mb-1"><strong>Denda Keterlambatan:</strong> 
                                                                    <span class="{{ $denda > 0 ? 'text-danger fw-bold' : 'text-success' }}">
                                                                        Rp {{ number_format($denda, 0, ',', '.') }}
                                                                    </span>
                                                                </p>
                                                            </div>
                                                            
                                                            <hr>
                                                            <h6 class="fw-bold mb-3"><i class="fas fa-book me-2"></i>Kondisi Setiap Buku</h6>
                                                            
                                                            @foreach($p->detail as $index => $d)
                                                                <div class="card bg-light border-0 rounded-3 p-3 mb-3">
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <i class="fas fa-book-open text-primary me-2"></i>
                                                                        <strong>{{ $d->buku->judul ?? 'Buku Tidak Ditemukan' }}</strong>
                                                                        <span class="badge bg-secondary ms-2">{{ $d->jumlah }} eksemplar</span>
                                                                    </div>
                                                                    
                                                                    <input type="hidden" name="detail[{{ $index }}][id]" value="{{ $d->id_detail }}">
                                                                    <input type="hidden" name="detail[{{ $index }}][buku_id]" value="{{ $d->buku_id }}">
                                                                    <input type="hidden" name="detail[{{ $index }}][jumlah]" value="{{ $d->jumlah }}">
                                                                    
                                                                    <div class="row g-2">
                                                                        <div class="col-md-6">
                                                                            <label class="form-label small fw-bold">Kondisi</label>
                                                                            <select name="detail[{{ $index }}][kondisi]" class="form-select form-select-sm rounded-3"
                                                                                onchange="toggleDendaBuku({{ $p->id_peminjaman }}, {{ $index }})">
                                                                                <option value="baik">Baik</option>
                                                                                <option value="rusak">Rusak</option>
                                                                                <option value="hilang">Hilang</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-6 d-none" id="denda-buku-{{ $p->id_peminjaman }}-{{ $index }}">
                                                                            <label class="form-label small fw-bold">Denda (Rp)</label>
                                                                            <input type="number" name="detail[{{ $index }}][denda_kondisi]" 
                                                                                class="form-control form-control-sm rounded-3"
                                                                                placeholder="Nominal denda" min="0" value="0">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach

                                                            <div class="alert alert-info mb-0">
                                                                <i class="fas fa-info-circle me-2"></i>
                                                                <small>Buku dengan kondisi <strong>Hilang</strong> tidak akan dikembalikan ke stok.</small>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0 p-4 pt-0">
                                                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                                                                <i class="fas fa-check me-2"></i>Konfirmasi
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function toggleDendaBuku(peminjamanId, index) {
            const selectElement = document.querySelector(`select[name="detail[${index}][kondisi]"]`);
            const kondisi = selectElement.value;
            const wrapper = document.getElementById(`denda-buku-${peminjamanId}-${index}`);

            if (kondisi === 'baik') {
                wrapper.classList.add('d-none');
            } else {
                wrapper.classList.remove('d-none');
            }
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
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
