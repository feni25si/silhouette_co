<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan
    public function index(Request $request)
    {
        // Ringkasan seluruh pesanan
        $totalOrders = Order::count();

        $pendingOrders = Order::where('order_status', 'pending')
            ->count();

        $productionOrders = Order::whereIn('order_status', [
            'processing',
            'in_production',
        ])->count();

        // Daftar pesanan
        $query = Order::with('user')->latest();

        // Pencarian nomor pesanan atau nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status pesanan
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'productionOrders'
        ));
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $order = Order::with([
            'user',
            'items',
            'payments',
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'order_status' => [
                'required',
                'in:pending,confirmed,processing,in_production,shipped,ready_for_pickup,completed,cancelled',
            ],
            'courier_name' => 'nullable|string|max:255',
            'tracking_number' => 'nullable|string|max:255',
        ]);

        $order->update([
            'order_status' => $validated['order_status'],
            'courier_name' => $validated['courier_name'] ?? null,
            'tracking_number' => $validated['tracking_number'] ?? null,
        ]);

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

}
