<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AnggotaDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $id_dari_session = $user->id_anggota;

        // permintaan le tabel peminjaman menggunakan 'anggota_id'
        $peminjamanAktif = Peminjaman::with('buku')
            ->where('anggota_id', $id_dari_session)
            ->where('status', 'dipinjam')
            ->get();

        $totalPinjam = Peminjaman::where('anggota_id', $id_dari_session)->count();
        $bukuTerbaru = Buku::latest()->take(4)->get();

        return view('anggota.dashboard', compact('peminjamanAktif', 'totalPinjam', 'bukuTerbaru'));
    }

    public function bukuSaya()
    {
        $id_dari_session = Auth::user()->id_anggota;

        $peminjamanAktif = Peminjaman::with('buku')
            ->where('anggota_id', $id_dari_session)
            ->where('status', 'Dipinjam')
            ->get();

        return view('anggota.buku-saya', compact('peminjamanAktif'));
    }

    public function riwayatPinjam()
    {
        $id_dari_session = Auth::user()->id_anggota;

        $semuaRiwayat = Peminjaman::with('buku')
            ->where('anggota_id', $id_dari_session)
            ->latest()
            ->get();

        return view('anggota.riwayat', compact('semuaRiwayat'));
    }

    public function katalog(Request $request)
    {
        $search = $request->input('search');

        $query = Buku::query();

        // filter berdasarkan judul atau kategori
        if ($search) {
            $query->where('judul', 'LIKE', "%{$search}%")
                ->orWhereHas('kategori', function ($q) use ($search) {
                    $q->where('nama_kategori', 'LIKE', "%{$search}%");
                });
        }

        // Ambil data
        $buku = $query->latest()->paginate(8)->withQueryString();

        return view('anggota.katalog', compact('buku'));
    }

    public function profil()
    {
        $user = Auth::user();
        $anggota = Anggota::where('id_anggota', $user->id_anggota)->first();

        return view('anggota.profil', compact('user', 'anggota'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Update tabel anggota
        Anggota::where('id_anggota', $user->id_anggota)->update([
            'nama' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
