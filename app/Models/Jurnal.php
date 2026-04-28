<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    use HasFactory;
    protected $fillable = [
        'perusahaan_id',
        'periode_id',
        'tanggal',
        'no_bukti',
        'keterangan',
    ];

    public function periode()
    {
        return $this->belongsTo(PeriodeAkuntansi::class, 'periode_id');
    }

    public function items()
    {
        return $this->hasMany(JurnalItem::class);
    }

}
