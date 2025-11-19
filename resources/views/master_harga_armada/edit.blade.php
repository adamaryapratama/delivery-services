@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Edit Harga Armada</h4>

    <form action="{{ route('master-harga-armada.update', $data->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Armada</label>
            <select name="armada_id" class="form-control">
                @foreach($armada as $a)
                <option value="{{ $a->id }}" @if($a->id == $data->armada_id) selected @endif>
                    {{ $a->nama_armada }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Harga / Hari</label>
            <input type="number" name="harga_per_hari" value="{{ $data->harga_per_hari }}" class="form-control">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
