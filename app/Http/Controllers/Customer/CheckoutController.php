<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()
            ->with(['items.catalog', 'items.color', 'items.sizeChart'])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $subtotal = $cart->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        return view('checkout.index', compact('cart', 'subtotal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'shipping_method' => ['required', 'in:courier,pickup'],
            'shipping_address' => [
                'required_if:shipping_method,courier',
                'nullable',
                'string',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'shipping_method.required' => 'Pilih metode pengambilan pesanan.',
            'shipping_address.required_if' => 'Alamat pengiriman wajib diisi.',
        ]);

        $cart = auth()->user()->cart()
            ->with(['items.catalog', 'items.color', 'items.sizeChart'])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        foreach ($cart->items as $item) {
            if (
                !$item->catalog ||
                !$item->catalog->is_active ||
                $item->catalog->service_type !== 'ready_design'
            ) {
                return redirect()->route('cart.index')
                    ->with('error', 'Ada produk yang tidak dapat dipesan. Silakan periksa keranjang.');
            }
        }

        $subtotal = $cart->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // Ongkir sementara Rp0, dapat disesuaikan nanti.
        $shippingCost = 0;

        $total = $subtotal + $shippingCost;
        $dp = round($total * 0.5, 2);
        $remaining = $total - $dp;

        $order = DB::transaction(function () use (
            $cart,
            $validated,
            $subtotal,
            $shippingCost,
            $total,
            $dp,
            $remaining
        ) {
            $order = Order::create([
                'order_number' => 'SCO-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id' => auth()->id(),
                'recipient_name' => $validated['recipient_name'],
                'phone' => $validated['phone'],
                'shipping_address' => $validated['shipping_address'] ?? null,
                'shipping_method' => $validated['shipping_method'],
                'shipping_cost' => $shippingCost,
                'subtotal' => $subtotal,
                'total_amount' => $total,
                'dp_amount' => $dp,
                'remaining_amount' => $remaining,
                'order_status' => 'pending',
                'payment_status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'catalog_id' => $item->catalog_id,
                    'product_name' => $item->catalog->name,
                    'catalog_color_id' => $item->catalog_color_id,
                    'color_name' => $item->color?->color_name,
                    'catalog_size_chart_id' => $item->catalog_size_chart_id,
                    'size_label' => $item->sizeChart?->size_label,
                    'size_type' => $item->catalog_size_chart_id ? 'standard' : 'custom',
                    'custom_measurements' => $item->custom_measurements,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->price,
                    'subtotal' => $item->price * $item->quantity,
                ]);
            }

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('customer.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan pembayaran DP 50%.');
    }
}
