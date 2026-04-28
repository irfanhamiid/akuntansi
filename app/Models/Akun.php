<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Akun extends Model
{
    use HasFactory;
    protected $fillable = [
        'kelompok_id',
        'perusahaan_id',
        'nama_akun',
        'saldo_normal',
        'kode'
    ];

    public function kelompok()
    {
        return $this->belongsTo(KelompokAkun::class, 'kelompok_id');
    }

    public function jurnalItems()
    {
        return $this->hasMany(JurnalItem::class, 'akun_id');
    }
}
