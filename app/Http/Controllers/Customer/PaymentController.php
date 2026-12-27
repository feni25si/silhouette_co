<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function create($orderId)
    {
        $order = auth()->user()->orders()
            ->with('payments')
            ->findOrFail($orderId);

        // Cegah pembayaran DP berulang jika sudah diverifikasi.
        if ($order->payments()
            ->where('payment_type', 'dp')
            ->where('status', 'verified')
            ->exists()) {
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('info', 'Pembayaran DP pesanan ini sudah diverifikasi.');
        }

        // Cegah pengiriman bukti berulang saat masih menunggu verifikasi.
        if ($order->payments()
            ->where('payment_type', 'dp')
            ->where('status', 'pending')
            ->exists()) {
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('info', 'Bukti pembayaran DP sedang menunggu verifikasi.');
        }

        return view('customer.payments.create', compact('order'));
    }

    public function store(Request $request, $orderId)
    {
        $order = auth()->user()->orders()->findOrFail($orderId);

        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris'],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'proof_image.required' => 'Silakan unggah bukti pembayaran.',
            'proof_image.image' => 'File harus berupa gambar.',
            'proof_image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($order->payments()
            ->where('payment_type', 'dp')
            ->whereIn('status', ['pending', 'verified'])
            ->exists()) {
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('info', 'Pembayaran DP sudah dikirim atau diverifikasi.');
        }

        $proofPath = $request->file('proof_image')
            ->store('payment-proofs', 'public');

        $order->payments()->create([
            'payment_number' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'payment_type' => 'dp',
            'payment_method' => $validated['payment_method'],
            'amount' => $order->dp_amount,
            'proof_image' => $proofPath,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('customer.orders.show', $order->id)
            ->with('success', 'Bukti pembayaran DP berhasil dikirim. Silakan tunggu verifikasi Admin.');
    }
}
