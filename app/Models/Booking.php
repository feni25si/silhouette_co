<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'booking_type',
        'booking_date',
        'session',
        'notes',
        'status',
        'active_slot_key',
        'active_user_id',
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];

    // Relasi booking dengan akun pelanggan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
