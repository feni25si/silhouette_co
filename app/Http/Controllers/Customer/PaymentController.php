<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function create(Request $request, $orderId)
    {
        $order = auth()->user()->orders()
            ->with('payments')
            ->findOrFail($orderId);

        $type = $request->query('type', 'dp');

        if (!in_array($type, ['dp', 'remaining'])) {
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('error', 'Jenis pembayaran tidak valid.');
        }

        // Pembayaran DP
        if ($type === 'dp') {
            if ($order->payments()
                ->where('payment_type', 'dp')
                ->whereIn('status', ['pending', 'verified'])
                ->exists()) {
                return redirect()
                    ->route('customer.orders.show', $order->id)
                    ->with('info', 'Pembayaran DP sudah dikirim atau diverifikasi.');
            }
        }

        // Pembayaran pelunasan
        if ($type === 'remaining') {

            $dpVerified = $order->payments()
                ->where('payment_type', 'dp')
                ->where('status', 'verified')
                ->exists();

            if (!$dpVerified) {
                return redirect()
                    ->route('customer.orders.show', $order->id)
                    ->with('error', 'Pelunasan hanya dapat dilakukan setelah DP diverifikasi.');
            }

            if ((float) $order->remaining_amount <= 0) {
                return redirect()
                    ->route('customer.orders.show', $order->id)
                    ->with('info', 'Pesanan ini sudah lunas.');
            }

            if ($order->payments()
                ->where('payment_type', 'remaining')
                ->whereIn('status', ['pending', 'verified'])
                ->exists()) {
                return redirect()
                    ->route('customer.orders.show', $order->id)
                    ->with('info', 'Pembayaran pelunasan sudah dikirim atau diverifikasi.');
            }
        }

        return view('customer.payments.create', compact('order', 'type'));
    }

    public function store(Request $request, $orderId)
    {
        $order = auth()->user()->orders()
            ->findOrFail($orderId);

        $validated = $request->validate([
            'payment_type' => ['required', 'in:dp,remaining'],
            'payment_method' => ['required', 'string'],
            'proof_image' => [
                'nullable',
                'required_if:payment_method,qris',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'payment_type.required' => 'Jenis pembayaran tidak valid.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'proof_image.required_if' => 'Silakan unggah bukti pembayaran.',
            'proof_image.image' => 'File harus berupa gambar.',
            'proof_image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $type = $validated['payment_type'];
        $method = $validated['payment_method'];

        // Tentukan metode pembayaran yang diperbolehkan
        $allowedMethods = $type === 'dp'
            ? ['qris']
            : (
                $order->shipping_method === 'pickup'
                    ? ['qris', 'cash']
                    : ['qris']
            );

        if (!in_array($method, $allowedMethods)) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment_method' => 'Metode pembayaran tidak tersedia untuk pesanan ini.'
                ]);
        }

        // Validasi pembayaran DP
        if ($type === 'dp') {
            if ($order->payments()
                ->where('payment_type', 'dp')
                ->whereIn('status', ['pending', 'verified'])
                ->exists()) {
                return redirect()
                    ->route('customer.orders.show', $order->id)
                    ->with('info', 'Pembayaran DP sudah dikirim atau diverifikasi.');
            }

            $amount = $order->dp_amount;
        }

        // Validasi pembayaran pelunasan
        else {
            $dpVerified = $order->payments()
                ->where('payment_type', 'dp')
                ->where('status', 'verified')
                ->exists();

            if (!$dpVerified) {
                return redirect()
                    ->route('customer.orders.show', $order->id)
                    ->with('error', 'DP harus diverifikasi terlebih dahulu.');
            }

            if ((float) $order->remaining_amount <= 0) {
                return redirect()
                    ->route('customer.orders.show', $order->id)
                    ->with('info', 'Pesanan ini sudah lunas.');
            }

            if ($order->payments()
                ->where('payment_type', 'remaining')
                ->whereIn('status', ['pending', 'verified'])
                ->exists()) {
                return redirect()
                    ->route('customer.orders.show', $order->id)
                    ->with('info', 'Pembayaran pelunasan sudah dikirim atau diverifikasi.');
            }

            $amount = $order->remaining_amount;
        }

        // Simpan bukti pembayaran jika menggunakan QRIS
        $proofPath = null;

        if ($method === 'qris') {
            $proofPath = $request->file('proof_image')
                ->store('payment-proofs', 'public');
        }

        // Simpan pembayaran
        $order->payments()->create([
            'payment_number' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'payment_type' => $type,
            'payment_method' => $method,
            'amount' => $amount,
            'proof_image' => $proofPath,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        $message = $type === 'dp'
            ? 'Bukti pembayaran DP berhasil dikirim. Silakan tunggu verifikasi Admin.'
            : (
                $method === 'cash'
                    ? 'Pilihan pembayaran tunai berhasil dicatat. Silakan bayar saat mengambil pesanan di toko.'
                    : 'Bukti pembayaran pelunasan berhasil dikirim. Silakan tunggu verifikasi Admin.'
            );

        return redirect()
            ->route('customer.orders.show', $order->id)
            ->with('success', $message);
    }
}
