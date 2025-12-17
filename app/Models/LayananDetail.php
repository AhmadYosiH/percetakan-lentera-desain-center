<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananDetail extends Model
{
    use HasFactory;

    protected $table = 'layanan_detail';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'layanan_id',
        'nama_detail',
        'harga',
        'tersedia',
    ];

    protected $casts = [
        'tersedia' => 'boolean',
        'harga'    => 'integer',
    ];
    
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id', 'id_layanan');
    }

    public function scopeTersedia($query)
    {
        return $query->where('tersedia', 1);
    }
}
