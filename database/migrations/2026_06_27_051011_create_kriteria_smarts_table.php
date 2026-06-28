<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria_smarts', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kriteria')->unique(); // Misal: C1, C2, C3
            $table->string('nama_kriteria');
            $table->decimal('bobot', 5, 2)->comment('Bobot awal sebelum normalisasi');
            $table->enum('jenis', ['benefit', 'cost'])->default('benefit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria_smarts');
    }
};
