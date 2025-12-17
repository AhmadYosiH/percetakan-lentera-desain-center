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
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->bigIncrements('id_notif');
            $table->unsignedBigInteger('pesanan_id');
            $table->unsignedBigInteger('user_id');
            $table->string('isi_notifikasi', 255)->nullable();
            $table->integer('status_baca')->default(0);
            $table->timestamp('waktu_kirim')->nullable();
            $table->timestamp('waktu_baca')->nullable();

            $table->foreign('pesanan_id')->references('id_pesanan')->on('pesanan')->onDelete('cascade');
            $table->foreign('user_id')->references('id_user')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
