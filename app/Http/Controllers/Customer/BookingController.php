<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class BookingController extends Controller
{
    // Menampilkan halaman booking
    public function index()
    {
        $bookings = auth()->user()
        ->bookings()
        ->latest()
        ->get();

    return view('booking.index', compact('bookings'));
    }

    // Mengecek sesi yang masih dipesan
    public function availability(Request $request)
    {
        $request->validate([
            'date' => 'required|date_format:Y-m-d|after_or_equal:today',
        ]);

        $bookedSessions = Booking::where('booking_date', $request->date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('session');

        return response()->json([
            'booked' => $bookedSessions,
        ]);
    }

    // Menyimpan booking pelanggan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_type' => 'required|in:custom_order',
            'booking_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'session' => 'required|in:pagi,siang,sore',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Mengambil data pelanggan dari akun yang sedang login
        $user = $request->user();

        // Pastikan pelanggan tidak memiliki booking aktif
        $activeBooking = Booking::where('active_user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($activeBooking) {
            return back()
                ->withInput()
                ->withErrors([
                    'booking' => 'Kamu masih memiliki booking aktif. Selesaikan atau batalkan booking sebelumnya untuk membuat booking baru.',
                ]);
        }

        // Membuat kunci slot dan pelanggan aktif
        $slotKey = $validated['booking_date'] . '|' . $validated['session'];

        try {
            Booking::create([
                'user_id' => $user->id,
                'customer_name' => $user->name,
                'phone' => $user->phone,
                'booking_type' => $validated['booking_type'],
                'booking_date' => $validated['booking_date'],
                'session' => $validated['session'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'active_slot_key' => $slotKey,
                'active_user_id' => $user->id,
            ]);
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) == 1062) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'booking' => 'Kamu masih memiliki booking aktif atau sesi tersebut sudah dipesan. Silakan pilih sesi lain.',
                    ]);
            }

            throw $e;
        }

        return redirect()
            ->route('booking.index')
            ->with('success', 'Booking berhasil dikirim! Menunggu konfirmasi admin.');
    }

    public function cancel($bookingId)
    {
        $booking = auth()->user()
            ->bookings()
            ->findOrFail($bookingId);

        if ($booking->status !== 'pending') {
            return redirect()->route('booking.index')
                ->with('error', 'Booking yang sudah dikonfirmasi tidak dapat dibatalkan.');
        }

        $booking->update([
            'status' => 'cancelled',
            'active_slot_key' => null,
            'active_user_id' => null,
        ]);

        return redirect()->route('booking.index')
            ->with('success', 'Booking berhasil dibatalkan.');
    }
}
