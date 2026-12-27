<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    // Daftar semua pesanan pelanggan
    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->with('items')
            ->latest()
            ->get();

        return view('customer.orders.index', compact('orders'));
    }

    // Detail satu pesanan
    public function show($id)
    {
        $order = auth()->user()->orders()
            ->with(['items', 'payments'])
            ->findOrFail($id);

        return view('customer.orders.show', compact('order'));
    }
}