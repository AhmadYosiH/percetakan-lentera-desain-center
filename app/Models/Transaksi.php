<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'pesanan_id',
        'nama',
        'order_id_midtrans',
        'status',
        'tipe_pembayaran',
        'waktu_transaksi',
        'jumlah',
    ];

    public $timestamps = true;

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'id_pesanan');
    }
}
