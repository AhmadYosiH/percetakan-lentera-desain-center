<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormLayanan extends Model
{
    use HasFactory;

    protected $table = 'layanan_form';

    protected $fillable = [
        'layanan_id',
        'nama_form',
        'tipe_form',
        'options',
        'urutan',
        'required',
    ];

    public $timestamps = true;
    
    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id', 'id_layanan');
    }
}
