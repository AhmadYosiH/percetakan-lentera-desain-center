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
            $table->bigIncrements('id_transaksi');
            $table->unsignedBigInteger('pesanan_id')->nullable();
            $table->string('nama', 255)->nullable();
            $table->string('order_id_midtrans', 255)->nullable();
            $table->string('status', 255)->nullable();
            $table->string('tipe_pembayaran', 255)->nullable();
            $table->dateTime('waktu_transaksi')->nullable();
            $table->unsignedBigInteger('jumlah')->nullable();
            $table->timestamps();

            $table->foreign('pesanan_id')->references('id_pesanan')->on('pesanan')->onDelete('set null');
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
