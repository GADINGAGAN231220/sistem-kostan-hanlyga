<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $primaryKey = 'id_kamar';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_kostan',
        'nomor_kamar',
        'harga_per_bulan',
        'ukuran_kamar',
        'fasilitas',
        'status',
    ];

    public function kostan()
    {
        return $this->belongsTo(
            Kostan::class,
            'id_kostan',
            'id_kostan'
        );
    }

    public function sewa()
    {
        return $this->hasMany(
            Sewa::class,
            'id_kamar',
            'id_kamar'
        );
    }
}