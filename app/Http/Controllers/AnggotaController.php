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
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:anggota,email',
            'password' => 'required|min:5',
            'no_hp' => 'required',
            'alamat' => 'required',
            'status_aktif' => 'required|in:aktif,nonaktif',
        ]);

        $anggota = \App\Models\Anggota::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password), 
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            
            'status' => $request->status_aktif,
        ]);

        \App\Models\User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'anggota', 
            'id_anggota' => $anggota->id_anggota, 
            'status' => ($request->status_aktif == 'aktif') ? 'aktif' : 'nonaktif',
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota dan Akun Login berhasil dibuat!');
    }

    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);

        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required',
            'alamat' => 'required',
            'status' => 'required|in:Aktif,Nonaktif', 
        ]);

        
        $anggota->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_aktif' => $request->status, 
        ]);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        try {
            $anggota->delete();

            return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data. Anggota mungkin terkait dengan data transaksi lain.');
        }
    }
}
