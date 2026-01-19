<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $bukuDipinjam = \App\Models\DetailPeminjaman::whereHas('peminjaman', function ($query) {
            $query->where('status', 'dipinjam');
        })->sum('jumlah');
        $eventAktif = 0; 
        $eventAktif = \App\Models\Event::where('status', 'active')
            ->whereDate('tanggal_selesai', '>=', now())
            ->count();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'bukuDipinjam',
            'eventAktif'
        ));
    }
}
