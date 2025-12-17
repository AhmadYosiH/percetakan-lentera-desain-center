<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryHarga extends Model
{
    use HasFactory;

    protected $table = 'history_harga';
    protected $primaryKey = 'id_history';
    protected $fillable = [
        'layanan_id',
        'detail_id',
        'harga_lama',
        'harga_baru',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id', 'id_layanan');
    }

    public function detail()
    {
        return $this->belongsTo(LayananDetail::class, 'detail_id', 'id_detail');
    }
}
