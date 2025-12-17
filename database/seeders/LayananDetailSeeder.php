<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananDetailSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('layanan_detail')->insert([
            // layanan_id = 1
            [
                'layanan_id' => 1,
                'nama_detail' => 'Art Paper A4',
                'harga' => 7000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'layanan_id' => 1,
                'nama_detail' => 'Art Paper A5',
                'harga' => 7000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // layanan_id = 2
            [
                'layanan_id' => 2,
                'nama_detail' => 'Runaflek',
                'harga' => 80000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // layanan_id = 3
            [
                'layanan_id' => 3,
                'nama_detail' => 'Flexi China',
                'harga' => 17000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'layanan_id' => 3,
                'nama_detail' => 'Flexi Korea',
                'harga' => 25000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // layanan_id = 4
            [
                'layanan_id' => 4,
                'nama_detail' => 'Plastik',
                'harga' => 25000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'layanan_id' => 4,
                'nama_detail' => 'Mika',
                'harga' => 35000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // layanan_id = 5
            [
                'layanan_id' => 5,
                'nama_detail' => 'Teslin',
                'harga' => 20000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'layanan_id' => 5,
                'nama_detail' => 'Laminasi & PVC',
                'harga' => 30000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // layanan_id = 6
            [
                'layanan_id' => 6,
                'nama_detail' => 'HVS A4',
                'harga' => 150000,
                'tersedia' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
