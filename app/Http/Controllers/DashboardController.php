<?php

namespace App\Http\Controllers;

use App\Models\Catalog;

class DashboardController extends Controller
{
    public function index()
    {
        // Produk katalog untuk halaman Guest
        $catalogs = Catalog::where('is_active', true)
            ->with('colors')
            ->latest()
            ->take(6)
            ->get();

        // Promo aktif untuk halaman Guest
        $promos = Catalog::where('is_active', true)
            ->where('is_promo', true)
            ->whereNotNull('discount_price')
            ->where(function ($query) {
                $query->whereNull('promo_start')
                    ->orWhereDate('promo_start', '<=', today());
            })
            ->where(function ($query) {
                $query->whereNull('promo_end')
                    ->orWhereDate('promo_end', '>=', today());
            })
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard', compact('catalogs', 'promos'));
    }
}
