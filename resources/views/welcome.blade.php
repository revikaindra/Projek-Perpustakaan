@extends('layouts.app')

@section('content')

{{-- HERO --}}
<section style="background:#d7f2f7; padding:40px 0;">
    <div style="max-width:1000px; margin:auto; padding:0 20px;">
        <h1 style="font-size:32px; font-weight:bold; color:#2b6c94;">
            Selamat Datang di Litera Library
        </h1>
        <p style="margin-top:10px; color:#555;">
            Temukan koleksi buku terbaik & informasi menarik seputar perpustakaan.
        </p>
    </div>
</section>

{{-- SEARCH --}}
<section style="max-width:1000px; margin:20px auto; padding:0 20px;">
    <div style="background:white; padding:15px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05); display:flex; gap:10px;">
        <input type="text" placeholder="Cari judul buku..." style="flex:1; border:1px solid #ccc; border-radius:8px; padding:10px;">
        <button style="background:#4C8AB8; color:white; padding:10px 18px; border-radius:8px;">
            Cari
        </button>
    </div>
</section>

{{-- KATALOG --}}
<section style="max-width:1000px; margin:30px auto; padding:0 20px;">
    <h2 style="font-size:22px; font-weight:bold; color:#2b6c94; margin-bottom:12px;">
        📚 Katalog Buku
    </h2>

    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:18px;">

        @forelse ($buku as $item)
        <div style="background:#c7edf3; border-radius:20px; padding:12px; text-align:center;">
            <img src="{{ $item->cover ?? '/img/default.png' }}" 
                 style="border-radius:14px; width:100%; height:180px; object-fit:cover;">
            <h3 style="margin-top:10px; font-weight:bold;">
                {{ $item->judul }}
            </h3>
        </div>
        @empty
        <p>Tidak ada buku tersedia.</p>
        @endforelse

    </div>
</section>

{{-- EVENT --}}
<section style="max-width:1000px; margin:30px auto; padding:0 20px;">
    <h2 style="font-size:22px; font-weight:bold; color:#2b6c94; margin-bottom:10px;">
        📢 Pengumuman & Event
    </h2>

    <div style="background:white; padding:15px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
        <ul>
            <li>Lomba Literasi — 12 Februari</li>
            <li>Update Koleksi Buku Baru Setiap Jumat</li>
            <li>Promo Penghapusan Denda Minggu Ini</li>
        </ul>
    </div>
</section>

<footer class="main-footer">
    <div class="footer-content">
        <div class="row g-4">
            {{-- Kolom 1: Branding --}}
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <div class="brand-icon-footer">📘</div>
                    <h3>LITERA <span>Library</span></h3>
                </div>
                <p class="footer-desc">
                    LITERA adalah sistem manajemen perpustakaan modern yang berfokus pada kemudahan akses literasi dan pengelolaan data buku secara cerdas dan efisien.
                </p>
                <div class="footer-socials">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            {{-- Kolom 2: Navigasi Cepat --}}
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Navigasi</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('anggota.dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ route('anggota.katalog') }}">Katalog Buku</a></li>
                    <li><a href="{{ route('anggota.riwayat') }}">Riwayat Pinjam</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Layanan --}}
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Layanan</h5>
                <ul class="footer-links">
                    <li><a href="#">Prosedur Pinjam</a></li>
                    <li><a href="#">Ketentuan Denda</a></li>
                    <li><a href="#">Bantuan & FAQ</a></li>
                </ul>
            </div>

            {{-- Kolom 4: Kontak --}}
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Kontak Kami</h5>
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i> Jl. Majapahit No. 45, Kota Mojokerto</li>
                    <li><i class="fa-solid fa-envelope"></i> support@litera.id</li>
                    <li><i class="fa-solid fa-phone"></i> +62 812 3456 7890</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} <strong>Litera Perpustakaan</strong> — All Rights Reserved.</p>
    </div>
</footer>

@endsection
