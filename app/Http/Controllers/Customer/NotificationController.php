<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    /**
     * Menampilkan daftar notifikasi pelanggan.
     */
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        $unreadCount = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('customer.notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Menandai notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(string $id)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url']
            ?? route('customer.notifications.index');

        return redirect()->to($url);
    }

    /**
     * Menandai semua notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route('customer.notifications.index')
            ->with('success', 'Semua notifikasi berhasil dibaca.');
    }
}
