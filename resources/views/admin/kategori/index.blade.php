@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">🏷️ Data Kategori</h3>
                <p class="text-muted small">Kelola klasifikasi topik untuk memudahkan organisasi buku.</p>
            </div>
            <a href="{{ route('kategori.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fas fa-plus-circle me-2"></i>Tambah Kategori
            </a>
        </div>

        @if (session('success'))
            <div class="alert glass-alert border-0 shadow-sm rounded-4 mb-4 animate-fade-in">
                <div class="d-flex align-items-center text-success">
                    <i class="fas fa-check-circle me-3 fa-lg"></i>
                    <span class="fw-bold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm glass-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="glass-thead">
                        <tr>
                            <th class="ps-4 py-3 text-primary small fw-bold border-0" width="10%">NO</th>
                            <th class="py-3 text-primary small fw-bold border-0">NAMA KATEGORI</th>
                            <th class="py-3 text-primary small fw-bold border-0 text-center">JUMLAH KOLEKSI</th>
                            <th class="pe-4 py-3 text-primary small fw-bold border-0 text-end" width="20%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategori as $k)
                            <tr class="border-bottom-0">
                                <td class="ps-4 mt-2">
                                    <span class="text-muted fw-bold">#{{ $loop->iteration }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-tiny-box me-3">
                                            <i class="fas fa-tag text-info"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $k->nama_kategori }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-light text-dark px-3 py-2 border">
                                        {{ $k->buku_count }} Buku
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('kategori.edit', $k->id_kategori) }}"
                                            class="btn-action-glass edit" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form action="{{ route('kategori.destroy', $k->id_kategori) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-action-glass delete"
                                                onclick="return confirm('Hapus kategori ini?')" title="Hapus">
                                                <i class="fas fa-trash"></i>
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
        .glass-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
        }

        .glass-thead {
            background: rgba(13, 110, 253, 0.05);
            letter-spacing: 0.5px;
        }

        .icon-tiny-box {
            width: 35px;
            height: 35px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
        }

        .btn-action-glass {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: none;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-action-glass.edit {
            background: rgba(255, 193, 7, 0.15);
            color: #856404;
        }

        .btn-action-glass.edit:hover {
            background: #ffc107;
            color: white;
        }

        .btn-action-glass.delete {
            background: rgba(220, 53, 69, 0.15);
            color: #dc3545;
        }

        .btn-action-glass.delete:hover {
            background: #dc3545;
            color: white;
        }

        .glass-alert {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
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
