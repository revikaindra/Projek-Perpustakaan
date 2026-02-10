<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota', 'detail.buku'])
            ->where('status', 'dipinjam')
            ->get();

        return view('admin.pengembalian.index', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $cek = Pengembalian::where('peminjaman_id', $request->peminjaman_id)->exists();

        if ($cek) {
            return redirect()->back()->with('error', 'Buku ini sudah diproses kembali sebelumnya!');
        }

        $request->validate([
            'detail' => 'required|array',
            'detail.*.kondisi' => 'required|in:baik,rusak,hilang',
            'detail.*.denda_kondisi' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $peminjaman = Peminjaman::with('detail.buku')
                ->where('id_peminjaman', $request->peminjaman_id)
                ->firstOrFail();

            $tanggalSeharusnyaKembali = \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
            $hariIni = now()->startOfDay();

            $hariTerlambat = 0;
            if ($hariIni->gt($tanggalSeharusnyaKembali)) {
                $hariTerlambat = $tanggalSeharusnyaKembali->diffInDays($hariIni);
            }

            $jumlahBuku = $peminjaman->detail->sum('jumlah');
            $dendaTerlambat = ($hariTerlambat * 2000) * $jumlahBuku;
            
            $totalDendaKondisi = 0;
            $kondisiSummary = [];
            
            foreach ($request->detail as $index => $detailData) {
                $detail = $peminjaman->detail[$index] ?? null;
                if (!$detail) continue;

                $kondisi = $detailData['kondisi'];
                $dendaKondisi = $kondisi !== 'baik' ? ($detailData['denda_kondisi'] ?? 0) : 0;
                $totalDendaKondisi += $dendaKondisi;
                
                $detail->update([
                    'kondisi' => $kondisi,
                    'denda_kondisi' => $dendaKondisi,
                ]);
                
                $kondisiSummary[] = [
                    'buku' => $detail->buku->judul ?? 'Unknown',
                    'kondisi' => $kondisi,
                    'denda' => $dendaKondisi,
                ];

                if ($kondisi !== 'hilang' && $detail->buku) {
                    $detail->buku->increment('stok', $detail->jumlah);
                }
            }
            
            $kondisiList = array_column($kondisiSummary, 'kondisi');
            if (in_array('hilang', $kondisiList)) {
                $kondisiKeseluruhan = 'hilang';
            } elseif (in_array('rusak', $kondisiList)) {
                $kondisiKeseluruhan = 'rusak';
            } else {
                $kondisiKeseluruhan = 'baik';
            }

            \App\Models\Pengembalian::create([
                'peminjaman_id' => $peminjaman->id_peminjaman,
                'tanggal_kembali' => now(),
                'denda' => $dendaTerlambat,
                'kondisi' => $kondisiKeseluruhan,
                'denda_kondisi' => $totalDendaKondisi,
            ]);

            $peminjaman->update(['status' => 'dikembalikan']);
        });

        return redirect()->route('pengembalian.index')
            ->with('success', 'Pengembalian berhasil diproses!');
    }
}
