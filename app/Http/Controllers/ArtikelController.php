<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    /**
     * Menampilkan daftar artikel yang sudah dipublikasikan.
     */
    public function index(Request $request)
    {
        $articles = Artikel::where('is_published', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhereDate('published_at', '<=', now()->toDateString());
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('artikel.index', compact('articles'));
    }

    /**
     * Menampilkan detail artikel berdasarkan slug.
     */
    public function show($slug)
    {
        $article = Artikel::where('slug', $slug)
            ->where('is_published', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhereDate('published_at', '<=', now()->toDateString());
            })
            ->firstOrFail();

        return view('artikel.show', compact('article'));
    }
}
