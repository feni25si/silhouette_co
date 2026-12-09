
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
         // Hapus aturan unik lama pada tanggal dan sesi
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique('unique_booking_date_session');
        });

        // Tambahkan relasi akun pelanggan dan kunci booking aktif
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();

            $table->string('active_slot_key')->nullable()->unique();

            $table->unsignedBigInteger('active_user_id')
                ->nullable()
                ->unique();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['active_slot_key']);
            $table->dropUnique(['active_user_id']);
            $table->dropForeign(['user_id']);

            $table->dropColumn([
                'user_id',
                'active_slot_key',
                'active_user_id',
            ]);
        });
    }
};
