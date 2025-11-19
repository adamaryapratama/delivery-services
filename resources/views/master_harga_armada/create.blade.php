@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Tambah Harga Armada</h4>

    <form action="{{ route('master-harga-armada.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Armada</label>
            <select name="armada_id" class="form-control">
                <option selected disabled>-- Pilih Armada --</option>
                @foreach($armada as $a)
                <option value="{{ $a->id }}">{{ $a->nama_armada }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Harga / Hari</label>
            <input type="number" name="harga_per_hari" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
