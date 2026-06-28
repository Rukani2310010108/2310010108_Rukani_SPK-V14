<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasi_restoks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_analisis')->unique(); // Misal: SPK-20260627
            $table->date('tanggal_analisis');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->comment('Aktor yang memproses SPK');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_restoks');
    }
};
