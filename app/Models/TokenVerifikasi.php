<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TokenVerifikasi extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'kode_otp',
        'expired_at',
        'is_used',
    ];
}
