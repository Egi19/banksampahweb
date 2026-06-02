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
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->string('detail_id', 30)->primary();
            $table->string('transaksi_id', 10);
            $table->foreign('transaksi_id')->references('transaksi_id')->on('transaksi')->onDelete('cascade');
            $table->string('sampah_id', 10);
            $table->foreign('sampah_id')->references('sampah_id')->on('sampah')->onDelete('cascade');
            $table->decimal('berat_kg', 15, 2);
            $table->decimal('harga_per_kg', 10, 2);
            $table->decimal('harga_total', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};
