<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiSewa extends Model
{
    protected $table = 'transaksi_sewa_armada';

    protected $fillable = [
        'armada_id',
        'driver_id',
        'user_id',
        'drop_point_asal',
        'drop_point_tujuan',
        'jarak_km',
        'tgl_mulai_sewa',
        'tgl_selesai_sewa',
        'total_harga',
        'jumlah_hari',
        'payment_amount',
        'payment_date',
        'status',
    ];

    public function armada()
    {
        return $this->belongsTo(MasterArmada::class, 'armada_id');
    }

    public function driver()
    {
        return $this->belongsTo(MasterDriver::class, 'driver_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function origin()
    {
        return $this->belongsTo(MasterDropPoint::class, 'drop_point_asal');
    }

    public function destination()
    {
        return $this->belongsTo(MasterDropPoint::class, 'drop_point_tujuan');
    }

    public function setStatusBooking()
    {
        $this->update(['status' => 'BOOKING']);
    }

    public function setStatusBerjalan()
    {
        $this->update(['status' => 'BERJALAN']);
    }

    public function setStatusSelesai()
    {
        $this->update(['status' => 'SELESAI']);
    }

    public function setStatusBatal()
    {
        $this->update(['status' => 'BATAL']);
    }


}
