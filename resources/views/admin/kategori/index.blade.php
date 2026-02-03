@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        {{-- Header Section --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">Data Kategori</h3>
                <p class="text-muted small">Kelola klasifikasi topik untuk memudahkan organisasi buku.</p>
            </div>
            <a href="{{ route('kategori.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fas fa-plus-circle me-2"></i>Tambah Kategori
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
                            <th class="ps-4 py-3 text-primary small fw-bold border-0" width="10%">NO</th>
                            <th class="py-3 text-primary small fw-bold border-0">NAMA KATEGORI</th>
                            <th class="py-3 text-primary small fw-bold border-0 text-center">JUMLAH KOLEKSI</th>
                            <th class="pe-4 py-3 text-primary small fw-bold border-0 text-center" width="20%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategori as $k)
                            <tr class="border-bottom-0">
                                <td class="ps-4">
                                    <span class="text-muted fw-bold">#{{ $loop->iteration }}</span>
                                </td>
                                <td>
                                    {{-- Ikon dihapus, hanya menyisakan teks nama kategori --}}
                                    <span class="fw-bold text-dark ms-1">{{ $k->nama_kategori }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-light text-dark px-3 py-2 border">
                                        {{ $k->buku_count }} Buku
                                    </span>
                                </td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('kategori.edit', $k->id_kategori) }}"
                                            class="btn btn-sm btn-pill-edit">
                                            Edit
                                        </a>
                                        <form action="{{ route('kategori.destroy', $k->id_kategori) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-pill-delete"
                                                onclick="return confirm('Hapus kategori ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted small italic">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        /* Glass Card Effect */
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

        /* Pill Action Buttons */
        .btn-pill-edit {
            background-color: #fff9e6 !important;
            color: #856404 !important;
            border: 1px solid #ffeeba !important;
            border-radius: 50px !important;
            padding: 5px 20px !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-pill-edit:hover {
            background-color: #ffc107 !important;
            color: #fff !important;
            transform: translateY(-1px);
        }

        .btn-pill-delete {
            background-color: #fff0f1 !important;
            color: #dc3545 !important;
            border: 1px solid #ffdbde !important;
            border-radius: 50px !important;
            padding: 5px 20px !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            transition: all 0.2s ease;
        }

        .btn-pill-delete:hover {
            background-color: #dc3545 !important;
            color: #fff !important;
            transform: translateY(-1px);
        }

        .glass-alert {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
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
