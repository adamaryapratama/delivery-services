@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Edit Drop Point</h4>

    <form action="{{ route('master-drop-point.update', $data->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Nama Drop Point</label>
            <input type="text" name="nama_drop_point" value="{{ $data->nama_drop_point }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kota</label>
            <input type="text" name="kota" value="{{ $data->kota }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $data->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label>Latitude</label>
            <input type="text" name="latitude" value="{{ $data->latitude }}" class="form-control">
        </div>
        
        <div class="mb-3">
            <label>Longitude</label>
            <input type="text" name="longitude" value="{{ $data->longitude }}" class="form-control">
        </div>
        

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
