<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'phone',
        'booking_type',
        'booking_date',
        'session',
        'notes',
        'status',
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];
}
