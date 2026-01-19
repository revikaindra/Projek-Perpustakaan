@extends('layouts.app')

@section('content')
    <div class="p-4" style="min-height: 100vh; background: #f8fafc;">
        <div class="container-fluid">

            {{-- Breadcrumb / Header --}}
            <div class="mb-4">
                <h3 class="fw-bold text-primary mb-1">
                    <i class="fas fa-user-edit me-2"></i>Edit Anggota
                </h3>
                <p class="text-muted small">Perbarui informasi profil anggota Litera Library tanpa mengubah kredensial.</p>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    {{-- Card Form --}}
                    <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-body p-4">
                            <form id="editAnggotaForm" action="{{ route('anggota.update', $anggota->id_anggota) }}"
                                method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    {{-- Nama --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small text-secondary">NAMA LENGKAP</label>
                                        <input type="text" name="nama"
                                            class="form-control rounded-3 @error('nama') is-invalid @enderror"
                                            value="{{ old('nama', $anggota->nama) }}" required>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- No HP --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small text-secondary">NO. TELEPON</label>
                                        <input type="text" name="no_hp"
                                            class="form-control rounded-3 @error('no_hp') is-invalid @enderror"
                                            value="{{ old('no_hp', $anggota->no_hp) }}" required>
                                        @error('no_hp')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Email: Dibuat Readonly agar Admin tidak bisa ubah --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-secondary">EMAIL (TIDAK DAPAT DIUBAH
                                        ADMIN)</label>
                                    <input type="email" class="form-control rounded-3 bg-light"
                                        value="{{ $anggota->email }}" readonly>
                                    <small class="text-muted">Hanya anggota yang dapat mengubah email mereka melalui panel
                                        profil.</small>
                                </div>

                                {{-- Password: Disembunyikan dari Admin --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-secondary">PASSWORD</label>
                                    <input type="text" class="form-control rounded-3 bg-light" placeholder="********"
                                        readonly>
                                    <small class="text-info"><i class="fas fa-lock me-1"></i> Keamanan Terjaga: Password
                                        tidak ditampilkan untuk Admin.</small>
                                </div>

                                {{-- Alamat --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-secondary">ALAMAT LENGKAP</label>
                                    <textarea name="alamat" class="form-control rounded-3 @error('alamat') is-invalid @enderror" rows="3" required>{{ old('alamat', $anggota->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Status: Nama kolom disesuaikan dengan status_aktif --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold small text-secondary">STATUS AKUN</label>
                                    <select name="status" class="form-select rounded-3">
                                        <option value="Aktif"
                                            {{ old('status', $anggota->status_aktif ?? $anggota->status) == 'Aktif' ? 'selected' : '' }}>
                                            Aktif</option>
                                        <option value="Nonaktif"
                                            {{ old('status', $anggota->status_aktif ?? $anggota->status) == 'Nonaktif' ? 'selected' : '' }}>
                                            Nonaktif</option>
                                    </select>
                                </div>

                                {{-- Buttons --}}
                                <div class="d-flex gap-2 pt-3 border-top">
                                    <button type="button" onclick="confirmSave()"
                                        class="btn btn-primary px-4 rounded-pill shadow-sm fw-bold">
                                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                                    </button>
                                    <a href="{{ route('anggota.index') }}"
                                        class="btn btn-light px-4 rounded-pill border fw-bold text-secondary">
                                        Batal
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Info Card (Kanan) --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm bg-primary text-white" style="border-radius: 20px;">
                        <div class="card-body p-4">
                            <div class="mb-3 text-center">
                                <i class="fas fa-shield-alt fa-3x opacity-50"></i>
                            </div>
                            <h5 class="text-center">Kebijakan Privasi</h5>
                            <hr class="bg-white">
                            <ul class="small opacity-75 ps-3">
                                <li>Admin hanya dapat mengubah data identitas fisik.</li>
                                <li>Email dan Password adalah hak milik pribadi anggota.</li>
                                <li>Pastikan Nomor HP aktif untuk pengiriman notifikasi WhatsApp.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Script SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmSave() {
            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Profil anggota akan diperbarui tanpa mengubah email/password.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal',
                borderRadius: '15px'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('editAnggotaForm').submit();
                }
            })
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 2500,
                showConfirmButton: false,
                borderRadius: '15px'
            });
        @endif

        @if (session('error') || $errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: "{{ session('error') ?? 'Mohon periksa kembali inputan Anda.' }}",
                confirmButtonColor: '#d33',
                borderRadius: '15px'
            });
        @endif
    </script>
@endsection
