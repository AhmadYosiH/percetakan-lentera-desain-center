<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'nama_layanan',
        'deskripsi',
        'jenis_perhitungan',
        'tersedia',
        'gambar',
    ];

    public $timestamps = false;

    public function formLayanans()
    {
        return $this->hasMany(FormLayanan::class, 'layanan_id', 'id_layanan');
    }

    public function layananDetails()
    {
        return $this->hasMany(LayananDetail::class, 'layanan_id', 'id_layanan');
    }
}
