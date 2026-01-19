@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        <div class="mb-4">
            <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">🏷️ Tambah Kategori</h3>
            <p class="text-muted small">Kelola klasifikasi buku untuk memudahkan pencarian koleksi.</p>
        </div>

        <div class="card border-0 shadow-sm glass-card p-4 p-md-5">
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf

                <div class="row g-5 align-items-center">
                    <div class="col-lg-7">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">NAMA KATEGORI</label>
                            <input type="text" name="nama_kategori" class="form-control custom-input"
                                placeholder="Contoh: Teknologi, Fiksi Ilmiah, Psikologi..." required>
                            <div class="form-text mt-2 small text-muted italic">
                                * Gunakan nama yang singkat dan jelas untuk mempermudah pengelompokan.
                            </div>
                        </div>

                        <div class="mt-5 d-none d-lg-block">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                <i class="fas fa-check-circle me-2"></i>Simpan Kategori
                            </button>
                            <a href="{{ route('kategori.index') }}"
                                class="btn btn-light rounded-pill px-4 ms-2 fw-semibold text-muted">Batal</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="info-visual-box p-4 rounded-4 text-center">
                            <div class="icon-circle mb-3 mx-auto">
                                <i class="fas fa-layer-group text-primary fa-2x"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-2">Manajemen Kategori</h6>
                            <p class="text-muted small mb-0">
                                Menambahkan kategori akan membantu pengunjung menemukan buku yang relevan berdasarkan topik
                                yang mereka minati.
                            </p>
                        </div>
                    </div>

                    <div class="col-12 d-lg-none mt-4 text-center">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 mb-2 py-3 fw-bold">Simpan
                            Kategori</button>
                        <a href="{{ route('kategori.index') }}"
                            class="btn btn-light rounded-pill w-100 py-3 fw-semibold text-muted">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 30px;
        }

        .custom-input {
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 12px 18px;
            background: rgba(255, 255, 255, 0.5);
            font-size: 1rem;
            transition: 0.3s ease;
        }

        .custom-input:focus {
            background: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }

        .info-visual-box {
            background: rgba(13, 110, 253, 0.03);
            border: 1px dashed rgba(13, 110, 253, 0.2);
        }

        .icon-circle {
            width: 70px;
            height: 70px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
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
