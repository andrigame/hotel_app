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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')
                ->unique()
                ->constrained('bookings')
                ->cascadeOnDelete();
            $table->enum('metode', ['virtual_account', 'e_wallet', 'kartu']);
            $table->decimal('jumlah', 12, 2);
            $table->enum('status', ['menunggu', 'lunas', 'gagal', 'refund']);
            $table->dateTime('waktu_bayar')->nullable();
            $table->string('referensi_gateway', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
