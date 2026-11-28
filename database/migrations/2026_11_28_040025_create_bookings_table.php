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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 8)->unique();
            $table->foreignId('guest_id')
                ->constrained('guests')
                ->restrictOnDelete();
            $table->foreignId('room_type_id')
                ->constrained('room_types')
                ->restrictOnDelete();
            $table->foreignId('room_id')
                ->nullable()
                ->constrained('rooms')
                ->nullOnDelete();
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('jumlah_tamu');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('pajak', 12, 2);
            $table->decimal('biaya_layanan', 12, 2);
            $table->decimal('total', 12, 2);
            $table->enum('status', [
                'menunggu_bayar',
                'dikonfirmasi',
                'check_in',
                'check_out',
                'dibatalkan',
            ]);
            $table->text('catatan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
