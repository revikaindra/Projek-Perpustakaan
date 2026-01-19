@extends('layouts.app')

@section('content')
    <div class="p-4" style="min-height: 100vh;">
        <div class="container-fluid animate-fade-in">

            {{-- Header Page --}}
            <div class="mb-4">
                <h3 class="fw-bold text-primary mb-1">
                    <i class="fa-solid fa-hand-holding-hand me-2"></i>Transaksi Peminjaman
                </h3>
                <p class="text-muted small">Input data peminjaman buku dengan cepat dan akurat.</p>
            </div>

            <div class="card border-0 shadow-sm luxury-card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf
                        <div class="row g-4 justify-content-center">

                            {{-- Sisi Kiri: Form Input --}}
                            <div class="col-lg-7">
                                <div class="row g-4">
                                    {{-- Pilih Anggota --}}
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-uppercase small text-secondary">Pilih
                                            Anggota</label>
                                        <select name="anggota_id" class="form-select select2-anggota custom-field" required>
                                            <option value="">-- Cari Nama Anggota --</option>
                                            @foreach ($anggota as $a)
                                                <option value="{{ $a->id_anggota }}">{{ $a->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Pilih Koleksi Buku --}}
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-uppercase small text-secondary">Cari & Pilih
                                            Buku</label>
                                        <select name="buku_id[]" id="buku_id"
                                            class="form-control select2-buku custom-field" multiple="multiple"
                                            style="width: 100%;" required>
                                        </select>
                                        <div class="form-text text-primary small">
                                            <i class="fas fa-info-circle me-1"></i> Durasi pinjam otomatis bertambah 2
                                            hari/buku.
                                        </div>
                                    </div>

                                    {{-- Tanggal Pinjam --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-uppercase small text-secondary">Tanggal
                                            Pinjam</label>
                                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                                            class="form-control custom-field" value="{{ date('Y-m-d') }}" required readonly>
                                    </div>

                                    {{-- Batas Kembali --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-uppercase small text-secondary">Batas Kembali
                                            (Otomatis)</label>
                                        <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                                            class="form-control custom-field bg-light-info" required readonly
                                            placeholder="Pilih buku dulu...">
                                    </div>

                                    {{-- Tombol --}}
                                    <div class="mt-5 d-flex gap-2">
                                        <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm fw-bold">
                                            Proses Pinjam
                                        </button>
                                        <a href="{{ route('peminjaman.index') }}"
                                            class="btn btn-light px-4 rounded-pill border fw-semibold text-muted">
                                            Batal
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Sisi Kanan: Summary Box --}}
                            <div class="col-lg-4 offset-lg-1">
                                <div class="rule-box p-4 rounded-4 h-100 shadow-sm">
                                    <div class="text-center mb-4">
                                        <div class="icon-circle shadow-sm mb-3 mx-auto">
                                            <i class="fas fa-shield-alt text-primary fa-lg"></i>
                                        </div>
                                        <h6 class="fw-bold">Ringkasan Aturan</h6>
                                    </div>
                                    <div class="small text-muted">
                                        <div class="d-flex mb-3">
                                            <i class="fas fa-clock text-primary me-3 mt-1"></i>
                                            <span><strong>Durasi:</strong> 1 Buku = 2 Hari masa pinjam.</span>
                                        </div>
                                        <div class="d-flex mb-3">
                                            <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                            <span>Maksimal peminjaman 3 buku sekaligus.</span>
                                        </div>
                                        <div class="d-flex">
                                            <i class="fas fa-exclamation-triangle text-warning me-3 mt-1"></i>
                                            <span>Keterlambatan dikenakan denda sesuai aturan berlaku.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.select2-anggota').select2({
                    theme: 'bootstrap-5',
                    placeholder: "-- Pilih Anggota --",
                    allowClear: true
                });

                $('.select2-buku').select2({
                    theme: 'bootstrap-5',
                    placeholder: " Ketik judul buku...",
                    allowClear: true,
                    minimumInputLength: 1,
                    ajax: {
                        url: "{{ route('admin.buku.select') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });

                // 3. FUNGSI HITUNG OTOMATIS TANGGAL KEMBALI
                function hitungTanggalKembali() {
                    let selectedBooks = $('#buku_id').val(); 
                    let jumlahBuku = selectedBooks ? selectedBooks.length : 0;
                    let tglPinjamVal = $('#tanggal_pinjam').val();

                    if (!tglPinjamVal) return;

                    let date = new Date(tglPinjamVal);
                    let tambahanHari = jumlahBuku * 2; // Aturan: 1 buku = 2 hari

                    if (tambahanHari > 0) {
                        date.setDate(date.getDate() + tambahanHari);

                        let year = date.getFullYear();
                        let month = ("0" + (date.getMonth() + 1)).slice(-2);
                        let day = ("0" + date.getDate()).slice(-2);

                        $('#tanggal_kembali').val(`${year}-${month}-${day}`);
                    } else {
                        $('#tanggal_kembali').val('');
                    }
                }

                $('#buku_id').on('change', function() {
                    hitungTanggalKembali();
                });

                $(document).on('select2:open', () => {
                    document.querySelector('.select2-search__field').focus();
                });
            });
        </script>
    @endpush

    <style>
        .bg-light-info {
            background-color: #f0f7ff !important;
            font-weight: bold;
            color: #0d6efd;
        }

        .luxury-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 25px;
        }

        .custom-field {
            min-height: 48px;
            border-radius: 12px;
            border: 1px solid #e0e6ed;
        }

        .rule-box {
            background: #f8fbff;
            border: 1px dashed #cfe2ff;
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection
