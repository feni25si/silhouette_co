
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Identitas pesanan
            $table->string('order_number')->unique();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Data penerima
            $table->string('recipient_name');
            $table->string('phone', 20);
            $table->text('shipping_address')->nullable();

            // Pengiriman
            $table->enum('shipping_method', [
                'courier',
                'pickup'
            ]);

            $table->string('courier_name')->nullable();
            $table->string('tracking_number')->nullable();
            $table->decimal('shipping_cost', 12, 2)->default(0);

            // Ringkasan pembayaran
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('dp_amount', 12, 2);
            $table->decimal('remaining_amount', 12, 2);

            // Status pesanan dan pembayaran
            $table->string('order_status')->default('pending');
            $table->string('payment_status')->default('unpaid');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
