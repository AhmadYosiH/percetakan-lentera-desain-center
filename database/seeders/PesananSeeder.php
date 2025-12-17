<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pesanan;
use App\Models\DetailPesanan;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 PESANAN 1
        $pesanan1 = Pesanan::create([
            'user_id'           => 2,
            'layanan_id'        => 4,
            'jumlah'            => 4,
            'harga'             => 25000,
            'total_harga'       => 100000,
            'status_pembayaran' => 'sudah dibayar',
            'status_pesanan'    => 'selesai',
        ]);

        DetailPesanan::create([
            'pesanan_id'  => $pesanan1->id_pesanan ?? $pesanan1->id, // sesuaikan nama kolom PK
            'nama'        => 'DUMMY',
            'email'       => null,
            'jenis'       => 'Plastik',
            'ukuran'      => null,
            'font'        => null,
            'warna'       => null,
            'alamat'      => null,
            'custom'      => 1,
            'no_telp'     => null,
            'keterangan'  => 'dummy test',
            'upload_file' => null,
            'pesan_antar' => 0,
        ]);

        // 🔹 PESANAN 2
        $pesanan2 = Pesanan::create([
            'user_id'           => 2,
            'layanan_id'        => 5,
            'jumlah'            => 3,
            'harga'             => 20000,
            'total_harga'       => 60000,
            'status_pembayaran' => 'sudah dibayar',
            'status_pesanan'    => 'selesai',
        ]);

        DetailPesanan::create([
            'pesanan_id'  => $pesanan2->id_pesanan ?? $pesanan2->id,
            'nama'        => 'DUMMY',
            'email'       => null,
            'jenis'       => 'Teslin',
            'ukuran'      => null,
            'font'        => null,
            'warna'       => null,
            'alamat'      => null,
            'custom'      => 1,
            'no_telp'     => null,
            'keterangan'  => 'dummy test',
            'upload_file' => null,
            'pesan_antar' => 1,
        ]);

        // 🔹 PESANAN 3
        $pesanan3 = Pesanan::create([
            'user_id'           => 2,
            'layanan_id'        => 2,
            'jumlah'            => 6,
            'harga'             => 80000,
            'total_harga'       => 480000,
            'status_pembayaran' => 'sudah dibayar',
            'status_pesanan'    => 'selesai',
        ]);

        DetailPesanan::create([
            'pesanan_id'  => $pesanan3->id_pesanan ?? $pesanan3->id,
            'nama'        => 'DUMMY',
            'email'       => null,
            'jenis'       => null,
            'ukuran'      => null,
            'font'        => null,
            'warna'       => null,
            'alamat'      => null,
            'custom'      => 1,
            'no_telp'     => null,
            'keterangan'  => 'dummy test',
            'upload_file' => null,
            'pesan_antar' => 1,
        ]);
    }
}
