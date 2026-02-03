@extends('layouts.app')

@section('content')
    <div class="container py-4 animate-fade-in">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1" style="letter-spacing: -1px;"> Manajemen Event</h3>
                <p class="text-muted small">Kelola jadwal kegiatan dan publikasi acara perpustakaan.</p>
            </div>
            <a href="{{ route('event.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="fas fa-plus-circle me-2"></i>Tambah Event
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
                            <th class="ps-4 py-3 text-primary small fw-bold border-0">POSTER</th>
                            <th class="py-3 text-primary small fw-bold border-0">DETAIL ACARA</th>
                            <th class="py-3 text-primary small fw-bold border-0 text-center">WAKTU & LOKASI</th>
                            <th class="py-3 text-primary small fw-bold border-0 text-center">STATUS</th>
                            <th class="pe-4 py-3 text-primary small fw-bold border-0 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $e)
                            <tr class="border-bottom-0">
                                <td class="ps-4">
                                    <div class="poster-thumbnail shadow-sm">
                                        @if ($e->gambar)
                                            <img src="{{ asset('storage/' . $e->gambar) }}" class="rounded-3">
                                        @else
                                            <div
                                                class="no-poster rounded-3 d-flex align-items-center justify-content-center">
                                                <i class="fas fa-image text-muted opacity-50"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-0" style="font-size: 1rem;">{{ $e->judul }}</div>
                                    <p class="text-muted small mb-0 text-truncate" style="max-width: 250px;">
                                        {{ Str::limit($e->deskripsi, 50) }}
                                    </p>
                                </td>
                                <td class="text-center">
                                    <div class="small fw-bold text-dark mb-1">
                                        <i class="fas fa-calendar-day text-primary me-1"></i>
                                        {{ \Carbon\Carbon::parse($e->tanggal_mulai)->format('d M Y') }}
                                    </div>
                                    <div class="text-muted small">
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $e->lokasi }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusClass =
                                            [
                                                'active' => 'bg-success-soft text-success',
                                                'selesai' => 'bg-secondary-soft text-muted',
                                                'batal' => 'bg-danger-soft text-danger',
                                            ][$e->status] ?? 'bg-light text-dark';
                                    @endphp
                                    <span class="badge rounded-pill {{ $statusClass }} px-3 py-2 text-uppercase fw-bold"
                                        style="font-size: 0.7rem;">
                                        {{ $e->status }}
                                    </span>
                                </td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('event.edit', $e->id) }}" class="btn btn-sm btn-pill-edit">
                                            Edit
                                        </a>
                                        <form action="{{ route('event.destroy', $e->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-pill-delete"
                                                onclick="return confirm('Hapus event ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/blue/calendar.svg" style="width: 120px;"
                                        class="mb-3 opacity-50">
                                    <p class="text-muted">Belum ada event yang dijadwalkan.</p>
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

        .poster-thumbnail {
            width: 60px;
            height: 80px;
            overflow: hidden;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .poster-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-poster {
            height: 100%;
            background: #eee;
        }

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

        .bg-success-soft {
            background: rgba(25, 135, 84, 0.1);
        }

        .bg-danger-soft {
            background: rgba(220, 53, 69, 0.1);
        }

        .bg-secondary-soft {
            background: rgba(108, 117, 125, 0.1);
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
