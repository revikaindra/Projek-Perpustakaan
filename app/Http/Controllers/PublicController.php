<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        // rekomendasi
        $bukuPopuler = Buku::withAvg('ratings', 'skor')
            ->withCount('ratings')
            ->orderBy('ratings_avg_skor', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // katalog
        $buku = Buku::with(['ratings'])
            ->withCount('ratings')
            ->when($q, function ($query) use ($q) {
                return $query->where('judul', 'like', '%'.$q.'%')
                    ->orWhere('penulis', 'like', '%'.$q.'%');
            })
            ->latest()
            ->paginate(12);

        // 3. Pastikan 'bukuPopuler' masuk ke dalam compact
        return view('public.dashboard', compact('buku', 'bukuPopuler'));
    }

    public function show($id)
    {
        $item = Buku::with(['ratings.anggota'])->findOrFail($id);

        // menghitung rata-rata rating
        $avgRating = $item->ratings->avg('skor') ?? 0;

        return view('public.buku_detail', compact('item', 'avgRating'));
    }
}
