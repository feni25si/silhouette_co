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
        Schema::create('catalog_measurements', function (Blueprint $table) {
            $table->id();

            // Menghubungkan ukuran dengan produk katalog
            $table->foreignId('catalog_id')
                ->constrained('catalogs')
                ->cascadeOnDelete();

            // Informasi ukuran tubuh
            $table->string('measurement_name');
            $table->string('measurement_label');
            $table->string('unit')->default('cm');

            // Pengaturan ukuran
            $table->boolean('is_required')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_measurements');
    }
};
