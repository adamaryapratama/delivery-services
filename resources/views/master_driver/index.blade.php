@extends('layouts.admin')

@section('content')
<div class="container">

    <h3 class="mb-3">Master Driver</h3>

    {{-- Filter --}}
    <form method="GET" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="nama" class="form-control"
                placeholder="Cari nama driver..." value="{{ request('nama') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="">-- Status --</option>
                <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>Aktif</option>
                <option value="nonaktif" {{ request('status')=='nonaktif'?'selected':'' }}>Nonaktif</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('master-driver.index') }}" class="btn btn-secondary">Reset</a>
        </div>

        <div class="col-md-3 text-end">
            <a href="{{ route('master-driver.create') }}" class="btn btn-success">+ Tambah Driver</a>
        </div>
    </form>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Table --}}
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th><a href="?sort=id&order={{ request('order')=='asc'?'desc':'asc' }}">#</a></th>
            <th><a href="?sort=nama_driver&order={{ request('order')=='asc'?'desc':'asc' }}">Nama Driver</a></th>
            <th><a href="?sort=no_hp&order={{ request('order')=='asc'?'desc':'asc' }}">No HP</a></th>
            <th><a href="?sort=type_sim&order={{ request('order')=='asc'?'desc':'asc' }}">Type SIM</a></th>
            <th><a href="?sort=sim_number&order={{ request('order')=='asc'?'desc':'asc' }}">SIM Number</a></th>
            <th><a href="?sort=sim_expired&order={{ request('order')=='asc'?'desc':'asc' }}">SIM Expired</a></th>
            <th width="140">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse($drivers as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->nama_driver }}</td>
                <td>{{ $d->no_hp }}</td>
                <td>{{ $d->type_sim }}</td>
                <td>{{ $d->sim_number }}</td>
                <td>@if ($d->sim_expired)
                    {{ $d->sim_expired->translatedFormat('d F Y') }}
                @else
                    -
                @endif</td>
                <td>
                    <a href="{{ route('master-driver.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form class="d-inline" method="POST"
                          action="{{ route('master-driver.destroy', $d->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus driver ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $drivers->links('pagination::bootstrap-5') }}

</div>
@endsection
