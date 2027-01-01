<?php

namespace App\Observers;

use App\Models\Booking;
use App\Notifications\BookingStatusNotification;

class BookingObserver
{
    /**
     * Kirim notifikasi ketika status booking berubah.
     */
    public function updated(Booking $booking): void
    {
        if ($booking->wasChanged('status')) {

            $statusLabels = [
                'pending' => 'Menunggu Konfirmasi',
                'confirmed' => 'Dikonfirmasi',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];

            $status = $statusLabels[$booking->status]
                ?? ucfirst(str_replace('_', ' ', $booking->status));

            $booking->user?->notify(
                new BookingStatusNotification(
                    $booking,
                    'Pembaruan Booking Kunjungan',
                    "Booking konsultasimu pada tanggal "
                    . $booking->booking_date->format('d-m-Y')
                    . " sesi {$booking->session} kini berstatus: {$status}."
                )
            );
        }
    }
}
