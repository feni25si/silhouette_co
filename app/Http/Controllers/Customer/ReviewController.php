<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_item_id' => ['required', 'exists:order_items,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $orderItem = OrderItem::with('order')
            ->findOrFail($validated['order_item_id']);

        // Pastikan pesanan milik pelanggan yang sedang login.
        abort_unless(
            $orderItem->order->user_id === auth()->id(),
            403
        );

        // Ulasan hanya boleh diberikan untuk pesanan selesai.
        if ($orderItem->order->order_status !== 'completed') {
            return back()->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
        }

        if (!$orderItem->catalog_id) {
            return back()->with('error', 'Produk ini sudah tidak tersedia untuk diberi ulasan.');
        }

        if (Review::where('order_item_id', $orderItem->id)->exists()) {
            return back()->with('error', 'Item pesanan ini sudah memiliki ulasan.');
        }

        Review::create([
            'order_item_id' => $orderItem->id,
            'user_id' => auth()->id(),
            'catalog_id' => $orderItem->catalog_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih! Ulasanmu berhasil dikirim.');
    }

    public function update(Request $request, Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review->update($validated);

        return back()->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}