@extends('layouts.app')

@section('content')
    <div class="dashboard-container">
        <div class="mb-4">
            <h2 class="dashboard-title">Pengaturan Profil</h2>
            <p class="dashboard-sub">Kelola identitas akun Anda di Sistem Litera.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4"
                        style="background-color: #e8f8f1; color: #198754;">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header py-4 px-4 d-flex align-items-center justify-content-between"
                        style="background: linear-gradient(90deg, #e8f4ff, #ffffff); border-bottom: 2px solid #c7e9f3;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="brand-icon"
                                style="background: #ffffff; padding: 12px; border-radius: 14px; border: 1px solid #bdd8ff;">
                                <i class="fas fa-user-edit" style="color: #2b6da8; font-size: 24px;"></i>
                            </div>
                            <div>
                                <h4 class="mb-0" style="color: #2b6da8; font-weight: 800;">{{ $user->name }}</h4>
                                <p class="mb-0 text-muted small">ID Anggota: <span
                                        class="fw-bold">{{ $user->id_anggota ?? '-' }}</span></p>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-3 py-2"
                            style="background: #e6f4ff; color: #2b6da8; border: 1px solid #bdd8ff;">
                            <i class="fas fa-shield-alt me-1"></i> {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    <div class="card-body p-4 p-lg-5" style="background-color: #ffffff;">
                        <form action="{{ route('anggota.profil.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                <div class="col-12">
                                    <h6 class="mb-3" style="color: #005f7d; font-weight: 700;">Informasi Dasar</h6>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-600" style="color: #4f6f8f;">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light"
                                            style="border-radius: 12px 0 0 12px;">
                                            <i class="fas fa-signature text-muted"></i>
                                        </span>
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            style="border: 1px solid #e6f6fa; border-radius: 0 12px 12px 0; padding: 12px;"
                                            value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-600" style="color: #4f6f8f;">Alamat Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light"
                                            style="border-radius: 12px 0 0 12px;">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            style="border: 1px solid #e6f6fa; border-radius: 0 12px 12px 0; padding: 12px;"
                                            value="{{ old('email', $user->email) }}" placeholder="email@contoh.com">
                                    </div>
                                </div>

                                <div class="col-12 mt-5">
                                    <h6 class="mb-1" style="color: #005f7d; font-weight: 700;">Ganti Password</h6>
                                    <p class="text-muted small mb-3">Biarkan kosong jika tidak ingin mengubah password.</p>
                                </div>

                                <div class="col-md-6 mt-0">
                                    <label class="form-label fw-600" style="color: #4f6f8f;">Password Baru</label>
                                    <input type="password" name="password" class="form-control"
                                        style="border: 1px solid #e6f6fa; border-radius: 12px; padding: 12px;"
                                        placeholder="Minimal 8 karakter">
                                </div>

                                <div class="col-md-6 mt-0">
                                    <label class="form-label fw-600" style="color: #4f6f8f;">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        style="border: 1px solid #e6f6fa; border-radius: 12px; padding: 12px;"
                                        placeholder="Ulangi password baru">
                                </div>

                                <div class="col-12 mt-5 text-end">
                                    <hr class="mb-4" style="border-color: #c7e9f3; opacity: 0.5;">
                                    <button type="submit" class="btn btn-primary-custom px-5 shadow-sm"
                                        style="height: 50px;">
                                        <i class="fas fa-check-circle me-2"></i> Perbarui Profil Saya
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-4 d-flex align-items-center justify-content-between shadow-sm"
                    style="background: #ffffff; border: 1px solid #c7e9f3;">
                    <div class="text-center flex-grow-1 border-end">
                        <p class="mb-0 text-muted small">Status Akun</p>
                        <span class="fw-bold text-success"><i class="fas fa-circle style="font-size: 8px;"></i> Aktif</span>
                    </div>
                    <div class="text-center flex-grow-1 border-end">
                        <p class="mb-0 text-muted small">Bergabung Sejak</p>
                        <span class="fw-bold" style="color: #2b6da8;">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="text-center flex-grow-1">
                        <p class="mb-0 text-muted small">Tipe Akses</p>
                        <span class="fw-bold" style="color: #2b6da8;">{{ strtoupper($user->role) }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
