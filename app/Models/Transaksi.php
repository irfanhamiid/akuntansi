<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    protected $fillable = [
        'perusahaan_id',
        'jurnal_id',
        'tipe',
        'created_by'
    ];

    public function akun()
    {
        return $this->belongsTo(Akun::class, 'akun_id');
    }

    public function jurnal()
    {
        return $this->belongsTo(Jurnal::class,'jurnal_id');
    }
}
