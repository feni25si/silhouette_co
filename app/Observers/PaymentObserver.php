<?php

namespace App\Observers;

use App\Models\Payment;
use App\Notifications\PaymentStatusNotification;

class PaymentObserver
{
    public function updated(Payment $payment): void
    {
        if (! $payment->wasChanged('status')) {
            return;
        }

        $statusMessages = [
            'verified' => 'Pembayaranmu telah berhasil diverifikasi.',
            'rejected' => 'Pembayaranmu ditolak. Silakan periksa catatan pembayaran dan unggah ulang bukti pembayaran.',
        ];

        if (! isset($statusMessages[$payment->status])) {
            return;
        }

        $payment->loadMissing('order.user');

        $payment->order->user?->notify(
            new PaymentStatusNotification(
                $payment,
                'Pembaruan Pembayaran',
                "Pembayaran {$payment->payment_number}: {$statusMessages[$payment->status]}"
            )
        );
    }
}
