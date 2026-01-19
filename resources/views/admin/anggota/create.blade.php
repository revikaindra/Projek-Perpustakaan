@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Card dengan gaya Glassmorphism --}}
            <div class="card border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(15px); border-radius: 20px;">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h4 class="fw-bold text-primary mb-0">Tambah Anggota Baru</h4>
                    <p class="text-muted small">Silakan lengkapi data anggota di bawah ini.</p>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('anggota.store') }}" method="POST" id="formTambahAnggota">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control rounded-3 glass-input @error('nama') is-invalid @enderror" placeholder="Nama lengkap..." value="{{ old('nama') }}" required>
                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control rounded-3 glass-input @error('email') is-invalid @enderror" placeholder="contoh@mail.com" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control rounded-3 glass-input @error('password') is-invalid @enderror" required minlength="5" placeholder="Minimal 5 karakter">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">No HP</label>
                                <input type="text" name="no_hp" class="form-control rounded-3 glass-input @error('no_hp') is-invalid @enderror" placeholder="0812..." value="{{ old('no_hp') }}" required>
                                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control rounded-3 glass-input @error('alamat') is-invalid @enderror" rows="3" placeholder="Alamat lengkap domisili..." required>{{ old('alamat') }}</textarea>
                            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status Aktif</label>
                            <select name="status_aktif" class="form-select rounded-3 glass-input" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill w-15 mb-2 py-3 fw-bold">
                                <i class="fas fa-save me-1"></i> Simpan Anggota
                            </button>
                            <a href="{{ route('anggota.index') }}" class="btn btn-light px-4 rounded-pill border">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 Script --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // 1. Alert Sukses dari Session
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            borderRadius: '20px'
        });
    @endif

    // 2. Alert Error Validasi
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Ada kesalahan pada inputan Anda. Silakan cek kembali.',
            confirmButtonColor: '#d33'
        });
    @endif
</script>

<style>
    .glass-input {
        background: rgba(255, 255, 255, 0.5) !important;
        border: 1px solid rgba(0, 0, 0, 0.1) !important;
        transition: 0.3s;
    }
    .glass-input:focus {
        background: rgba(255, 255, 255, 0.8) !important;
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1) !important;
    }
</style>
@endsection