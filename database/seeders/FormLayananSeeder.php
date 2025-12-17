<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;
use App\Models\FormLayanan;

class FormLayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanan = [
            'Stempel' => [
                ['nama_form' => 'nama',        'tipe_form' => 'text',     'urutan' => 1, 'required' => true],
                ['nama_form' => 'jenis',       'tipe_form' => 'select',   'urutan' => 2, 'required' => true],
                ['nama_form' => 'upload',      'tipe_form' => 'file',     'urutan' => 3, 'required' => true],
                ['nama_form' => 'keterangan',  'tipe_form' => 'textarea', 'urutan' => 4, 'required' => true],
                [
                    'nama_form' => 'jumlah',
                    'tipe_form' => 'number',
                    'options'   => ['min' => 1, 'default' => 1],
                    'urutan'    => 5,
                    'required'  => true
                ],
                ['nama_form' => 'pesan_antar', 'tipe_form' => 'checkbox', 'urutan' => 6, 'required' => true],
            ],

            'Leaflet' => [
                ['nama_form' => 'nama',  'tipe_form' => 'text',   'urutan' => 1, 'required' => true],
                ['nama_form' => 'jenis', 'tipe_form' => 'select', 'urutan' => 2, 'required' => true],
                [
                    'nama_form' => 'ukuran',
                    'tipe_form' => 'ukuran',
                    'options'   => ['satuan' => 'cm'],
                    'urutan'    => 3,
                    'required'  => true
                ],
                [
                    'nama_form' => 'custom',
                    'tipe_form' => 'custom',
                    'options'   => ['files' => ['1_1761800078.png', '2_1761800078.png']],
                    'urutan'    => 4,
                    'required'  => true
                ],
                ['nama_form' => 'upload',     'tipe_form' => 'file',     'urutan' => 5, 'required' => true],
                ['nama_form' => 'keterangan', 'tipe_form' => 'textarea', 'urutan' => 6, 'required' => true],
                [
                    'nama_form' => 'jumlah',
                    'tipe_form' => 'number',
                    'options'   => ['min' => 10, 'default' => 10],
                    'urutan'    => 7,
                    'required'  => true
                ],
                ['nama_form' => 'pesan_antar', 'tipe_form' => 'checkbox', 'urutan' => 8, 'required' => true],
            ],

            'Spanduk' => [
                ['nama_form' => 'judul', 'tipe_form' => 'text',   'urutan' => 1, 'required' => true],
                ['nama_form' => 'jenis', 'tipe_form' => 'select', 'urutan' => 2, 'required' => true],
                [
                    'nama_form' => 'ukuran',
                    'tipe_form' => 'ukuran',
                    'options'   => ['satuan' => 'm'],
                    'urutan'    => 3,
                    'required'  => true
                ],
                [
                    'nama_form' => 'custom',
                    'tipe_form' => 'custom',
                    'options'   => ['files' => ['1_1763563541.png', '2_1763563541.png']],
                    'urutan'    => 4,
                    'required'  => true
                ],
                ['nama_form' => 'upload',     'tipe_form' => 'file',     'urutan' => 5, 'required' => true],
                ['nama_form' => 'keterangan', 'tipe_form' => 'textarea', 'urutan' => 6, 'required' => true],
                [
                    'nama_form' => 'jumlah',
                    'tipe_form' => 'number',
                    'options'   => ['min' => 1, 'default' => 1],
                    'urutan'    => 7,
                    'required'  => true
                ],
                ['nama_form' => 'pesan_antar', 'tipe_form' => 'checkbox', 'urutan' => 8, 'required' => true],
            ],

            'Name Tag' => [
                ['nama_form' => 'nama',  'tipe_form' => 'text',   'urutan' => 1, 'required' => true],
                ['nama_form' => 'jenis', 'tipe_form' => 'select', 'urutan' => 2, 'required' => true],
                [
                    'nama_form' => 'custom',
                    'tipe_form' => 'custom',
                    'options'   => ['files' => [
                        '1_1761798867.png','2_1761798867.png','3_1761798867.png',
                        '4_1761798867.png','5_1761798867.png','6_1761798867.png',
                        '7_1761798867.png','8_1761798867.png'
                    ]],
                    'urutan'    => 3,
                    'required'  => true
                ],
                ['nama_form' => 'upload',     'tipe_form' => 'file',     'urutan' => 4, 'required' => true],
                ['nama_form' => 'keterangan', 'tipe_form' => 'textarea', 'urutan' => 5, 'required' => true],
                [
                    'nama_form' => 'jumlah',
                    'tipe_form' => 'number',
                    'options'   => ['min' => 1, 'default' => 1],
                    'urutan'    => 6,
                    'required'  => true
                ],
                ['nama_form' => 'pesan_antar', 'tipe_form' => 'checkbox', 'urutan' => 7, 'required' => true],
            ],

            'ID Card' => [
                ['nama_form' => 'nama',     'tipe_form' => 'text',   'urutan' => 1, 'required' => true],
                ['nama_form' => 'instansi', 'tipe_form' => 'text',   'urutan' => 2, 'required' => true],
                ['nama_form' => 'jenis',    'tipe_form' => 'select', 'urutan' => 3, 'required' => true],
                [
                    'nama_form' => 'custom',
                    'tipe_form' => 'custom',
                    'options'   => ['files' => ['1_1761801591.png', '2_1761801591.png']],
                    'urutan'    => 4,
                    'required'  => true
                ],
                ['nama_form' => 'upload',     'tipe_form' => 'file',     'urutan' => 5, 'required' => true],
                ['nama_form' => 'keterangan', 'tipe_form' => 'textarea', 'urutan' => 6, 'required' => true],
                [
                    'nama_form' => 'jumlah',
                    'tipe_form' => 'number',
                    'options'   => ['min' => 1, 'default' => 1],
                    'urutan'    => 7,
                    'required'  => true
                ],
                ['nama_form' => 'pesan_antar', 'tipe_form' => 'checkbox', 'urutan' => 8, 'required' => true],
            ],

            'Kop Surat' => [
                ['nama_form' => 'nama',     'tipe_form' => 'text',     'urutan' => 1, 'required' => true],
                ['nama_form' => 'instansi', 'tipe_form' => 'text',     'urutan' => 2, 'required' => true],
                ['nama_form' => 'jenis',    'tipe_form' => 'select',   'urutan' => 3, 'required' => true],
                ['nama_form' => 'alamat',   'tipe_form' => 'textarea', 'urutan' => 4, 'required' => true],
                ['nama_form' => 'no_telp',  'tipe_form' => 'text',     'urutan' => 5, 'required' => true],
                ['nama_form' => 'email',    'tipe_form' => 'text',     'urutan' => 6, 'required' => true],
                ['nama_form' => 'upload',   'tipe_form' => 'file',     'urutan' => 7, 'required' => true],
                ['nama_form' => 'keterangan','tipe_form' => 'textarea','urutan' => 8, 'required' => true],
                [
                    'nama_form' => 'jumlah',
                    'tipe_form' => 'number',
                    'options'   => ['min' => 1, 'default' => 1],
                    'urutan'    => 9,
                    'required'  => true
                ],
                ['nama_form' => 'pesan_antar', 'tipe_form' => 'checkbox', 'urutan' => 10, 'required' => true],
            ],
        ];

        foreach ($layanan as $namaLayanan => $forms) {
            $layananModel = Layanan::where('nama_layanan', $namaLayanan)->first();

            if ($layananModel) {
                $urutan = 1;
                foreach ($forms as $form) {
                    FormLayanan::create([
                        'layanan_id' => $layananModel->id_layanan,
                        'nama_form' => $form['nama_form'],
                        'tipe_form' => $form['tipe_form'],
                        'options' => $form['options'] ?? null,
                        'urutan' => $urutan++, // otomatis naik 1 setiap form
                        'required' => $form['required'] ?? false,
                    ]);
                }
            } else {
                $this->command->warn("⚠️ Layanan '{$namaLayanan}' tidak ditemukan, dilewati...");
            }
        }
    }
}
