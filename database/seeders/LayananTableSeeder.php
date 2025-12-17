<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('layanan')->insert([
            [
                'id_layanan'       => 1,
                'nama_layanan'     => 'Leaflet',
                'deskripsi'        => '<ul>
                    <li><strong>Harga:</strong> Rp7.000 / 10 lembar</li>
                    <li><strong>Bahan:</strong> Art Paper</li>
                    <li><strong>Ukuran:</strong> A5 / A4</li>
                    <li><strong>Ketersediaan Warna:</strong> Tidak ada</li>
                    <li><strong>Waktu Pengerjaan:</strong> ±1 hari (tergantung jumlah)</li>
                </ul>
                <div><strong>Deskripsi:</strong> Cetak leaflet promosi, brosur, atau informasi dengan hasil cetak tajam dan bahan Art Paper berkualitas tinggi. Tersedia pilihan ukuran A5 dan A4.</div>',
                'jenis_perhitungan' => 'per_ukuran',
                'tersedia'          => 1,
                'gambar'            => 'layanan_68f09aa426ff51.71368782.webp',
            ],
            [
                'id_layanan'       => 2,
                'nama_layanan'     => 'Stempel',
                'deskripsi'        => '<ul>
                    <li><strong>Harga:</strong> Rp80.000 / pcs</li>
                    <li><strong>Bahan:</strong> Karet Runaflek</li>
                    <li><strong>Ukuran:</strong> Standar</li>
                    <li><strong>Waktu Pengerjaan:</strong> ±1 hari (tergantung jumlah)</li>
                </ul>
                <div><strong>Deskripsi:</strong> Layanan pembuatan stempel karet berkualitas dengan desain standar. Cocok untuk kebutuhan administrasi, bisnis, atau pribadi. Proses cepat dan hasil tajam.</div>',
                'jenis_perhitungan' => 'per_item',
                'tersedia'          => 1,
                'gambar'            => 'layanan_68f09aad7a3855.68789392.webp',
            ],
            [
                'id_layanan'       => 3,
                'nama_layanan'     => 'Spanduk',
                'deskripsi'        => '<ul>
                    <li><strong>Harga:</strong> Rp17.000 – Rp25.000 per meter atau per buah</li>
                    <li><strong>Bahan:</strong> Flexi China &amp; Flexi Korea</li>
                    <li><strong>Ukuran:</strong> Bebas (custom)</li>
                    <li><strong>Waktu Pengerjaan:</strong> ±2–3 hari (tergantung jumlah dan ukuran)</li>
                </ul>
                <div><strong>Deskripsi:</strong> Pembuatan spanduk dengan bahan Flexi China atau Korea, cocok untuk berbagai kebutuhan promosi indoor maupun outdoor. Ukuran dan desain bisa disesuaikan sesuai permintaan.</div>',
                'jenis_perhitungan' => 'per_ukuran',
                'tersedia'          => 1,
                'gambar'            => 'layanan_68f09ab5472ea8.71347603.webp',
            ],
            [
                'id_layanan'       => 4,
                'nama_layanan'     => 'Name Tag',
                'deskripsi'        => '<ul>
                    <li><strong>Harga:</strong> Rp25.000 – Rp35.000 / pcs</li>
                    <li><strong>Bahan:</strong> Plastik &amp; Mika</li>
                    <li><strong>Ukuran:</strong> 2 × 8 cm</li>
                    <li><strong>Waktu Pengerjaan:</strong> ±1 hari (tergantung jumlah)</li>
                </ul>
                <div><strong>Deskripsi:</strong> Name tag profesional berbahan plastik atau mika, ideal untuk kebutuhan kantor, seminar, maupun event. Tersedia opsi desain custom dan finishing berkualitas.</div>',
                'jenis_perhitungan' => 'per_item',
                'tersedia'          => 1,
                'gambar'            => 'layanan_68f09abcbaa6a3.13062620.webp',
            ],
            [
                'id_layanan'       => 5,
                'nama_layanan'     => 'ID Card',
                'deskripsi'        => '<ul>
                    <li><strong>Harga:</strong> Rp20.000 – Rp30.000 / pcs</li>
                    <li><strong>Bahan:</strong> Teslin + Laminasi atau PVC</li>
                    <li><strong>Ukuran:</strong> 8,6 × 5,4 cm</li>
                    <li><strong>Waktu Pengerjaan:</strong> ±1 hari (tergantung jumlah)</li>
                </ul>
                <div><strong>Deskripsi:</strong> Layanan cetak ID Card dengan bahan Teslin berlaminasi atau PVC berkualitas tinggi. Hasil tajam dan cocok untuk identitas karyawan, anggota, atau pelajar.</div>',
                'jenis_perhitungan' => 'per_item',
                'tersedia'          => 1,
                'gambar'            => 'layanan_68f0b08adb5564.59922132.webp',
            ],
            [
                'id_layanan'       => 6,
                'nama_layanan'     => 'Kop Surat',
                'deskripsi'        => '<ul>
                    <li><strong>Harga:</strong> Rp150.000 / rim</li>
                    <li><strong>Bahan:</strong> Kertas HVS</li>
                    <li><strong>Ukuran:</strong> A4</li>
                    <li><strong>Ketersediaan Warna:</strong> Tidak ada</li>
                    <li><strong>Waktu Pengerjaan:</strong> ±2 hari (tergantung jumlah)</li>
                </ul>
                <div><strong>Deskripsi:</strong> Cetak kop surat resmi untuk instansi, bisnis, atau organisasi. Menggunakan kertas HVS tebal dengan hasil cetak tajam dan profesional.</div>',
                'jenis_perhitungan' => 'per_item',
                'tersedia'          => 1,
                'gambar'            => 'layanan_68f0a31dc6ea87.74487332.jpg',
            ],
        ]);
    }
}
