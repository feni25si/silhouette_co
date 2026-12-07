
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('measurement_profiles')) {
            return;
        }

        if (!Schema::hasColumn('measurement_profiles', 'profile_name')) {
            Schema::table('measurement_profiles', function (Blueprint $table) {
                $table->string('profile_name')->after('id');
                $table->string('owner')->after('profile_name');

                $table->decimal('lingkar_dada', 5, 2)->nullable();
                $table->decimal('lingkar_pinggang', 5, 2)->nullable();
                $table->decimal('lingkar_pinggul', 5, 2)->nullable();
                $table->decimal('tinggi_pinggul', 5, 2)->nullable();
                $table->decimal('lebar_bahu', 5, 2)->nullable();
                $table->decimal('panjang_badan', 5, 2)->nullable();
                $table->decimal('panjang_muka', 5, 2)->nullable();
                $table->decimal('panjang_punggung', 5, 2)->nullable();
                $table->decimal('panjang_dress', 5, 2)->nullable();
                $table->decimal('panjang_bawahan', 5, 2)->nullable();
                $table->decimal('lingkar_pisak', 5, 2)->nullable();
                $table->decimal('lingkar_paha', 5, 2)->nullable();
                $table->decimal('lingkar_bawah_celana', 5, 2)->nullable();
                $table->decimal('lingkar_ketiak', 5, 2)->nullable();
                $table->decimal('panjang_lengan', 5, 2)->nullable();
                $table->decimal('lingkar_lengan_atas', 5, 2)->nullable();
                $table->decimal('lingkar_pergelangan_tangan', 5, 2)->nullable();
                $table->decimal('tinggi_puncak_dada', 5, 2)->nullable();
                $table->decimal('jarak_puncak_dada', 5, 2)->nullable();
                $table->decimal('lingkar_leher', 5, 2)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data ukuran tetap aman.
    }
};

