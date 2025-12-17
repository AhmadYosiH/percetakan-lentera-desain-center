<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'user_id',
        'layanan_id',
        'jumlah',
        'harga',
        'total_harga',
        'status_pembayaran',
        'status_pesanan',
    ];

    public $timestamps = true;

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id', 'id_pesanan');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id', 'id_layanan');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'pesanan_id', 'id_pesanan');
    }
}
