<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckoutLog extends Model
{
    protected $table = 'checkout_log';

    protected $fillable = [
        'user_id',
        'order_id',
        'total',
        'snap_token',
    ];

    public $timestamps = true;
}
