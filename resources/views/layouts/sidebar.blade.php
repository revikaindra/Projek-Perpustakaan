<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-book-quran"></i>
        </div>
        <div class="brand-text">
            <h1>LITERA</h1>
            <p>Library System</p>
        </div>
    </div>

    <nav>
        <div class="menu-label">Main Menu</div>
        <a href="{{ auth()->user()->role == 'admin' ? route('admin.dashboard') : route('anggota.dashboard') }}"
            class="{{ request()->is('admin/dashboard*', 'anggota/dashboard*') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span>
        </a>

        @if (auth()->user()->role == 'admin')
            {{-- ================= MENU ADMIN ================= --}}
            <div class="menu-label mt-3">Master Data</div>
            <a href="{{ route('buku.index') }}" class="{{ request()->is('admin/buku*') ? 'active' : '' }}">
                <i class="fa-solid fa-book-open"></i> <span>Data Buku</span>
            </a>
            <a href="{{ route('kategori.index') }}" class="{{ request()->is('admin/kategori*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i> <span>Kategori</span>
            </a>
            <a href="{{ route('anggota.index') }}" class="{{ request()->is('admin/anggota*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-group"></i> <span>Anggota</span>
            </a>
            <a href="{{ route('event.index') }}" class="{{ request()->is('admin/event*') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i> <span>Event</span>
            </a>

            <div class="menu-label mt-3">Sirkulasi</div>
            <a href="{{ route('peminjaman.index') }}"
                class="{{ request()->is('admin/peminjaman*') ? 'active' : '' }}">
                <i class="fa-solid fa-hand-holding-hand"></i> <span>Peminjaman</span>
            </a>
            <a href="{{ route('pengembalian.index') }}"
                class="{{ request()->is('admin/pengembalian*') ? 'active' : '' }}">
                <i class="fa-solid fa-rotate-left"></i> <span>Pengembalian</span>
            </a>

            <div class="menu-label mt-3">Laporan</div>
            <a href="{{ route('laporan.index') }}" class="{{ request()->is('admin/laporan*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i> <span>Laporan</span>
            </a>
        @else
            {{-- ================= MENU ANGGOTA ================= --}}
            <div class="menu-label mt-3">Koleksi Saya</div>
            <a href="{{ route('anggota.buku') }}" class="{{ request()->is('anggota/buku-saya*') ? 'active' : '' }}">
                <i class="fa-solid fa-book-bookmark"></i> <span>Buku Saya</span>
            </a>
            <a href="{{ route('anggota.katalog') }}" class="{{ request()->is('anggota/katalog*') ? 'active' : '' }}">
                <i class="fa-solid fa-magnifying-glass"></i> <span>Katalog Buku</span>
            </a>
            <a href="{{ route('anggota.riwayat') }}" class="{{ request()->is('anggota/riwayat*') ? 'active' : '' }}">
                <i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat Pinjam</span>
            </a>

            <div class="menu-label mt-3">Akun</div>
            <a href="{{ route('anggota.profil') }}" class="{{ request()->is('anggota/profil*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i> <span>Profil Akun</span>
            </a>
        @endif
    </nav>
</aside>
