<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_kriteria_smarts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_smart_id')->constrained('kriteria_smarts')->onDelete('cascade');
            $table->string('nama_sub_kriteria'); // Misal: "Sangat Kritis", "Stok Cukup"
            $table->integer('nilai_bobot_sub'); // Nilai parameter (1-100)
            $table->string('keterangan_parameter')->nullable(); // Batasan parameter (misal: < 10 pcs)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_kriteria_smarts');
    }
};
