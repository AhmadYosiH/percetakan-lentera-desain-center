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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->bigIncrements('id_pesanan');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('layanan_id')->nullable();
            $table->string('jumlah', 255)->nullable();
            $table->integer('harga')->nullable();
            $table->integer('total_harga')->nullable();
            $table->string('status_pembayaran', 255)->default('belum dibayar');
            $table->string('status_pesanan', 255)->default('pending');
            $table->timestamps();

            $table->foreign('user_id')->references('id_user')->on('users')->onDelete('restrict');
            $table->foreign('layanan_id')->references('id_layanan')->on('layanan')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
