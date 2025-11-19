@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Tambah Driver</h4>

    <form action="{{ route('master-driver.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Driver</label>
            <input type="text" name="nama_driver" class="form-control">
        </div>
        
        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>
        
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>
        
        <div class="mb-3">
            <label>SIM</label>
            <select name="type_sim" class="form-control">
                <option value="">-- Pilih SIM --</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
            </select>
        </div>

        <div class="mb-3">
            <label>SIM Number</label>
            <input type="text" name="sim_number" class="form-control">
        </div>

        <div class="mb-3">
            <label>SIM Expired</label>
            <input type="date" name="sim_expired" class="form-control">
        </div>

        <button class="btn btn-primary mt-2">Simpan</button>
        <a href="{{ route('master-driver.index') }}" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</div>
@endsection
