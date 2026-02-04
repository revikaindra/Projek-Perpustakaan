<?php

namespace App\Http\Controllers;

use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan.index');
    }

    public function peminjaman(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'detail.buku']);

        if ($request->filled('cari')) {
            $query->whereHas('anggota', function ($q) use ($request) {
                $q->where('nama', 'like', '%'.$request->cari.'%')
                    ->orWhere('id_anggota', 'like', '%'.$request->cari.'%');
            });
        }

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tanggal_pinjam', [$request->dari, $request->sampai]);
        }

        $peminjaman = $query->get();

        return view('admin.laporan.peminjaman', compact('peminjaman'));
    }

    public function pengembalian(Request $request)
    {
        $query = Pengembalian::with(['peminjaman.anggota', 'peminjaman.detail.buku']);
        if ($request->filled('cari')) {
            $query->whereHas('peminjaman.anggota', function ($q) use ($request) {
                $q->where('nama', 'like', '%'.$request->cari.'%')
                    ->orWhere('id_anggota', 'like', '%'.$request->cari.'%');
            });
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_kembali', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_kembali', '<=', $request->sampai);
        }

        $pengembalian = $query->latest()->get();

        return view('admin.laporan.pengembalian', compact('pengembalian'));
    }

    public function rekap(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $totalPeminjaman = Peminjaman::whereMonth('tanggal_pinjam', $bulan)
            ->whereYear('tanggal_pinjam', $tahun)
            ->count();

        $totalPengembalian = Pengembalian::whereMonth('tanggal_kembali', $bulan)
            ->whereYear('tanggal_kembali', $tahun)
            ->count();

        $totalDenda = Pengembalian::whereMonth('tanggal_kembali', $bulan)
            ->whereYear('tanggal_kembali', $tahun)
            ->sum('denda');

        $aktivitas = Peminjaman::select(
            DB::raw('MONTH(tanggal_pinjam) as bulan'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('tanggal_pinjam', $tahun)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $bulanLengkap = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulanLengkap[$i] = $aktivitas[$i] ?? 0;
        }

        $aktivitas = $bulanLengkap;

        $bukuTerbanyak = DetailPeminjaman::select(
            'buku.judul',
            DB::raw('SUM(detail_peminjaman.jumlah) as total')
        )
            ->join('buku', 'detail_peminjaman.buku_id', '=', 'buku.id_buku')
            ->groupBy('buku.judul')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $anggotaAktif = Peminjaman::select(
            'anggota.nama',
            DB::raw('COUNT(*) as total')
        )
            ->join('anggota', 'peminjaman.anggota_id', '=', 'anggota.id_anggota')
            ->groupBy('anggota.nama')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('admin.laporan.rekap', compact(
            'bulan',
            'tahun',
            'totalPeminjaman',
            'totalPengembalian',
            'totalDenda',
            'aktivitas',
            'bukuTerbanyak',
            'anggotaAktif'
        ));
    }
}
