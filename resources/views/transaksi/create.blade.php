@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Transaksi Sewa Armada</h4>

    <form action="{{ route('transaksi-sewa.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Armada</label>
            <select name="armada_id" class="form-control">
                <option selected disabled>-- Pilih Armada --</option>
                @foreach($armada as $row)
                    <option value="{{ $row->id }}">{{ $row->nama_armada }} - Stock: {{ $row->stock }}</option>
                @endforeach
            </select>
            @error('armada_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Driver</label>
            <select name="driver_id" class="form-control">
                <option selected disabled>-- Pilih Driver --</option>
                @foreach($drivers as $d)
                    <option value="{{ $d->id }}">{{ $d->nama_driver }}</option>
                @endforeach
            </select>
            @error('driver_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Origin</label>
            <select name="drop_point_asal" class="form-control">
                <option selected disabled>-- Pilih Origin --</option>
                @foreach($drops as $dp)
                    <option value="{{ $dp->id }}">{{ $dp->nama_drop_point }} - {{ $dp->kota }}</option>
                @endforeach
            </select>
            @error('drop_point_asal') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Destination</label>
            <select name="drop_point_tujuan" class="form-control">
                <option selected disabled>-- Pilih Destination --</option>
                @foreach($drops as $dp)
                    <option value="{{ $dp->id }}">{{ $dp->nama_drop_point }} - {{ $dp->kota }}</option>
                @endforeach
            </select>
            @error('drop_point_tujuan') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Tanggal Mulai Sewa</label>
            <input type="date" name="tgl_mulai_sewa" class="form-control">
            @error('tgl_mulai_sewa') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai Sewa</label>
            <input type="date" name="tgl_selesai_sewa" class="form-control">
            @error('tgl_selesai_sewa') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('transaksi-sewa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
