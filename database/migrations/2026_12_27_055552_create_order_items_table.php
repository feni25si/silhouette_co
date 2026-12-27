<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('catalog_id')
                ->nullable()
                ->constrained('catalogs')
                ->nullOnDelete();

            // Menyimpan identitas produk saat pesanan dibuat
            $table->string('product_name');

            $table->foreignId('catalog_color_id')
                ->nullable()
                ->constrained('catalog_colors')
                ->nullOnDelete();

            $table->string('color_name')->nullable();

            $table->foreignId('catalog_size_chart_id')
                ->nullable()
                ->constrained('catalog_size_charts')
                ->nullOnDelete();

            $table->string('size_label')->nullable();

            // standard atau custom
            $table->string('size_type')->default('standard');

            // Menyimpan ukuran khusus yang diisi pelanggan
            $table->json('custom_measurements')->nullable();

            $table->unsignedInteger('quantity')->default(1);

            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};