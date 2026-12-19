<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_transaksi')->unique();
            $table->double('subtotal');
            $table->double('diskon_pesanan')->default(0);
            $table->double('biaya_pengiriman')->default(0);
            $table->double('total_pembayaran');
            $table->string('kode_promo')->nullable();
            $table->string('metode_pembayaran');
            $table->string('status_pembayaran')->default('Lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};