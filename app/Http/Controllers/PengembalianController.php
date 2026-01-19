<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    // Halaman daftar pengembalian
    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota', 'detail.buku'])
            ->where('status', 'dipinjam')
            ->get();

        return view('admin.pengembalian.index', compact('peminjaman'));
    }

    // Proses pengembalian
    public function store(Request $request)
    {
        $cek = Pengembalian::where('peminjaman_id', $request->peminjaman_id)->exists();

        if ($cek) {
            return redirect()->back()->with('error', 'Buku ini sudah diproses kembali sebelumnya!');
        }
        DB::transaction(function () use ($request) {
            $peminjaman = Peminjaman::with('detail.buku')
                ->where('id_peminjaman', $request->peminjaman_id)
                ->firstOrFail();

            // logika tnggl
            $tanggalSeharusnyaKembali = \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
            $hariIni = now()->startOfDay();

            $hariTerlambat = 0;
            if ($hariIni->gt($tanggalSeharusnyaKembali)) {
                $hariTerlambat = $tanggalSeharusnyaKembali->diffInDays($hariIni);
            }

            // hitung denda
            $jumlahBuku = $peminjaman->detail->sum('jumlah');
            $totalDenda = ($hariTerlambat * 2000) * $jumlahBuku;

            \App\Models\Pengembalian::create([
                'peminjaman_id' => $peminjaman->id_peminjaman,
                'tanggal_kembali' => now(),
                'denda' => $totalDenda,
            ]);

            // pngmbalian stok
            foreach ($peminjaman->detail as $detail) {
                if ($detail->buku) {
                    $detail->buku->increment('stok', $detail->jumlah);
                }
            }

            $peminjaman->update(['status' => 'dikembalikan']);
        });

        return redirect()->route('pengembalian.index')
            ->with('success', 'Berhasil! Denda dihitung 1 hari per buku.');
    }
}
