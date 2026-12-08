<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Data pelanggan
            $table->string('customer_name');
            $table->string('phone', 20);

            // Jenis konsultasi
            $table->string('booking_type');

            // Jadwal kunjungan
            $table->date('booking_date');
            $table->string('session');

            // Catatan tambahan
            $table->text('notes')->nullable();

            // Status booking
            $table->string('status')->default('pending');

            // Satu booking untuk setiap sesi per tanggal
            $table->unique(
                ['booking_date', 'session'],
                'unique_booking_date_session'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};