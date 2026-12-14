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
        Schema::create('catalog_size_charts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('catalog_id')
                ->constrained('catalogs')
                ->cascadeOnDelete();

            $table->string('size_label'); // XS, S, M, L, XL, XXL

            // Detail ukuran dalam sentimeter
            $table->json('measurements')->nullable();

            $table->timestamps();

            $table->unique(['catalog_id', 'size_label']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_size_charts');
    }
};
