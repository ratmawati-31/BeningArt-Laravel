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
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            // Relasi kategori
            $table->foreignId('category_id')
                ->constrained()
                ->onDelete('cascade');

            // Informasi produk
            $table->string('nama_produk');
            $table->string('slug')->unique();
            $table->string('jenis_kaca');

            // Spesifikasi
            $table->decimal('ketebalan', 4, 1);
            $table->decimal('harga', 12, 2);
            $table->integer('stok');
            $table->decimal('berat', 8, 2)->default(0);

            // Status produk
            $table->enum('status', [
                'Aktif',
                'Nonaktif'
            ])->default('Aktif');

            // Deskripsi
            $table->text('deskripsi')->nullable();

            // Gambar
            $table->string('gambar')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};