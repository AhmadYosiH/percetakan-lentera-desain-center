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
        Schema::create('history_harga', function (Blueprint $table) {
            $table->id('id_history');
            $table->unsignedBigInteger('layanan_id');
            $table->unsignedBigInteger('detail_id')->nullable();
            $table->integer('harga_lama')->nullable();
            $table->integer('harga_baru');
            $table->timestamps();

            $table->foreign('layanan_id')->references('id_layanan')->on('layanan')->onDelete('cascade');
            $table->foreign('detail_id')->references('id_detail')->on('layanan_detail')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_harga');
    }
};
