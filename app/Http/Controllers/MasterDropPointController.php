<?php

namespace App\Http\Controllers;

use App\Models\MasterDropPoint;
use Illuminate\Http\Request;
use App\Http\Requests\StoreDropPointRequest;

class MasterDropPointController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $sort = $request->sort ?? 'id';
        $order = $request->order ?? 'asc';

        $dropPoints = MasterDropPoint::when($search, function ($q) use ($search) {
                $q->where('nama_drop_point', 'like', "%$search%")
                  ->orWhere('kota', 'like', "%$search%");
            })
            ->orderBy($sort, $order)
            ->paginate(10);

        return view('master_drop_point.index', compact('dropPoints', 'search', 'sort', 'order'));
    }

    public function create()
    {
        return view('master_drop_point.create');
    }

    public function store(StoreDropPointRequest $request)
    {
        MasterDropPoint::create($request->validated());
        return redirect()->route('master_drop_point.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = MasterDropPoint::findOrFail($id);
        return view('master_drop_point.edit', compact('data'));
    }

    public function update(StoreDropPointRequest $request, $id)
    {
        $data = MasterDropPoint::findOrFail($id);
        $data->update($request->validated());

        return redirect()->route('master_drop_point.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        MasterDropPoint::findOrFail($id)->delete();
        return redirect()->route('master_drop_point.index')->with('success', 'Data berhasil dihapus');
    }
}
