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

            // Relasi ke pesanan
            $table->foreignId('order_id')
                ->constrained()
                ->onDelete('cascade');

            // Metode pembayaran
            $table->string('metode_pembayaran');

            // Nama bank pengirim
            $table->string('bank_pengirim')->nullable();

            // Nama pemilik rekening
            $table->string('nama_pengirim')->nullable();

            // Nominal transfer
            $table->decimal('nominal', 12, 2);

            // Bukti transfer
            $table->string('bukti_transfer')->nullable();

            // Tanggal pembayaran
            $table->dateTime('tanggal_pembayaran')->nullable();

            // Status pembayaran
            $table->enum('status', [
                'Belum Bayar',
                'Menunggu Verifikasi',
                'Lunas',
                'Ditolak'
            ])->default('Belum Bayar');

            $table->timestamps();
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