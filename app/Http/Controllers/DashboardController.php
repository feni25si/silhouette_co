<?php

namespace App\Http\Controllers;

use App\Models\Catalog;

class DashboardController extends Controller
{
    public function index()
    {
        $catalogs = Catalog::where('is_active', true)
            ->with('colors')
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact('catalogs'));
    }
}