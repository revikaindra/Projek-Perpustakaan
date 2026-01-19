@extends('layouts.app')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="dashboard-container">
        <div class="mb-4">
            <h2 class="dashboard-title">Riwayat Peminjaman</h2>
            <p class="dashboard-sub">Daftar lengkap seluruh buku yang pernah Anda pinjam di Litera Library.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">Buku</th>
                                <th class="py-3">Tgl Pinjam</th>
                                <th class="py-3">Tgl Kembali</th>
                                <th class="py-3">Status Akhir</th>
                                <th class="py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($semuaRiwayat as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="p-2 bg-secondary-subtle rounded-3 me-3 text-secondary">
                                                <i class="fas fa-history"></i>
                                            </div>
                                            <div>
                                                @php $detail = $item->detail->first(); @endphp
                                                @if ($detail && $detail->buku)
                                                    <a href="{{ route('public.buku.detail', ['id' => $detail->buku_id]) }}"
                                                        class="text-decoration-none">
                                                        <span
                                                            class="fw-bold d-block text-primary small text-uppercase">{{ $detail->buku->judul }}</span>
                                                    </a>
                                                @else
                                                    <span class="fw-bold d-block text-danger small text-uppercase">Data Buku
                                                        Tidak Tersedia</span>
                                                @endif
                                                <small class="text-muted">Kode Pinjam: #{{ $item->id_peminjaman }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($item->status !== 'dipinjam')
                                            <span
                                                class="text-success fw-medium">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</span>
                                        @else
                                            <span class="text-muted small italic">Belum Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == 'dipinjam')
                                            <span
                                                class="badge rounded-pill bg-warning-soft text-warning border border-warning px-3">Masih
                                                Dipinjam</span>
                                        @else
                                            <span
                                                class="badge rounded-pill bg-success-soft text-success border border-success px-3">Sudah
                                                Selesai</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($item->status !== 'dipinjam' && $detail && $detail->buku)
                                            @php
                                                $user = auth()->user();
                                                $dataRating = null;
                                                if ($user && $user->anggota) {
                                                    $dataRating = \App\Models\Rating::where('buku_id', $detail->buku_id)
                                                        ->where('anggota_id', $user->anggota->id_anggota)
                                                        ->first();
                                                }
                                            @endphp

                                            @if (!$dataRating)
                                                {{-- TOMBOL & MODAL INPUT BARU --}}
                                                <button class="btn btn-sm btn-warning rounded-pill px-3 fw-bold shadow-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalRating{{ $item->id_peminjaman }}">
                                                    <i class="fas fa-star me-1"></i> Beri Rating
                                                </button>

                                                <div class="modal fade text-start"
                                                    id="modalRating{{ $item->id_peminjaman }}" tabindex="-1"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow rounded-4">
                                                            <div class="modal-header border-0 pb-0"><button type="button"
                                                                    class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form action="{{ route('rating.store') }}" method="POST"
                                                                class="formRating">
                                                                @csrf
                                                                <input type="hidden" name="buku_id"
                                                                    value="{{ $detail->buku_id }}">
                                                                <div class="modal-body text-center p-4">
                                                                    <h5 class="fw-bold mb-1">Beri Rating</h5>
                                                                    <p class="text-muted small mb-3">
                                                                        {{ $detail->buku->judul }}</p>
                                                                    <div class="rating-stars mb-4">
                                                                        @for ($i = 5; $i >= 1; $i--)
                                                                            <input type="radio" name="skor"
                                                                                value="{{ $i }}"
                                                                                id="star{{ $i }}-{{ $item->id_peminjaman }}"
                                                                                required>
                                                                            <label
                                                                                for="star{{ $i }}-{{ $item->id_peminjaman }}">★</label>
                                                                        @endfor
                                                                    </div>
                                                                    <textarea name="ulasan" class="form-control rounded-3" placeholder="Tuliskan ulasan Anda..." required></textarea>
                                                                </div>
                                                                <div class="modal-footer border-0 p-4 pt-0">
                                                                    <button type="submit"
                                                                        class="btn btn-primary w-100 rounded-pill fw-bold btnSubmitRating">Kirim
                                                                        Ulasan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                {{-- TOMBOL & MODAL EDIT --}}
                                                <div class="d-flex flex-column align-items-center gap-1">
                                                    <span class="badge bg-light text-muted rounded-pill border px-3">
                                                        <i class="fas fa-check-circle text-success me-1"></i> Sudah Diulas
                                                    </span>
                                                    <button
                                                        class="btn btn-sm btn-link text-primary text-decoration-none p-0 small"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEditRating{{ $dataRating->id }}">
                                                        <i class="fas fa-edit me-1"></i>Edit / Hapus
                                                    </button>
                                                </div>

                                                <div class="modal fade text-start"
                                                    id="modalEditRating{{ $dataRating->id }}" tabindex="-1"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow rounded-4">
                                                            <div class="modal-header border-0 pb-0"><button type="button"
                                                                    class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-center p-4">
                                                                <h5 class="fw-bold mb-1">Kelola Ulasan</h5>
                                                                <p class="text-muted small mb-3">{{ $detail->buku->judul }}
                                                                </p>

                                                                <form
                                                                    action="{{ route('rating.update', $dataRating->id) }}"
                                                                    method="POST" class="formRating text-start">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="rating-stars mb-4">
                                                                        @for ($i = 5; $i >= 1; $i--)
                                                                            <input type="radio" name="skor"
                                                                                value="{{ $i }}"
                                                                                id="edit{{ $i }}-{{ $dataRating->id }}"
                                                                                {{ $dataRating->skor == $i ? 'checked' : '' }}
                                                                                required>
                                                                            <label
                                                                                for="edit{{ $i }}-{{ $dataRating->id }}">★</label>
                                                                        @endfor
                                                                    </div>
                                                                    <textarea name="ulasan" class="form-control rounded-3 mb-3" required>{{ $dataRating->ulasan }}</textarea>
                                                                    <button type="submit"
                                                                        class="btn btn-primary w-100 rounded-pill fw-bold btnSubmitRating">Simpan
                                                                        Perubahan</button>
                                                                </form>

                                                                <hr class="my-4">

                                                                {{-- Form Hapus dengan SweetAlert --}}
                                                                <form id="form-hapus-{{ $dataRating->id }}"
                                                                    action="{{ route('rating.destroy', $dataRating->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="btn btn-link text-danger btn-sm text-decoration-none"
                                                                        onclick="confirmDelete('{{ $dataRating->id }}')">
                                                                        <i class="fas fa-trash-alt me-1"></i> Hapus Ulasan
                                                                        Permanen
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Belum ada riwayat transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Notifikasi Sukses
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true
                });
            @endif

            // Loading saat submit ulasan
            const forms = document.querySelectorAll('.formRating');
            forms.forEach(form => {
                form.addEventListener('submit', function() {
                    const btn = this.querySelector('.btnSubmitRating');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML =
                            '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
                    }
                });
            });
        });

        // Fungsi Konfirmasi Hapus SweetAlert
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus ulasan?',
                text: "Ulasan yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-hapus-' + id).submit();
                }
            });
        }
    </script>

    <style>
        .rating-stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
        }

        .rating-stars input {
            display: none;
        }

        .rating-stars label {
            font-size: 35px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }

        .rating-stars input:checked~label,
        .rating-stars label:hover,
        .rating-stars label:hover~label {
            color: #ffc107;
        }

        .bg-success-soft {
            background-color: rgba(25, 135, 84, 0.1);
        }

        .bg-warning-soft {
            background-color: rgba(255, 193, 7, 0.1);
        }

        .text-primary {
            color: #1f3c4d !important;
        }

        .dashboard-title {
            font-weight: 700;
            color: #1f3c4d;
        }
    </style>
@endsection
