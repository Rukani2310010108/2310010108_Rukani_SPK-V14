<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi')->unique(); // Misal: TRX-20260627-0001
            $table->date('tanggal_penjualan');
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->comment('Apoteker/Admin yang melayani');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
