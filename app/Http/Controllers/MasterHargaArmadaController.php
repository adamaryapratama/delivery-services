<?php

namespace App\Http\Controllers;

use App\Models\MasterHargaArmada;
use App\Models\MasterArmada;
use Illuminate\Http\Request;
use App\Http\Requests\StoreHargaArmadaRequest;

class MasterHargaArmadaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $sort = $request->sort ?? 'id';
        $order = $request->order ?? 'asc';

        // Jika sorting by nama_armada → gunakan subquery
        if ($sort === 'nama_armada') {
            $harga = MasterHargaArmada::with('armada')
                ->select('master_harga_armada.*')
                ->join('master_armada', 'master_armada.id', '=', 'master_harga_armada.armada_id')
                ->when($search, function ($q) use ($search) {
                    $q->where('master_armada.nama_armada', 'like', "%$search%");
                })
                ->orderBy('master_armada.nama_armada', $order)
                ->paginate(10);

        } else {
            $harga = MasterHargaArmada::with('armada')
                ->when($search, function ($q) use ($search) {
                    $q->whereHas('armada', function ($sub) use ($search) {
                        $sub->where('nama_armada', 'like', "%$search%");
                    });
                })
                ->orderBy($sort, $order)
                ->paginate(10);
        }

        return view('master_harga_armada.index', compact('harga', 'search', 'sort', 'order'));
    }


    public function create()
    {
        $armada = MasterArmada::orderBy('nama_armada')->get();
        return view('master_harga_armada.create', compact('armada'));
    }

    public function store(StoreHargaArmadaRequest $request)
    {
        MasterHargaArmada::create($request->validated());
        return redirect()->route('master-harga-armada.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = MasterHargaArmada::findOrFail($id);
        $armada = MasterArmada::orderBy('nama_armada')->get();
        return view('master_harga_armada.edit', compact('data', 'armada'));
    }

    public function update(StoreHargaArmadaRequest $request, $id)
    {
        $data = MasterHargaArmada::findOrFail($id);
        $data->update($request->validated());

        return redirect()->route('master-harga-armada.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        MasterHargaArmada::findOrFail($id)->delete();
        return redirect()->route('master-harga-armada.index')->with('success', 'Data berhasil dihapus');
    }
}
