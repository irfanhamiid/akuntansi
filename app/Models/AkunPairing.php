<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AkunPairing extends Model
{
    use HasFactory;

    protected $fillable = [
        'perusahaan_id',
        'akun_transaksi',
        'akun_sumber'
    ];

    public function akun_transaksi()
    {
        return $this->belongsTo(Akun::class, 'akun_transaksi');
    }

    public function akun_sumber()
    {
        return $this->belongsTo(Akun::class, 'akun_sumber');
    }
}
