<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterDriver extends Model
{
    protected $table = 'master_driver';

    protected $fillable = [
        'nama_driver',
        'no_hp',
        'alamat',
        'type_sim',
        'sim_number',
        'sim_expired',
    ];

    protected $casts = [
        'sim_expired' => 'date',
    ];
}
