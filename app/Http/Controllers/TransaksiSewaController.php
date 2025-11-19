<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MasterArmada;
use App\Models\MasterDriver;
use App\Models\MasterDropPoint;
use App\Models\TransaksiSewa;

class TransaksiSewaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $armada = MasterArmada::all();
        $drivers = MasterDriver::all();
        $drops = MasterDropPoint::all();

        $query = TransaksiSewa::with(['armada', 'driver', 'origin', 'destination', 'user']);

        // Jika bukan superadmin → hanya tampilkan transaksi miliknya
        if ($request->user()->role !== 'superadmin') {
            $query->where('user_id', $request->user()->id);
        }

        // Filter Armada
        if ($request->armada_id) {
            $query->where('armada_id', $request->armada_id);
        }

        // Filter Driver
        if ($request->driver_id) {
            $query->where('driver_id', $request->driver_id);
        }

        // Filter Origin
        if ($request->origin_id) {
            $query->where('origin_drop_point_id', $request->origin_id);
        }

        // Filter Destination
        if ($request->destination_id) {
            $query->where('destination_drop_point_id', $request->destination_id);
        }

        // Filter tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal_sewa', [$request->start_date, $request->end_date]);
        }

        // Filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Paging & sorting
        $transaksi = $query->orderBy('id', 'DESC')->paginate(10);

        return view('transaksi.index', compact('transaksi', 'armada', 'drivers', 'drops'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil data armada, driver, drop point untuk dropdown
        $armada = MasterArmada::orderBy('nama_armada')->get();
        $drivers = MasterDriver::orderBy('nama_driver')->get();
        $drops = MasterDropPoint::orderBy('nama_drop_point')->get();

        return view('transaksi.create', compact('armada', 'drivers', 'drops'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'armada_id' => 'required',
            'driver_id' => 'required',
            'drop_point_asal' => 'required',
            'drop_point_tujuan' => 'required',
            'tgl_mulai_sewa' => 'required|date',
            'tgl_selesai_sewa' => 'required|date',
        ]);

        // Ambil armada termasuk harga
        $armada = MasterArmada::with('harga')->findOrFail($request->armada_id);

        if (! $armada->harga) {
            return back()->withErrors(['armada_id' => 'Harga armada belum di-set!'])->withInput();
        }

        $harga_per_hari = $armada->harga->harga_per_hari;

        // hitung jumlah hari
        $tanggalMulai = new \Carbon\Carbon($request->tanggal_mulai);
        $tanggalSelesai = new \Carbon\Carbon($request->tanggal_selesai);
        $jumlah_hari = $tanggalMulai->diffInDays($tanggalSelesai) + 1; // termasuk hari pertama

        // total harga
        $total_harga = $jumlah_hari * $harga_per_hari;

        $origin = MasterDropPoint::find($request->drop_point_asal);
        $dest = MasterDropPoint::find($request->drop_point_tujuan);

        $jarak_km = $this->hitungJarakKm(
            $origin->latitude, 
            $origin->longitude,
            $dest->latitude, 
            $dest->longitude
        );

        // Check stock armada
        $armada = MasterArmada::findOrFail($request->armada_id);

        if ($armada->stock < 1) {
            return back()->withErrors([
                'armada_id' => 'Stock armada tidak tersedia!'
            ])->withInput();
        }

        // Rule: Armada kecil max jarak 750 KM
        if ($armada->kategori == 'Kecil' && $request->jarak_km > 750) {
            return back()->withErrors([
                'jarak_km' => 'Armada kecil tidak boleh disewa lebih dari 750 KM!'
            ])->withInput();
        }

        // Simpan transaksi
        TransaksiSewa::create([
            'armada_id' => $request->armada_id,
            'driver_id' => $request->driver_id,
            'user_id' => $request->user()->id,
            'drop_point_asal' => $request->drop_point_asal,
            'drop_point_tujuan' => $request->drop_point_tujuan,
            'jarak_km' => round($jarak_km),
            'tgl_mulai_sewa' => $request->tgl_mulai_sewa,
            'tgl_selesai_sewa' => $request->tgl_selesai_sewa,
            'jumlah_hari' => $jumlah_hari,
            'total_harga' => $total_harga,
        ]);

        // Kurangi stok armada
        $armada->decrement('stock', 1);

        return redirect()->route('transaksi-sewa.index')->with('success', 'Transaksi berhasil dibuat!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function hitungJarakKm($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // KM

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    public function start($id)
    {
        $transaksi = TransaksiSewa::findOrFail($id);

        if ($transaksi->status !== 'Booking') {
            return back()->with('error', 'Status tidak valid!');
        }

        $transaksi->setStatusBerjalan();

        return back()->with('success', 'Transaksi telah dimulai!');
    }

    public function finish($id)
    {
        $transaksi = TransaksiSewa::findOrFail($id);

        if ($transaksi->status !== 'Berjalan') {
            return back()->with('error', 'Status tidak valid!');
        }

        $transaksi->setStatusSelesai();

        // Kembalikan stok armada
        $transaksi->armada->increment('stock', 1);

        return back()->with('success', 'Transaksi telah diselesaikan!');
    }

    public function batal($id)
    {
        $trx = TransaksiSewa::findOrFail($id);

        if (!in_array($trx->status, ['Booking', 'Berjalan'])) {
            return back()->with('error', 'Transaksi tidak bisa dibatalkan');
        }

        // Jika sudah berjalan → kembalikan stok
        if ($trx->status == 'Berjalan') {
            $trx->armada->increment('stock', 1);
        }

        $trx->update(['status' => 'Batal']);

        return back()->with('success', 'Transaksi dibatalkan');
    }

}
