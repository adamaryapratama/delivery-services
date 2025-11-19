@extends('layouts.admin')

@section('content')
<div class="container">

    <h3 class="mb-3">Master Harga Armada</h3>

    <!-- ========== FILTER ========== -->
    <form method="GET" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari Armada...">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('master-harga-armada.index') }}" class="btn btn-secondary">Reset</a>
        </div>

        <div class="col-md-3 text-end">
            <a href="{{ route('master-harga-armada.create') }}" class="btn btn-success mb-3">+ Tambah Harga Armada</a>
        </div>
    </form>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif


    <!-- ========== TABLE ========== -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>
                    <a href="{{ route('master-harga-armada.index', [
                        'sort' => 'id',
                        'order' => ($sort == 'id' && $order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        #
                    </a>
                </th>

                <th>
                    <a href="{{ route('master-harga-armada.index', [
                        'sort' => 'nama_armada',
                        'order' => ($sort == 'nama_armada' && $order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Nama Armada
                    </a>
                </th>

                <th>
                    <a href="{{ route('master-harga-armada.index', [
                        'sort' => 'harga_per_hari',
                        'order' => ($sort == 'harga_per_hari' && $order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Harga / Hari
                    </a>
                </th>

                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($harga as $h)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $h->armada->nama_armada }}</td>
                    <td>Rp {{ number_format($h->harga_per_hari,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('master-harga-armada.edit', $h->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('master-harga-armada.destroy', $h->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin hapus?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- PAGING -->
    {{ $harga->appends(request()->query())->links('pagination::bootstrap-5') }}

</div>
@endsection
