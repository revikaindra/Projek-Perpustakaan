<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    //tampilan buku di dashboard public
    public function dashboard()
    {
        $buku = Buku::with('ratings')
            ->withCount('ratings')
            ->where('stok', '>', 0)
            ->paginate(12);

        return view('public.dashboard', compact('buku'));
    }
//dftr bku admn
    public function index()
    {
        $buku = Buku::with('kategori')->get();

        return view('admin.buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = Kategori::all();

        return view('admin.buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'tahun_terbit' => 'required',
            'stok' => 'required|integer',
            'kategori_id' => 'required',
            'sinopsis' => 'required',
            'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('cover_buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::all();

        return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                Storage::delete('public/'.$buku->cover);
            }
            $data['cover'] = $request->file('cover')->store('cover_buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover) {
            Storage::delete('public/'.$buku->cover);
        }

        $buku->delete();

        return redirect()->back()->with('success', 'Buku berhasil dihapus');
    }

   
    public function search(Request $request)
    {
        $q = $request->query('q');

        // 1. Ambil data rekomendasi 
        $bukuPopuler = \App\Models\Buku::withAvg('ratings', 'skor')
            ->withCount('ratings')
            ->orderBy('ratings_avg_skor', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // 2. Ambil hasil pencarian
        $buku = \App\Models\Buku::with(['ratings'])
            ->withCount('ratings')
            ->where('judul', 'like', '%'.$q.'%')
            ->orWhere('penulis', 'like', '%'.$q.'%')
            ->latest()
            ->paginate(12);

        return view('public.dashboard', compact('buku', 'bukuPopuler'));
    }


    public function selectSearch(Request $request)
    {
        $query = $request->get('q');

        $data = Buku::where('judul', 'LIKE', "%$query%")
            ->where('stok', '>', 0)
            ->limit(10)
            ->get();

        $results = [];
        foreach ($data as $b) {
            $results[] = [
                'id' => $b->id_buku,
                'text' => $b->judul.' (Stok: '.$b->stok.')',
            ];
        }

        return response()->json($results);
    }

   
    public function showPublicDetail($id)
    {
        $buku = Buku::with(['kategori', 'ratings.anggota'])->findOrFail($id);

        return view('public.buku_detail', compact('buku'));
    }
}
