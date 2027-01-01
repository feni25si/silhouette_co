<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $totalPayments = Payment::count();

        $pendingPayments = Payment::where('status', 'pending')->count();

        $verifiedPayments = Payment::where('status', 'verified')->count();

        $query = Payment::with('order')->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('payment_number', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%")
                            ->orWhere('recipient_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->paginate(10)->withQueryString();

        return view('admin.payments.index', compact(
            'payments',
            'totalPayments',
            'pendingPayments',
            'verifiedPayments'
        ));
    }

    public function show($id)
    {
        $payment = Payment::with('order.items', 'order.user')
            ->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }
}
