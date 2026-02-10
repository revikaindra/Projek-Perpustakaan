@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4 animate-fade-in">
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div class="d-flex align-items-center">
                <a href="{{ route('laporan.index') }}"
                    class="btn bg-white border-0 shadow-sm rounded-circle me-3 d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px;">
                    <i class="fas fa-arrow-left text-primary"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0" style="color:#1f3c4d">Laporan Pengembalian</h3>
                    <p class="text-muted small mb-0">Rekapitulasi data buku yang telah dikembalikan dan total denda.</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                    <i class="fas fa-print me-1"></i> Cetak Laporan
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
            <div class="card-body">
                <form method="GET" action="{{ route('laporan.pengembalian') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Cari Anggota</label>
                        <input type="text" name="cari" value="{{ request('cari') }}"
                            class="form-control bg-light border-0" placeholder="Nama atau ID...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Dari Tanggal</label>
                        <input type="date" name="dari" value="{{ request('dari') }}"
                            class="form-control bg-light border-0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Sampai Tanggal</label>
                        <input type="date" name="sampai" value="{{ request('sampai') }}"
                            class="form-control bg-light border-0">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill flex-grow-1 shadow-sm">
                            <i class="fas fa-sync-alt me-1"></i> Update Data
                        </button>
                        <a href="{{ route('laporan.pengembalian') }}" class="btn btn-light px-3 rounded-pill border">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8fbff; border-bottom: 2px solid #eef2f7;">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small fw-bold" width="50">NO</th>
                            <th class="py-3 text-secondary small fw-bold">ANGGOTA</th>
                            <th class="py-3 text-secondary small fw-bold">RIWAYAT TANGGAL</th>
                            <th class="py-3 text-secondary small fw-bold">BUKU KEMBALI & KONDISI</th>
                            <th class="py-3 text-secondary small fw-bold text-center">DENDA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengembalian as $item)
                            <tr>
                                <td class="ps-4 text-muted fw-bold">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->peminjaman->anggota->nama ?? 'N/A' }}</div>
                                    <span class="badge bg-light text-secondary border fw-normal" style="font-size: 10px;">
                                        ID: {{ $item->peminjaman->anggota->id_anggota ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small mb-1">
                                        <span class="text-muted" style="width: 60px; display:inline-block">Pinjam:</span>
                                        <span
                                            class="fw-semibold">{{ \Carbon\Carbon::parse($item->peminjaman->tanggal_pinjam)->format('d M Y') }}</span>
                                    </div>
                                    <div class="small">
                                        <span class="text-muted" style="width: 60px; display:inline-block">Kembali:</span>
                                        <span
                                            class="fw-semibold text-success">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-2">
                                        @foreach ($item->peminjaman->detail as $detail)
                                            <div class="d-flex align-items-center justify-content-between bg-light rounded-3 p-2">
                                                <div>
                                                    <i class="fas fa-book-reader me-1 text-primary"></i>
                                                    <span class="fw-semibold">{{ $detail->buku->judul ?? 'Buku dihapus' }}</span>
                                                    <span class="text-muted small">({{ $detail->jumlah }})</span>
                                                </div>
                                                <div>
                                                    @if ($detail->kondisi === 'baik')
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">
                                                            <i class="fas fa-check-circle me-1"></i>Baik
                                                        </span>
                                                    @elseif ($detail->kondisi === 'rusak')
                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill small">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>Rusak
                                                            @if($detail->denda_kondisi > 0)
                                                                <br><small class="text-muted">Rp {{ number_format($detail->denda_kondisi, 0, ',', '.') }}</small>
                                                            @endif
                                                        </span>
                                                    @elseif ($detail->kondisi === 'hilang')
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small">
                                                            <i class="fas fa-times-circle me-1"></i>Hilang
                                                            @if($detail->denda_kondisi > 0)
                                                                <br><small class="text-muted">Rp {{ number_format($detail->denda_kondisi, 0, ',', '.') }}</small>
                                                            @endif
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded-pill small">-</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="text-center">
                                    @php
                                        $totalDenda = ($item->denda ?? 0) + ($item->denda_kondisi ?? 0);
                                    @endphp
                                    @if ($totalDenda > 0)
                                        <div class="denda-tag shadow-sm">
                                            <span class="small">Rp</span> {{ number_format($totalDenda, 0, ',', '.') }}
                                        </div>
                                        @if ($item->denda > 0 && $item->denda_kondisi > 0)
                                            <div class="small text-muted mt-1">
                                                Terlambat: Rp {{ number_format($item->denda, 0, ',', '.') }}<br>
                                                Kondisi: Rp {{ number_format($item->denda_kondisi, 0, ',', '.') }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 rounded-pill py-2">
                                            <i class="fas fa-check-circle me-1"></i> Lunas
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="opacity-25 mb-3"><i class="fas fa-search fa-3x"></i></div>
                                    <h6 class="text-muted">Data pengembalian tidak ditemukan</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .badge-buku {
            background: #ffffff;
            color: #198754;
            border: 1px solid #d1e7dd;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
        }

        .denda-tag {
            background: #fff5f5;
            color: #e03131;
            border: 1px solid #ffc9c9;
            padding: 5px 12px;
            border-radius: 10px;
            font-weight: bold;
        }

        @media print {

            .sidebar,
            .navbar,
            .btn,
            form,
            .btn-white {
                display: none !important;
            }
        }
    </style>
@endsection
