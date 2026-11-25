<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%");
            });
        }

        if ($request->filled('penerbit')) {
            $query->where('penerbit', $request->input('penerbit'));
        }

        if ($request->input('status') === 'tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($request->input('status') === 'habis') {
            $query->where('stok', '<=', 0);
        }

        switch ($request->input('sort')) {
            case 'judul_asc': $query->orderBy('judul'); break;
            case 'judul_desc': $query->orderByDesc('judul'); break;
            case 'tahun_desc': $query->orderByDesc('tahun_terbit'); break;
            case 'tahun_asc': $query->orderBy('tahun_terbit'); break;
            case 'stok_desc': $query->orderByDesc('stok'); break;
            default: $query->latest(); break;
        }

        $buku = $query->paginate(5)->withQueryString();
        $listPenerbit = Buku::select('penerbit')->distinct()->orderBy('penerbit')->pluck('penerbit');

        return view('home', compact('buku', 'listPenerbit'));
    }

    public function show(Buku $buku)
    {
        return view('home_show', compact('buku'));
    }
}
