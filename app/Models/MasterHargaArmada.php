<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterHargaArmada extends Model
{
    protected $table = 'master_harga_armada';

    protected $fillable = [
        'armada_id',
        'harga_per_hari',
    ];

    public function armada()
    {
        return $this->belongsTo(MasterArmada::class, 'armada_id');
    }
}
