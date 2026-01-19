@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        {{-- Header Section --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-0" style="letter-spacing: -1px;">📚 Data Koleksi Buku</h3>
                <p class="text-muted small">Total terdapat {{ $buku->count() }} judul buku dalam perpustakaan.</p>
            </div>
            <a href="{{ route('buku.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fas fa-plus-circle me-2"></i>Tambah Buku Baru
            </a>
        </div>

        {{-- Alert Success --}}
        @if (session('success'))
            <div class="alert glass-alert border-0 shadow-sm rounded-4 mb-4 animate-fade-in">
                <div class="d-flex align-items-center text-success">
                    <i class="fas fa-check-circle me-3 fa-lg"></i>
                    <span class="fw-bold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        {{-- Table Card --}}
        <div class="card border-0 shadow-sm glass-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="glass-thead">
                        <tr>
                            <th class="ps-4 py-3 text-primary small fw-bold border-0">COVER</th>
                            <th class="py-3 text-primary small fw-bold border-0">DETAIL BUKU</th>
                            <th class="py-3 text-primary small fw-bold border-0 text-center">KATEGORI</th>
                            <th class="py-3 text-primary small fw-bold border-0 text-center">STOK</th>
                            <th class="pe-4 py-3 text-primary small fw-bold border-0 text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $b)
                            <tr class="border-bottom-0">
                                <td class="ps-4">
                                    @if ($b->cover)
                                        <div class="cover-wrapper shadow-sm">
                                            <img src="{{ asset('storage/' . $b->cover) }}" class="rounded-2 image-zoom">
                                        </div>
                                    @else
                                        <div class="no-cover rounded-2">
                                            <i class="fas fa-book text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">{{ $b->judul }}
                                    </div>
                                    <div class="text-muted small">
                                        <span class="me-2"><i class="fas fa-user-edit me-1"></i>{{ $b->penulis }}</span>
                                        <span><i class="fas fa-calendar-alt me-1"></i>{{ $b->tahun_terbit }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-primary-soft text-primary px-3 py-2">
                                        {{ $b->kategori->nama_kategori }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div @class([
                                        'fw-bold',
                                        'text-danger' => $b->stok <= 0,
                                        'text-success' => $b->stok > 0,
                                    ])>
                                        {{ $b->stok }} <small class="text-muted fw-normal">Eks</small>
                                    </div>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('buku.edit', $b->id_buku) }}" class="btn btn-sm btn-edit-glass">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        <form action="{{ route('buku.destroy', $b->id_buku) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-delete-glass"
                                                onclick="return confirm('Hapus buku ini?')">
                                                <i class="fas fa-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/blue/reading-book.svg" style="width: 150px;"
                                        class="mb-3 opacity-50">
                                    <p class="text-muted">Belum ada koleksi buku yang terdaftar.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        /* Glass Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
        }

        .glass-thead {
            background: rgba(13, 110, 253, 0.05);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Cover Styling */
        .cover-wrapper {
            width: 50px;
            height: 70px;
            overflow: hidden;
            border-radius: 8px;
            background: #eee;
        }

        .cover-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .image-zoom:hover {
            transform: scale(1.1);
        }

        .no-cover {
            width: 50px;
            height: 70px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px dashed #dee2e6;
        }

        /* Soft Badge */
        .bg-primary-soft {
            background: rgba(13, 110, 253, 0.1);
        }

        /* Glass Buttons */
        .btn-edit-glass {
            background: rgba(255, 193, 7, 0.1);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.2);
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 6px 14px;
        }

        .btn-edit-glass:hover {
            background: #ffc107;
            color: #fff;
        }

        .btn-delete-glass {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 6px 14px;
        }

        .btn-delete-glass:hover {
            background: #dc3545;
            color: #fff;
        }

        .glass-alert {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
        }

        /* Hover Row */
        .table-hover tbody tr:hover {
            background: rgba(13, 110, 253, 0.02);
        }
    </style>
@endsection
