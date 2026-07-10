<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_orders', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('jenis_kaca');

            $table->decimal('panjang', 8, 2);

            $table->decimal('lebar', 8, 2);

            $table->decimal('ketebalan', 5, 2);

            $table->string('warna')->nullable();

            $table->string('jenis_aluminium')->nullable();

            $table->string('gambar_desain')->nullable();

            $table->text('catatan')->nullable();

            $table->decimal('estimasi_harga', 12, 2)->nullable();

            $table->enum('status', [
                'Menunggu',
                'Diproses',
                'Disetujui',
                'Ditolak',
                'Selesai'
            ])->default('Menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};