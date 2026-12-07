<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel log perubahan pesanan
        Schema::create('pesanan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->string('field');
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->timestamps();
        });

        // Tambah kolom pada tabel pembayaran untuk pembatalan
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->boolean('dibatalkan')->default(false);
            $table->text('alasan_batal')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn(['dibatalkan', 'alasan_batal']);
        });

        Schema::dropIfExists('pesanan_logs');
    }
};
