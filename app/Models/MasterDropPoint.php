<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterDropPoint extends Model
{
    protected $table = 'master_drop_point';

    protected $fillable = [
        'nama_drop_point',
        'kota',
        'alamat',
        'latitude',
        'longitude'
    ];
}
