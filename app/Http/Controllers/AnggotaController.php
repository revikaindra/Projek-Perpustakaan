<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::all();

        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        // 1.Input (Email harus unik di tabel users dan anggota)
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:anggota,email',
            'password' => 'required|min:5',
            'no_hp' => 'required',
            'alamat' => 'required',
            'status_aktif' => 'required|in:aktif,nonaktif',
        ]);

        // 2. Simpan ke Tabel ANGGOTA terlebih dahulu
        $anggota = \App\Models\Anggota::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password), // Simpan hash password
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            // Sesuaikan nama kolom status di database Anda (status_aktif atau status)
            'status' => $request->status_aktif,
        ]);

        // 3. Simpan ke Tabel USERS untuk login
        \App\Models\User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'anggota', // Set otomatis sebagai anggota
            'id_anggota' => $anggota->id_anggota, // Hubungkan dengan ID Anggota barusan
            'status' => ($request->status_aktif == 'aktif') ? 'aktif' : 'nonaktif',
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota dan Akun Login berhasil dibuat!');
    }

    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);

        return view('admin.anggota.edit', compact('anggota'));
    }

    /**
     * Memperbarui data anggota di database.
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required',
            'alamat' => 'required',
            'status' => 'required|in:Aktif,Nonaktif', // Tambahkan validasi untuk input status
        ]);

        // Menggunakan update() lebih ringkas dan aman karena sudah ada $fillable di Model
        $anggota->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_aktif' => $request->status, // Memetakan input 'status' ke kolom 'status_aktif'
        ]);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy($id)
    {
        // 1. Cari data anggota
        $anggota = Anggota::findOrFail($id);

        try {
            $anggota->delete();

            return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data. Anggota mungkin terkait dengan data transaksi lain.');
        }
    }
}
