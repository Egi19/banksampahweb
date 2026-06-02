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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('transaksi_id', 10)->primary();
            $table->string('kode_transaksi');
            $table->string('warga_id', 10);
            $table->foreign('warga_id')->references('warga_id')->on('warga')->onDelete('cascade');
            $table->string('petugas_id', 10);
            $table->foreign('petugas_id')->references('petugas_id')->on('petugas')->onDelete('cascade');
            $table->timestamp('tanggal_transaksi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
