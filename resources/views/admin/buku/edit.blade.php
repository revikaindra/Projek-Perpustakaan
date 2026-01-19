@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        {{-- Header --}}
        <div class="mb-4">
            <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">✏️ Edit Data Buku</h3>
            <p class="text-muted small">Perbarui informasi koleksi buku perpustakaan Anda.</p>
        </div>

        {{-- Glass Card Form --}}
        <div class="card border-0 shadow-sm glass-card p-4 p-md-5">
            <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    {{-- Kolom Kiri: Informasi Utama --}}
                    <div class="col-lg-7">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark small">JUDUL BUKU</label>
                                <input type="text" name="judul" class="form-control custom-input"
                                    value="{{ $buku->judul }}" required placeholder="Masukkan judul lengkap">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">PENULIS</label>
                                <input type="text" name="penulis" class="form-control custom-input"
                                    value="{{ $buku->penulis }}" required placeholder="Nama pengarang">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">KATEGORI</label>
                                <select name="kategori_id" class="form-select custom-input" required>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id_kategori }}"
                                            {{ $buku->kategori_id == $k->id_kategori ? 'selected' : '' }}>
                                            {{ $k->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">TAHUN TERBIT</label>
                                <input type="number" name="tahun_terbit" class="form-control custom-input"
                                    value="{{ $buku->tahun_terbit }}" required placeholder="Contoh: 2024">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small">STOK BUKU</label>
                                <input type="number" name="stok" class="form-control custom-input"
                                    value="{{ $buku->stok }}" required placeholder="Jumlah ekslempar">
                            </div>

                            <div class="col-12 mt-4 d-none d-lg-block">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                                </button>
                                <a href="{{ route('buku.index') }}"
                                    class="btn btn-light rounded-pill px-4 ms-2 fw-semibold text-muted">Batal</a>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Media & Sinopsis --}}
                    <div class="col-lg-5">
                        <div class="mb-4 text-center text-lg-start">
                            <label class="form-label fw-bold text-dark small d-block text-uppercase">Cover Saat Ini</label>
                            <div class="edit-cover-preview mx-auto mx-lg-0 mb-3">
                                @if ($buku->cover)
                                    <img src="{{ asset('storage/' . $buku->cover) }}" id="preview-img"
                                        class="rounded-3 shadow-sm border">
                                @else
                                    <div
                                        class="no-preview rounded-3 border d-flex align-items-center justify-content-center">
                                        <i class="fas fa-image fa-3x text-light"></i>
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="cover" class="form-control form-control-sm custom-input"
                                onchange="previewImage(this)">
                            <small class="text-muted" style="font-size: 0.7rem;">Format: JPG, PNG. Maks 2MB. Kosongkan jika
                                tidak ingin mengganti cover.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark small">SINOPSIS</label>
                            <textarea name="sinopsis" class="form-control custom-input" rows="5" required
                                placeholder="Tuliskan ringkasan cerita buku...">{{ $buku->sinopsis }}</textarea>
                        </div>
                    </div>

                    {{-- Tombol untuk Mobile View --}}
                    <div class="col-12 d-lg-none mt-4 text-center">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 mb-2 py-3 fw-bold">Update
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
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.5);
            transition: 0.3s;
        }

        .custom-input:focus {
            background: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }

        /* Cover Preview Styling */
        .edit-cover-preview {
            width: 140px;
            height: 190px;
            position: relative;
        }

        .edit-cover-preview img,
        .no-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-preview {
            background: #f8f9fa;
            color: #dee2e6;
        }

        .form-label {
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
    </style>

    <script>
        // Fungsi untuk preview gambar sebelum upload
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-img').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
