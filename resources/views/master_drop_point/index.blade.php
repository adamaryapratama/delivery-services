@extends('layouts.admin')

@section('content')
<div class="container">

    <h4>Master Drop Point</h4>

    {{-- Filter --}}
    <form method="GET" class="row mb-3">
        <div class="col-md-7">
            <input type="text" name="search" placeholder="Cari drop point..." value="{{ $search }}" class="form-control d-inline">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('master-drop-point.index') }}" class="btn btn-secondary">Reset</a>
        </div>
        <div class="col-md-3 text-end">
            <a href="{{ route('master-drop-point.create') }}" class="btn btn-success btn-sm mb-2">+ Tambah Drop Point</a>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th><a href="?sort=id&order={{ $order === 'asc' ? 'desc' : 'asc' }}">#</a></th>
                <th><a href="?sort=nama_drop_point&order={{ $order === 'asc' ? 'desc' : 'asc' }}">Nama Drop Point</a></th>
                <th><a href="?sort=kota&order={{ $order === 'asc' ? 'desc' : 'asc' }}">Kota</a></th>
                <th>Koordinat</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($dropPoints as $dp)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $dp->nama_drop_point }}</td>
                <td>{{ $dp->kota }}</td>
                <td>{{ $dp->latitude }}, {{ $dp->longitude }}</td>
                <td>{{ $dp->alamat }}</td>

                <td>
                    <a href="{{ route('master-drop-point.edit', $dp->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('master-drop-point.destroy', $dp->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $dropPoints->links('pagination::bootstrap-5') }}

</div>
@endsection
