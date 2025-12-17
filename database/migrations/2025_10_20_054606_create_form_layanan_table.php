<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_form', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('layanan_id');
            $table->string('nama_form');
            $table->string('tipe_form');
            $table->json('options')->nullable();
            $table->integer('urutan');
            $table->unsignedInteger('required')->default(0);
            $table->timestamps();

            $table->foreign('layanan_id')->references('id_layanan')->on('layanan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_form');
    }
};
