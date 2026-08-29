<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $table = 'penghuni';

    protected $primaryKey = 'id_penghuni';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama_lengkap',
        'jenis_kelamin',
        'pekerjaan',
        'no_hp',
        'alamat',
        'foto_ktp',
        'tanggal_lahir',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function sewa()
    {
        return $this->hasMany(
            Sewa::class,
            'id_penghuni',
            'id_penghuni'
        );
    }
}