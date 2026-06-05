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
        Schema::create('absen_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('nim');
            $table->string('nama');
            $table->foreignId('kegiatan_id')->constrained()->cascadeOnDelete();
            $table->timestamp('waktu_absen')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absen_kegiatans');
    }
};
