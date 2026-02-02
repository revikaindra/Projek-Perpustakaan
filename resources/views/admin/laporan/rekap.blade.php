@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4 animate-fade-in">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div class="d-flex align-items-center">
                <a href="{{ route('laporan.index') }}" class="btn-back-white me-3" title="Kembali">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0" style="color:#1f3c4d">Rekap Aktivitas Perpustakaan</h3>
                    <p class="text-muted small mb-0">Analisis statistik bulanan dan performa sirkulasi buku.</p>
                </div>
            </div>
        </div>

        {{-- Filter Periode --}}
        <div class="card border-0 shadow-sm mb-4 rounded-4">
            <div class="card-body p-3">
                <form class="row g-2">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i
                                    class="fas fa-calendar-alt text-primary"></i></span>
                            <select name="bulan" class="form-select border-0 bg-light">
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i
                                    class="fas fa-thumbtack text-primary"></i></span>
                            <input type="number" name="tahun" value="{{ $tahun }}"
                                class="form-control border-0 bg-light" placeholder="Tahun">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary w-100 rounded-3 shadow-sm">
                            <i class="fas fa-filter me-1"></i> Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Statistik Cards --}}
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stats-icon bg-primary-soft me-3">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <div>
                            <p class="text-muted small fw-bold mb-0">TOTAL PEMINJAMAN</p>
                            <h2 class="fw-black mb-0">{{ $totalPeminjaman }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stats-icon bg-success-soft me-3">
                            <i class="fas fa-undo"></i>
                        </div>
                        <div>
                            <p class="text-muted small fw-bold mb-0">PENGEMBALIAN</p>
                            <h2 class="fw-black mb-0">{{ $totalPengembalian }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stats-icon bg-danger-soft me-3">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div>
                            <p class="text-muted small fw-bold mb-0">TOTAL DENDA</p>
                            {{-- Perbaikan: Menggunakan ceil() untuk membulatkan angka desimal ganjil --}}
                            <h2 class="fw-black mb-0 text-danger">Rp {{ number_format(ceil($totalDenda), 0, ',', '.') }}
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Grafik --}}
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold text-dark"><i class="fas fa-chart-line me-2 text-primary"></i>Tren Peminjaman
                            Bulanan</h5>
                    </div>
                    <div class="card-body p-4">
                        <canvas id="chartAktivitas" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            {{-- Tabel Ranking --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold"><i class="fas fa-trophy me-2 text-warning"></i>Buku Terpopuler</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 rounded-start">Judul Buku</th>
                                    <th class="border-0 rounded-end text-center">Pinjam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bukuTerbanyak as $b)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $b->judul }}</td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-primary-subtle text-primary rounded-pill px-3">{{ $b->total }}
                                                kali</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold"><i class="fas fa-user-check me-2 text-success"></i>Anggota Paling Aktif</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 rounded-start">Nama Anggota</th>
                                    <th class="border-0 rounded-end text-center">Total Pinjam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($anggotaAktif as $a)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $a->nama }}</td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-success-subtle text-success rounded-pill px-3">{{ $a->total }}
                                                buku</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* (Style tetap sama seperti kode kamu sebelumnya) */
        .btn-back-white {
            width: 40px;
            height: 40px;
            background-color: #ffffff !important;
            color: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .btn-back-white:hover {
            background-color: #3b82f6 !important;
            color: #ffffff !important;
            transform: translateX(-3px);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .bg-primary-soft {
            background: #eef6ff;
            color: #3b82f6;
        }

        .bg-success-soft {
            background: #ecfdf5;
            color: #10b981;
        }

        .bg-danger-soft {
            background: #fff5f5;
            color: #ef4444;
        }

        .fw-black {
            font-weight: 800;
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-in-out;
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

        @media print {

            .sidebar,
            .header,
            footer,
            .btn,
            .btn-back-white,
            form,
            .input-group,
            nav {
                display: none !important;
            }

            body.authenticated main.content,
            main.content,
            body {
                margin-left: 0 !important;
                padding: 0 !important;
                background-color: white !important;
            }

            .container-fluid {
                width: 100% !important;
                max-width: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .card {
                border: 1px solid #eee !important;
                box-shadow: none !important;
                break-inside: avoid;
            }
        }
    </style>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        var ctx = document.getElementById('chartAktivitas').getContext('2d');
        var gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.4)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

        var data = @json(array_values($aktivitas));
        var labels = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Peminjaman',
                    data: data,
                    borderColor: '#3b82f6',
                    backgroundColor: gradient,
                    fill: true,
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: false
                        },
                        // Perbaikan: Memaksa label angka bulat di samping grafik
                        ticks: {
                            precision: 0,
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endsection
