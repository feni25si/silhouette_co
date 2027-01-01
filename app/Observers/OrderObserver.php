<?php

namespace App\Observers;

use App\Models\Order;
use App\Notifications\OrderStatusNotification;

class OrderObserver
{
    /**
     * Kirim notifikasi ketika status pesanan berubah.
     */
    public function updated(Order $order): void
    {
        if ($order->wasChanged('order_status')) {
            $statusLabels = [
                'pending' => 'Menunggu Pembayaran',
                'confirmed' => 'Dikonfirmasi',
                'processing' => 'Sedang Diproses',
                'in_production' => 'Sedang Diproduksi',
                'quality_control' => 'Pemeriksaan Kualitas',
                'ready' => 'Siap Diambil atau Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];

            $status = $statusLabels[$order->order_status]
                ?? ucfirst(str_replace('_', ' ', $order->order_status));

            $order->user->notify(
                new OrderStatusNotification(
                    $order,
                    'Pembaruan Pesanan',
                    "Pesanan {$order->order_number} kini berstatus: {$status}."
                )
            );
        }
    }
}
