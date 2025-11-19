@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Edit Driver</h4>

    <form action="{{ route('master-driver.update', $master_driver->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Nama Driver</label>
            <input type="text" name="nama_driver" class="form-control"
                   value="{{ $master_driver->nama_driver }}">
        </div>
        
        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control"
                   value="{{ $master_driver->no_hp }}">
        </div>
        
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $master_driver->alamat }}</textarea>
        </div>
        
        <div class="mb-3">
            <label>TYPE SIM</label>
            <select name="sim" class="form-control">
                <option value="">-- Pilih SIM --</option>
                <option value="A" {{ ($master_driver->type_sim ?? '')=='A' ? 'selected' : '' }}>A</option>
                <option value="B" {{ ($master_driver->type_sim ?? '')=='B' ? 'selected' : '' }}>B</option>
                <option value="C" {{ ($master_driver->type_sim ?? '')=='C' ? 'selected' : '' }}>C</option>
            </select>
        </div>

        <div class="mb-3">
            <label>SIM Number</label>
            <input type="text" name="sim_number" class="form-control" value={{ $master_driver->sim_number }}>
        </div>

        <div class="mb-3">
            <label>SIM Expired</label>
            <input type="date" name="sim_expired" class="form-control" value={{ $master_driver->sim_expired }}>
        </div>
        
        <button class="btn btn-primary mt-2">Update</button>
        <a href="{{ route('master-driver.index') }}" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
@endsection
