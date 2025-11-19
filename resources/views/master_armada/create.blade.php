@extends('layouts.admin')

@section('content')
<div class="container">
    <h3>Tambah Armada</h3>

    <form action="{{ route('master-armada.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Armada</label>
            <input type="text" name="nama_armada" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="Kecil">Kecil</option>
                <option value="Besar">Besar</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Kapasitas (Ton)</label>
            <input type="number" step="0.01" name="kapasitas" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" min="0" required>
        </div>        

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('master-armada.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
