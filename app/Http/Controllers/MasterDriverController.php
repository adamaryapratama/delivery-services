<?php

namespace App\Http\Controllers;

use App\Models\MasterDriver;
use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use Illuminate\Http\Request;

class MasterDriverController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterDriver::query();

        // Filtering
        if ($request->nama) {
            $query->where('nama_driver', 'like', '%' . $request->nama . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Sorting
        $sort = $request->sort ?? 'id';
        $order = $request->order ?? 'desc';

        $query->orderBy($sort, $order);

        // Pagination
        $drivers = $query->paginate(10)->appends($request->query());

        return view('master_driver.index', compact('drivers'));
    }

    public function create()
    {
        return view('master_driver.create');
    }

    public function store(StoreDriverRequest $request)
    {
        MasterDriver::create($request->validated());

        return redirect()->route('master-driver.index')
            ->with('success', 'Driver berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $master_driver = MasterDriver::findOrFail($id);
        return view('master_driver.edit', compact('master_driver'));
    }

    public function update(UpdateDriverRequest $request, MasterDriver $master_driver)
    {
        $master_driver->update($request->validated());

        return redirect()->route('master-driver.index')
            ->with('success', 'Driver berhasil diperbarui.');
    }

    public function destroy(MasterDriver $master_driver)
    {
        $master_driver->delete();

        return redirect()->route('master-driver.index')
            ->with('success', 'Driver berhasil dihapus.');
    }
}