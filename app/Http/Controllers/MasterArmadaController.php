<?php

namespace App\Http\Controllers;

use App\Models\MasterArmada;
use App\Http\Requests\StoreArmadaRequest;
use Illuminate\Http\Request;

class MasterArmadaController extends Controller
{
    public function index(Request $request)
    {
        // ambil filter
        $search = $request->search;
        $kategori = $request->kategori;

        // sorting
        $sort_by = $request->sort_by ?? 'id';
        $sort_order = $request->sort_order ?? 'desc';

        $armada = MasterArmada::query()
            ->when($search, function ($q) use ($search) {
                $q->where('nama_armada', 'like', "%$search%");
            })
            ->when($kategori, function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            })
            ->orderBy($sort_by, $sort_order)
            ->paginate(10)
            ->appends($request->query()); // supaya pagination tetap bawa query

        return view('master_armada.index', compact('armada', 'search', 'kategori', 'sort_by', 'sort_order'));
    }


    public function create()
    {
        return view('master_armada.create');
    }

    public function store(StoreArmadaRequest $request)
    {
        MasterArmada::create($request->validated());

        return redirect()
            ->route('master-armada.index')
            ->with('success', 'Armada berhasil ditambahkan');
    }

    public function edit($id)
    {
        $armada = MasterArmada::findOrFail($id);
        return view('master_armada.edit', compact('armada'));
    }

    public function update(StoreArmadaRequest $request, $id)
    {
        $armada = MasterArmada::findOrFail($id);
        $armada->update($request->validated());

        return redirect()
            ->route('master-armada.index')
            ->with('success', 'Armada berhasil diperbarui');
    }

    public function destroy($id)
    {
        MasterArmada::destroy($id);

        return redirect()
            ->route('master-armada.index')
            ->with('success', 'Armada berhasil dihapus');
    }
}
