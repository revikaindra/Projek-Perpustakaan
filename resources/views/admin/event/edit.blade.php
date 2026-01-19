@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        <div class="mb-4">
            <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;">✏️ Perbarui Event</h3>
            <p class="text-muted small">Sesuaikan detail acara dan pantau status publikasi event Anda.</p>
        </div>

        <div class="card border-0 shadow-sm glass-card p-4 p-md-5">
            <form action="{{ route('event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark small text-uppercase">Judul Event</label>
                                <input type="text" name="judul" class="form-control custom-input"
                                    value="{{ $event->judul }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold text-dark small text-uppercase">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control custom-input" rows="4" required>{{ $event->deskripsi }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small text-uppercase">Lokasi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 custom-input-icon text-danger"><i
                                            class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" name="lokasi"
                                        class="form-control custom-input border-start-0 ps-0" value="{{ $event->lokasi }}"
                                        required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small text-uppercase">Status Event</label>
                                <select name="status" class="form-select custom-input">
                                    <option value="active" {{ $event->status == 'active' ? 'selected' : '' }}>🟢 Active</option>
                                    <option value="selesai" {{ $event->status == 'selesai' ? 'selected' : '' }}>⚪ Selesai</option>
                                    <option value="batal" {{ $event->status == 'batal' ? 'selected' : '' }}>🔴 Batal</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small text-uppercase">Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control custom-input"
                                    value="{{ $event->tanggal_mulai }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small text-uppercase">Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control custom-input"
                                    value="{{ $event->tanggal_selesai }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-dark small text-uppercase">Waktu</label>
                                <input type="text" name="waktu" class="form-control custom-input"
                                    value="{{ $event->waktu }}">
                            </div>
                        </div>

                        <div class="mt-5 d-none d-lg-block">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                <i class="fas fa-sync-alt me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('event.index') }}"
                                class="btn btn-light rounded-pill px-4 ms-2 fw-semibold text-muted">Kembali</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="mb-4 text-center">
                            <label class="form-label fw-bold text-dark small d-block text-uppercase mb-3">Poster
                                Event</label>

                            <div class="poster-edit-container mx-auto mb-3 shadow-sm border">
                                <img id="poster-preview" src="{{ $event->gambar ? asset('storage/' . $event->gambar) : '' }}"
                                    class="rounded-3 w-100 h-100 {{ $event->gambar ? '' : 'd-none' }}"
                                    style="object-fit: cover;">

                                <div id="poster-placeholder"
                                    class="h-100 d-flex flex-column align-items-center justify-content-center text-muted {{ $event->gambar ? 'd-none' : '' }}">
                                    <i class="fas fa-cloud-upload-alt fa-3x mb-2 opacity-25"></i>
                                    <span class="small fw-bold">Ganti Poster</span>
                                </div>

                                <input type="file" name="gambar" class="file-input-overlay"
                                    onchange="previewPoster(this)">
                            </div>
                            <p class="text-muted small mb-0 italic" style="font-size: 0.75rem;">Klik pada gambar untuk
                                mengganti poster</p>
                        </div>

                        <div class="status-summary p-4 rounded-4 mt-4">
                            <div class="d-flex align-items-center mb-2">
                                <div
                                    class="dot {{ $event->status == 'active' ? 'bg-success' : ($event->status == 'batal' ? 'bg-danger' : 'bg-secondary') }} me-2">
                                </div>
                                <h6 class="mb-0 fw-bold text-dark">Ringkasan Publikasi</h6>
                            </div>
                            <p class="text-muted small mb-0">Event ini saat ini berstatus
                                <strong>{{ strtoupper($event->status) }}</strong>. Pastikan data tanggal dan waktu sudah
                                akurat sebelum disimpan.</p>
                        </div>
                    </div>

                    <div class="col-12 d-lg-none mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 mb-2 py-3 fw-bold">Update
                            Event</button>
                        <a href="{{ route('event.index') }}"
                            class="btn btn-light rounded-pill w-100 py-3 fw-semibold text-muted">Batal</a>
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
        }

        .custom-input:focus {
            background: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }

        .poster-edit-container {
            width: 100%;
            max-width: 280px;
            height: 360px;
            background: #f8f9fa;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .poster-edit-container:hover {
            transform: scale(1.02);
            border-color: #0d6efd !important;
        }

        .file-input-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 10;
        }

        /* Status Visual */
        .status-summary {
            background: rgba(13, 110, 253, 0.03);
            border: 1px solid rgba(13, 110, 253, 0.1);
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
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
            const preview = document.getElementById('poster-preview');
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
