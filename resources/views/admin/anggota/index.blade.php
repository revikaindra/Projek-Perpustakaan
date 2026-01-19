@extends('layouts.app')

@section('content')
    <div class="container py-4">
        {{-- Header Section --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-0" style="letter-spacing: -0.5px;">Data Anggota</h3>
                <p class="text-muted small">Kelola informasi seluruh anggota perpustakaan.</p>
            </div>
            <a href="{{ route('anggota.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold"
                style="font-size: 0.85rem;">
                <i class="fas fa-plus me-2"></i>Tambah Anggota
            </a>
        </div>

        {{-- Table Card --}}
        <div class="card border-0 shadow-sm"
            style="background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(15px); border-radius: 20px; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: rgba(13, 110, 253, 0.1);">
                        <tr>
                            <th class="ps-4 py-3 border-0 text-primary small fw-bold">#</th>
                            <th class="py-3 border-0 text-primary small fw-bold">NAMA</th>
                            <th class="py-3 border-0 text-primary small fw-bold">EMAIL</th>
                            <th class="py-3 border-0 text-primary small fw-bold">NO HP</th>
                            <th class="py-3 border-0 text-primary small fw-bold text-center">STATUS</th>
                            <th class="pe-4 py-3 border-0 text-primary small fw-bold text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($anggota as $item)
                            <tr class="border-bottom-0">
                                <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                                <td>
                                    <span class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $item->nama }}</span>
                                </td>
                                <td class="text-muted small">{{ $item->email }}</td>
                                <td class="text-muted small">{{ $item->no_hp }}</td>
                                <td class="text-center">
                                    {{-- Gunakan kolom 'status' (sesuai form edit sebelumnya) --}}
                                    @php $status = strtolower($item->status ?? $item->status_aktif); @endphp
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="background: {{ $status == 'aktif' ? 'rgba(25, 135, 84, 0.1)' : 'rgba(220, 53, 69, 0.1)' }}; 
                                               color: {{ $status == 'aktif' ? '#198754' : '#dc3545' }}; font-size: 0.7rem;">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('anggota.edit', $item->id_anggota) }}"
                                            class="btn btn-sm btn-edit-glass">
                                            Edit
                                        </a>
                                        {{-- Gunakan class btn-delete-sweet untuk trigger JS --}}
                                        <form action="{{ route('anggota.destroy', $item->id_anggota) }}" method="POST"
                                            class="d-inline form-hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-delete-glass btn-delete-sweet">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted small">Belum ada data anggota.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Script SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. Notifikasi Sukses/Gagal
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
                background: 'rgba(255, 255, 255, 0.95)',
                backdrop: 'rgba(0,0,0,0.1)'
            });
        @endif

        // 2. Konfirmasi Hapus Luxury Style
        document.querySelectorAll('.btn-delete-sweet').forEach(button => {
            button.addEventListener('click', function(e) {
                const form = this.closest('form');

                Swal.fire({
                    title: 'Hapus Anggota?',
                    text: "Seluruh riwayat dan akun anggota akan dihapus permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    borderRadius: '20px',
                    background: 'rgba(255, 255, 255, 0.98)',
                    backdrop: 'rgba(31, 60, 77, 0.1)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

    <style>
        /* Tetap gunakan style Anda yang lama */
        .btn-edit-glass {
            background: rgba(255, 193, 7, 0.1);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.2);
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 15px;
            transition: 0.3s;
        }

        .btn-edit-glass:hover {
            background: #ffc107;
            color: #fff;
        }

        .btn-delete-glass {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 15px;
            transition: 0.3s;
        }

        .btn-delete-glass:hover {
            background: #dc3545;
            color: #fff;
        }

        .table-hover tbody tr:hover {
            background: rgba(13, 110, 253, 0.02);
            transition: 0.2s;
        }
    </style>
@endsection
