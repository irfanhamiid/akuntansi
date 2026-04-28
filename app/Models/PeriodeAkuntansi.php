<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeAkuntansi extends Model
{
    use HasFactory;
    protected $fillable = [
        'perusahaan_id',
        'nama_periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];
}
