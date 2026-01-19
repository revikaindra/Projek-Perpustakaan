<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('anggota')->get();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $anggota = Anggota::where('status_aktif', 'aktif')->get();
        $buku = Buku::where('stok', '>', 0)->get();

        return view('admin.peminjaman.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'anggota_id' => 'required',
            'buku_id' => 'required|array',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        try {
            DB::transaction(function () use ($request) {
               
                $peminjaman = Peminjaman::create([
                    'anggota_id' => $request->anggota_id,
                    'tanggal_pinjam' => $request->tanggal_pinjam,
                    'tanggal_kembali' => $request->tanggal_kembali,
                    'status' => 'dipinjam', 
                ]);

                
                foreach ($request->buku_id as $buku_id) {
                    $buku = Buku::findOrFail($buku_id);

                    if ($buku->stok <= 0) {
                        throw new \Exception("Stok buku '{$buku->judul}' habis!");
                    }

                    DetailPeminjaman::create([
                        'peminjaman_id' => $peminjaman->getKey(), 
                        'buku_id' => $buku_id,
                        'jumlah' => 1,
                    ]);
                    // Kurangi Stok
                    $buku->decrement('stok', 1);
                }
            });

            return redirect()->route('peminjaman.index')
                ->with('success', 'Peminjaman berhasil diproses.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
