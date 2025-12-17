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
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->bigIncrements('id_detail');
            $table->unsignedBigInteger('pesanan_id');
            $table->string('nama', 255)->nullable();
            $table->string('instansi', 255)->nullable();
            $table->string('judul', 255)->nullable();
            $table->text('email')->nullable();
            $table->string('jenis', 255)->nullable();
            $table->string('ukuran', 255)->nullable();
            $table->string('font', 255)->nullable();
            $table->string('warna', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->unsignedInteger('custom')->nullable();
            $table->string('custom_file', 255)->nullable();
            $table->string('no_telp', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->text('upload_file')->nullable();
            $table->unsignedInteger('pesan_antar')->nullable();
            $table->timestamps();

            $table->foreign('pesanan_id')->references('id_pesanan')->on('pesanan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
