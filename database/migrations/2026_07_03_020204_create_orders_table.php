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
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            $table->string('kode_order')->unique();

$table->foreignId('user_id')->constrained()->onDelete('cascade');

$table->string('nama_penerima');

$table->string('email');

$table->string('no_hp');

$table->text('alamat');

$table->string('kota');

$table->string('provinsi');

$table->string('kode_pos');

$table->string('metode_pembayaran');

$table->decimal('subtotal',12,2);

$table->decimal('ongkir',12,2);

$table->decimal('total_harga',12,2);

$table->enum('status',[
'Pending',
'Diproses',
'Dikirim',
'Selesai',
'Dibatalkan'
])->default('Pending');

$table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};