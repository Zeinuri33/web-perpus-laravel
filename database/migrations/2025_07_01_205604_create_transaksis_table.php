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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kasir');              // Nama kasir langsung (bukan relasi user_id)
            $table->integer('total_harga');       // Total belanja
            $table->integer('uang_dibayar');      // Uang yang diberikan pembeli
            $table->integer('uang_kembalian');    // Otomatis dihitung
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
