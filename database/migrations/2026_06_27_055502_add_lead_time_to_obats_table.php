<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            // Menambahkan field lead_time setelah stok_maksimal
            $table->integer('lead_time')->default(0)->after('stok_maksimal')->comment('Waktu tunggu restok dalam hitungan hari');
        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            $table->dropColumn('lead_time');
        });
    }
};
