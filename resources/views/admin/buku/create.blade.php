@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        {{-- Header --}}
        <div class="mb-4 text-center text-lg-start">
            <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">➕ Tambah Koleksi Buku</h3>
            <p class="text-muted small">Lengkapi formulir di bawah untuk menambah buku baru ke perpustakaan.</p>
        </div>

        {{-- Glass Card Form --}}
        <div class="card border-0 shadow-sm glass-card p-4 p-md-5">
            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    {{-- Kolom Kiri: Informasi Teknis --}}
                    <div class="col-lg-7">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark small">JUDUL BUKU</label>
                                <input type="text" name="judul" class="form-control custom-input"
                                    placeholder="Contoh: Laskar Pelangi" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">PENULIS</label>
                                <input type="text" name="penulis" class="form-control custom-input"
                                    placeholder="Nama penulis" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">KATEGORI</label>
                                <select name="kategori_id" class="form-select custom-input" required>
                                    <option value="" disabled selected>Pilih kategori...</option>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">TAHUN TERBIT</label>
                                <input type="number" name="tahun_terbit" class="form-control custom-input"
                                    placeholder="Tahun" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">STOK AWAL</label>
                                <input type="number" name="stok" class="form-control custom-input" placeholder="Jumlah"
                                    required>
                            </div>

                            <div class="col-12 mt-4 d-none d-lg-block">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                    <i class="fas fa-save me-2"></i>Simpan Buku
                                </button>
                                <a href="{{ route('buku.index') }}"
                                    class="btn btn-light rounded-pill px-4 ms-2 fw-semibold text-muted">Batal</a>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Media & Sinopsis --}}
                    <div class="col-lg-5">
                        <div class="mb-4 text-center text-lg-start">
                            <label class="form-label fw-bold text-dark small d-block text-uppercase">Preview Cover</label>
                            <div class="create-cover-preview mx-auto mx-lg-0 mb-3 border">
                                <img id="preview-img" src="" class="rounded-3 shadow-sm d-none">
                                <div id="placeholder-preview"
                                    class="no-preview rounded-3 d-flex flex-column align-items-center justify-content-center">
                                    <i class="fas fa-cloud-upload-alt fa-3x mb-2"></i>
                                    <span class="small fw-semibold">Belum ada foto</span>
                                </div>
                            </div>
                            <input type="file" name="cover" class="form-control form-control-sm custom-input"
                                onchange="previewImage(this)">
                            <small class="text-muted" style="font-size: 0.7rem;">Format: JPG, PNG. Maks 2MB.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark small">SINOPSIS BUKU</label>
                            <textarea name="sinopsis" class="form-control custom-input" rows="5"
                                placeholder="Tuliskan ringkasan singkat tentang isi buku..." required></textarea>
                        </div>
                    </div>

                    {{-- Tombol untuk Mobile View --}}
                    <div class="col-12 d-lg-none mt-4 text-center">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 mb-2 py-3 fw-bold">Simpan
                            Data</button>
                        <a href="{{ route('buku.index') }}"
                            class="btn btn-light rounded-pill w-100 py-3 fw-semibold text-muted">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Glass Effect Container */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 30px;
        }

        /* Input Styling */
        .custom-input {
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.5);
            transition: 0.3s ease;
        }

        .custom-input:focus {
            background: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }

        /* Cover Preview Styling */
        .create-cover-preview {
            width: 140px;
            height: 190px;
            border-radius: 15px;
            overflow: hidden;
            background: #fdfdfd;
            position: relative;
        }

        .create-cover-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-preview {
            height: 100%;
            background: rgba(0, 0, 0, 0.02);
            color: #adb5bd;
        }

        .form-label {
            letter-spacing: 0.5px;
            margin-bottom: 8px;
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

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview-img');
            const placeholder = document.getElementById('placeholder-preview');

            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    placeholder.classList.add('d-none');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
