<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'pesanan_id',
        'nama',
        'judul',
        'email',
        'jenis',
        'ukuran',
        'font',
        'warna',
        'alamat',
        'custom',
        'custom_file',
        'no_telp',
        'keterangan',
        'upload_file',
        'pesan_antar',
    ];

    public $timestamps = true;

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'id_pesanan');
    }
}
