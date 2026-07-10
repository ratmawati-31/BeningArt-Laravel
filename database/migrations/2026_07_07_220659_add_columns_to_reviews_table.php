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
        Schema::table('reviews', function (Blueprint $table) {
            $table->foreignId('order_detail_id')->after('product_id')->constrained()->cascadeOnDelete();
            $table->renameColumn('komentar', 'comment');
            $table->string('image')->nullable()->after('komentar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['order_detail_id']);
            $table->dropColumn('order_detail_id');
            $table->renameColumn('comment', 'komentar');
            $table->dropColumn('image');
        });
    }
};
