<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterArmada extends Model
{
    protected $table = 'master_armada';

    protected $fillable = [
        'nama_armada',
        'kategori',
        'kapasitas',
        'stock'
    ];

    public function harga()
    {
        return $this->hasOne(MasterHargaArmada::class, 'armada_id');
    }
}
