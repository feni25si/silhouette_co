<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = auth()->user()->cart()
            ->with(['items.catalog', 'items.color', 'items.sizeChart'])
            ->first();

        return view('cart.index', compact('cart'));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $request->validate([
            'catalog_id' => ['required', 'exists:catalogs,id'],
            'catalog_color_id' => ['nullable', 'exists:catalog_colors,id'],
            'catalog_size_chart_id' => ['nullable', 'exists:catalog_size_charts,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $catalog = Catalog::with(['colors', 'sizeCharts'])
            ->where('is_active', true)
            ->findOrFail($request->catalog_id);

        // Pastikan pilihan warna milik produk yang dipilih
        if ($request->filled('catalog_color_id')) {
            abort_unless(
                $catalog->colors->contains('id', $request->catalog_color_id),
                422
            );
        } elseif ($catalog->colors->isNotEmpty()) {
            return back()->withErrors([
                'catalog_color_id' => 'Silakan pilih warna produk.'
            ])->withInput();
        }

        // Pastikan pilihan ukuran milik produk yang dipilih
        if ($request->filled('catalog_size_chart_id')) {
            abort_unless(
                $catalog->sizeCharts->contains('id', $request->catalog_size_chart_id),
                422
            );
        } elseif ($catalog->sizeCharts->isNotEmpty()) {
            return back()->withErrors([
                'catalog_size_chart_id' => 'Silakan pilih ukuran produk.'
            ])->withInput();
        }

        // Gunakan harga promo jika sedang berlaku
        $isPromoActive = $catalog->is_promo
            && $catalog->discount_price !== null
            && (!$catalog->promo_start || $catalog->promo_start->lte(now()->toDateString()))
            && (!$catalog->promo_end || $catalog->promo_end->gte(now()->toDateString()));

        $price = $isPromoActive
            ? $catalog->discount_price
            : $catalog->price;

        if ($price === null) {
            return back()->with('error', 'Harga produk belum tersedia.');
        }

        DB::transaction(function () use ($request, $price) {
            $cart = $request->user()->cart()->firstOrCreate([]);

            $query = $cart->items()
                ->where('catalog_id', $request->catalog_id);

            $request->filled('catalog_color_id')
                ? $query->where('catalog_color_id', $request->catalog_color_id)
                : $query->whereNull('catalog_color_id');

            $request->filled('catalog_size_chart_id')
                ? $query->where('catalog_size_chart_id', $request->catalog_size_chart_id)
                : $query->whereNull('catalog_size_chart_id');

            $item = $query->first();

            if ($item) {
                $item->increment('quantity', $request->quantity);
            } else {
                $cart->items()->create([
                    'catalog_id' => $request->catalog_id,
                    'catalog_color_id' => $request->catalog_color_id,
                    'catalog_size_chart_id' => $request->catalog_size_chart_id,
                    'quantity' => $request->quantity,
                    'price' => $price,
                ]);
            }
        });

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        abort_unless($cartItem->cart->user_id === auth()->id(), 403);

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy(CartItem $cartItem)
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403);

        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
