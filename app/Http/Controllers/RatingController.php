<?php

namespace App\Http\Controllers;

use App\Models\Rating; // 1. WAJIB: Import Model Rating agar tidak "Class not found"
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'skor' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string',
        ]);

        // mngmbil id
        $idAnggota = auth()->user()->id_anggota;

        if (! $idAnggota) {
            return back()->with('error', 'Akun Anda tidak terhubung dengan data anggota.');
        }

        \App\Models\Rating::create([
            'buku_id' => $request->buku_id,
            'anggota_id' => $idAnggota,
            'skor' => $request->skor,
            'ulasan' => $request->ulasan,
        ]);

        return back()->with('success', 'Terima kasih atas ulasannya!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'skor' => 'required|integer|min:1|max:5',
            'ulasan' => 'required|string',
        ]);

        $rating = Rating::findOrFail($id);
        $rating->update([
            'skor' => $request->skor,
            'ulasan' => $request->ulasan,
        ]);

        return back()->with('success', 'Ulasan Anda berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {
            $rating = \App\Models\Rating::findOrFail($id);

            // Pastikan yang menghapus adalah pemilik ulasan tersebut (keamanan)
            if ($rating->anggota_id !== auth()->user()->anggota->id_anggota) {
                return back()->with('error', 'Anda tidak memiliki akses untuk menghapus ulasan ini.');
            }

            // Hapus data
            $rating->delete();

            return back()->with('success', 'Ulasan berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus ulasan.');
        }
    }
}
