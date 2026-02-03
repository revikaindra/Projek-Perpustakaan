<header
    class="header d-flex align-items-center justify-content-between px-4 py-2 bg-white border-bottom shadow-sm sticky-top">

    <div class="d-flex align-items-center gap-3">
        <div class="logo-wrapper p-1 bg-primary-subtle rounded-3">
            <img src="/logo.png" alt="Logo" style="height:40px; width:40px; object-fit: contain;">
        </div>
        <div>
            <h5 class="fw-bold mb-0" style="color:#1f3c4d; letter-spacing: -0.5px;">
                Litera <span class="text-primary">Library</span>
            </h5>
            <p class="text-muted mb-0" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px;">Smart
                Management System</p>
        </div>
    </div>

    @auth
        <div class="d-flex align-items-center gap-4">

            <div class="d-flex align-items-center gap-3 border-end pe-4">
                <div class="text-end d-none d-sm-block">
                    <p class="fw-bold mb-0 text-dark" style="font-size: 14px;">
                        {{ Auth::user()->name }}
                    </p>
                    <small class="text-success fw-medium" style="font-size: 11px;">
                        <i class="fa-solid fa-circle fa-2xs me-1"></i>
                        Online <span class="text-muted">| {{ ucfirst(Auth::user()->role) }}</span>
                    </small>
                </div>
                <div class="avatar-circle shadow-sm">
                    <span class="fw-bold text-white">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                @csrf
                <button type="submit" class="btn-logout-modern" title="Keluar dari sistem">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                    <span class="d-none d-md-inline">Logout</span>
                </button>
            </form>
        </div>
    @endauth

</header>
