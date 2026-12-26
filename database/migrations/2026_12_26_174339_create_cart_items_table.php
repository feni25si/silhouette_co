
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cart_id')
                ->constrained('carts')
                ->cascadeOnDelete();

            $table->foreignId('catalog_id')
                ->constrained('catalogs')
                ->cascadeOnDelete();

            $table->foreignId('catalog_color_id')
                ->nullable()
                ->constrained('catalog_colors')
                ->nullOnDelete();

            $table->foreignId('catalog_size_chart_id')
                ->nullable()
                ->constrained('catalog_size_charts')
                ->nullOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            // Harga produk saat dimasukkan ke keranjang
            $table->decimal('price', 12, 2);

            $table->timestamps();

            $table->index(['cart_id', 'catalog_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
