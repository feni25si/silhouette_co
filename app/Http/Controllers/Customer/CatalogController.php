<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Catalog;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // Menampilkan daftar katalog pelanggan
    public function index(Request $request)
    {
        $today = now()->toDateString();

        // Produk yang sedang aktif dipromosikan
        $activePromo = function ($query) use ($today) {
            $query->where('is_promo', true)
                ->whereNotNull('discount_price')
                ->where(function ($q) use ($today) {
                    $q->whereNull('promo_start')
                        ->orWhereDate('promo_start', '<=', $today);
                })
                ->where(function ($q) use ($today) {
                    $q->whereNull('promo_end')
                        ->orWhereDate('promo_end', '>=', $today);
                });
        };

        // Mengambil produk aktif
        $catalogQuery = Catalog::where('is_active', true)
            ->with(['colors', 'sizeCharts', 'measurements']);

        // Pencarian produk
        if ($request->filled('search')) {
            $search = $request->search;

            $catalogQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $catalogQuery->where('category', $request->category);
        }

        $catalogs = $catalogQuery->latest()->get();

        // Mengambil produk promo yang masih berlaku
        $promos = Catalog::where('is_active', true)
            ->where($activePromo)
            ->with(['colors', 'sizeCharts', 'measurements'])
            ->latest()
            ->get();

        // Daftar kategori
        $categories = Catalog::where('is_active', true)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('catalog.index', compact(
            'catalogs',
            'promos',
            'categories'
        ));
    }

    // Menampilkan detail produk
    public function show(Catalog $catalog)
    {
        abort_unless($catalog->is_active, 404);

        $catalog->load([
            'colors',
            'sizeCharts',
            'measurements'
        ]);

        return view('catalog.show', compact('catalog'));
    }
}
