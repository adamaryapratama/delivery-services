@extends('layouts.admin')

@section('content')
<div class="container">
    <h3>Edit Armada</h3>

    <form action="{{ route('master-armada.update', $armada->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Armada</label>
            <input type="text" name="nama_armada" class="form-control" value="{{ $armada->nama_armada }}" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="Kecil" {{ $armada->kategori == 'Kecil' ? 'selected' : '' }}>Kecil</option>
                <option value="Besar" {{ $armada->kategori == 'Besar' ? 'selected' : '' }}>Besar</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Kapasitas (Ton)</label>
            <input type="number" step="0.01" name="kapasitas" class="form-control" value="{{ $armada->kapasitas }}">
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" min="0" value="{{ $armada->stock }}" required>
        </div>        

        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('master-armada.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
