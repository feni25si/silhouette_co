<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Menampilkan halaman booking
    public function index()
    {
        return view('booking.index');
    }

    // Mengecek sesi yang sudah dipesan pada tanggal tertentu
    public function availability(Request $request)
    {
        $request->validate([
            'date' => 'required|date_format:Y-m-d|after_or_equal:today',
        ]);

        $bookedSessions = Booking::where('booking_date', $request->date)
            ->pluck('session');

        return response()->json([
            'booked' => $bookedSessions,
        ]);
    }

    // Menyimpan booking pelanggan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'booking_type' => 'required|in:custom_order,bulk_order',
            'booking_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'session' => 'required|in:pagi,siang,sore',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            Booking::create($validated);
        } catch (QueryException $e) {
            // Menangani jika sesi sudah dipesan pelanggan lain
            if (($e->errorInfo[1] ?? null) == 1062) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'session' => 'Maaf, sesi ini sudah dipesan. Silakan pilih sesi lain.',
                    ]);
            }

            throw $e;
        }

        return redirect()
            ->route('booking.index')
            ->with('success', 'Booking berhasil dikirim! Menunggu konfirmasi admin.');
    }
}
