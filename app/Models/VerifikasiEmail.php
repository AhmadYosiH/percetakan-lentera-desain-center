<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiEmail extends Model
{
    protected $table = 'verifikasi_email';

    protected $fillable = [
        'user_id', 
        'kode_otp', 
        'expires_at', 
        'created_at'
    ];

    public $timestamps = true;
}
