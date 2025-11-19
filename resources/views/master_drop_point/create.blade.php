@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Tambah Drop Point</h4>

    <form action="{{ route('master-drop-point.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Drop Point</label>
            <input type="text" name="nama_drop_point" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kota</label>
            <input type="text" name="kota" class="form-control">
        </div>        

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Latitude</label>
            <input type="text" name="latitude" class="form-control">
        </div>
        
        <div class="mb-3">
            <label>Longitude</label>
            <input type="text" name="longitude" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
