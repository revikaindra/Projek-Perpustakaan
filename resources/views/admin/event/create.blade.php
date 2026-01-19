@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        <div class="mb-4">
            <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">📅 Buat Event Baru</h3>
            <p class="text-muted small">Publikasikan acara perpustakaan agar dapat dilihat oleh seluruh anggota.</p>
        </div>

        
        <div class="card border-0 shadow-sm glass-card p-4 p-md-5">
            <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    {{-- Kolom Kiri: Detail Event --}}
                    <div class="col-lg-7">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark small text-uppercase">Judul Event</label>
                                <input type="text" name="judul" class="form-control custom-input"
                                    placeholder="Contoh: Bedah Buku Malam Jumat" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold text-dark small text-uppercase">Deskripsi Singkat</label>
                                <textarea name="deskripsi" class="form-control custom-input" rows="4" placeholder="Jelaskan detail acara Anda..."
                                    required></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small text-uppercase">Lokasi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 custom-input-icon"><i
                                            class="fas fa-map-marker-alt text-danger"></i></span>
                                    <input type="text" name="lokasi"
                                        class="form-control custom-input border-start-0 ps-0" placeholder="Ruang Baca A"
                                        required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small text-uppercase">Status</label>
                                <select name="status" class="form-select custom-input">
                                    <option value="active">Active</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="batal">Batal</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small text-uppercase">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control custom-input" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small text-uppercase">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control custom-input">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small text-uppercase">Waktu</label>
                                <input type="text" name="waktu" class="form-control custom-input"
                                    placeholder="09:00 - Selesai">
                            </div>
                        </div>

                        <div class="mt-5 d-none d-lg-block">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                <i class="fas fa-paper-plane me-2"></i>Publikasikan Event
                            </button>
                            <a href="{{ route('event.index') }}"
                                class="btn btn-light rounded-pill px-4 ms-2 fw-semibold text-muted">Batal</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="mb-4 text-center text-lg-start">
                            <label class="form-label fw-bold text-dark small d-block text-uppercase text-center">Poster
                                Event</label>
                            <div class="poster-preview-container mx-auto mb-3 border">
                                <img id="poster-img" src="" class="rounded-3 shadow-sm d-none w-100 h-100 shadow-sm"
                                    style="object-fit: cover;">
                                <div id="poster-placeholder"
                                    class="h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                    <i class="fas fa-image fa-3x mb-3 opacity-25"></i>
                                    <p class="small fw-bold mb-0">Klik untuk upload poster</p>
                                    <p style="font-size: 0.6rem;">Rekomendasi 1:1 atau 4:5</p>
                                </div>
                                <input type="file" name="gambar" class="file-input-overlay"
                                    onchange="previewPoster(this)">
                            </div>
                            <p class="text-center text-muted italic" style="font-size: 0.7rem;">Format: JPG, PNG, WEBP.
                                Maksimal 2MB.</p>
                        </div>

                        <div class="info-alert p-3 rounded-4">
                            <div class="d-flex gap-3">
                                <i class="fas fa-info-circle text-primary mt-1"></i>
                                <div class="small">
                                    <strong>Tips:</strong> Event yang berstatus <strong>Active</strong> akan otomatis muncul
                                    di halaman depan pengunjung.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-lg-none mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 mb-2 py-3 fw-bold">Simpan
                            Event</button>
                        <a href="{{ route('event.index') }}"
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
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.5);
            transition: 0.3s;
        }

        .custom-input:focus {
            background: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }

        .poster-preview-container {
            width: 100%;
            max-width: 300px;
            height: 380px;
            background: #fdfdfd;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            border: 2px dashed #dee2e6 !important;
            transition: 0.3s;
        }

        .poster-preview-container:hover {
            border-color: #0d6efd !important;
            background: rgba(13, 110, 253, 0.02);
        }

        .file-input-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .custom-input-icon {
            border-radius: 12px 0 0 12px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            background: white;
        }

        .info-alert {
            background: rgba(13, 110, 253, 0.05);
            border: 1px solid rgba(13, 110, 253, 0.1);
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
        function previewPoster(input) {
            const preview = document.getElementById('poster-img');
            const placeholder = document.getElementById('poster-placeholder');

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
