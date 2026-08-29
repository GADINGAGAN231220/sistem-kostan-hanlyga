<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kostan extends Model
{
    protected $table = 'kostan';

    protected $primaryKey = 'id_kostan';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama_kostan',
        'alamat',
        'foto',
        'aktif',
    ];

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'id_kostan', 'id_kostan');
    }
}