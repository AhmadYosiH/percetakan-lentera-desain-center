<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_detail', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('layanan_id');
            $table->string('nama_detail');
            $table->integer('harga')->default(0);
            $table->integer('tersedia')->default(1);
            $table->timestamps();

            $table->foreign('layanan_id')->references('id_layanan')->on('layanan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_detail');
    }
};
