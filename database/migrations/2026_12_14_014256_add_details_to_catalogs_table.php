<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('catalogs', function (Blueprint $table) {
            // Informasi produk
            $table->string('material')->nullable();
            $table->string('production_time')->nullable();

            // Informasi promo
            $table->decimal('discount_price', 12, 2)->nullable();
            $table->date('promo_start')->nullable();
            $table->date('promo_end')->nullable();

            // Status produk
            $table->boolean('is_promo')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('catalogs', function (Blueprint $table) {
            $table->dropColumn([
                'material',
                'production_time',
                'discount_price',
                'promo_start',
                'promo_end',
                'is_promo',
            ]);
        });
    }
};
