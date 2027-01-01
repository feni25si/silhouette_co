<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Booking;
use App\Observers\OrderObserver;
use App\Observers\BookingObserver;
use Illuminate\Support\ServiceProvider;
use App\Models\Payment;
use App\Observers\PaymentObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Order::observe(OrderObserver::class);
        Booking::observe(BookingObserver::class);
        Payment::observe(PaymentObserver::class);
    }
}
