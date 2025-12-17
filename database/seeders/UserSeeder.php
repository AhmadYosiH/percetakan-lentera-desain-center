<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'lentera.design.center@gmail.com',
                'password' => Hash::make('R54Tv7vRuZqB'),
                'kontak' => null,
                'alamat' => 'Jl. Aluh Idut No.2, Kandangan Utara, Kandangan, Kabupaten Hulu Sungai Selatan',
                'status' => 0,
                'email_verified_at' => now(),
                'role_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pengguna Dummy',
                'email' => 'dummy.test@gmail.com',
                'password' => Hash::make('ABcd,1234'),
                'kontak' => '0812345678910',
                'alamat' => 'Jl. A. Yani, Kandangan, Hulu Sungai Selatan',
                'status' => 0,
                'email_verified_at' => now(),
                'role_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
