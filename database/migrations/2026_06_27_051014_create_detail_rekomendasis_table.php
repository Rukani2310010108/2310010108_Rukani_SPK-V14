<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekomendasi_restok_id')->constrained('rekomendasi_restoks')->onDelete('cascade');
            $table->foreignId('obat_id')->constrained('obats')->onDelete('cascade');
            $table->decimal('nilai_akhir_smart', 5, 4)->comment('Hasil kalkulasi utilitas dikali bobot normalisasi');
            $table->integer('ranking');
            $table->enum('status_rekomendasi', ['Restok Segera', 'Pertimbangkan', 'Aman'])->default('Aman');
            $table->integer('saran_jumlah_restok')->comment('Kalkulasi dari formula Min-Max: Max - Stok Saat Ini');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_rekomendasis');
    }
};
