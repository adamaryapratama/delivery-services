@extends('layouts.admin')

@section('content')
<div class="container">

    <h3 class="mb-3">Master Armada</h3>

    <!-- ========== FILTER ========== -->
    <form method="GET" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari nama armada...">
        </div>

        <div class="col-md-3">
            <select name="kategori" class="form-control">
                <option value="">-- Semua Kategori --</option>
                <option value="Kecil" {{ ($kategori ?? '') == 'Kecil' ? 'selected' : '' }}>Kecil</option>
                <option value="Besar" {{ ($kategori ?? '') == 'Besar' ? 'selected' : '' }}>Besar</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('master-armada.index') }}" class="btn btn-secondary">Reset</a>
        </div>

        <div class="col-md-3 text-end">
            <a href="{{ route('master-armada.create') }}" class="btn btn-success mb-3">+ Tambah Armada</a>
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
                    <a href="{{ route('master-armada.index', [
                        'sort_by' => 'id',
                        'sort_order' => ($sort_by == 'id' && $sort_order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        #
                    </a>
                </th>

                <th>
                    <a href="{{ route('master-armada.index', [
                        'sort_by' => 'nama_armada',
                        'sort_order' => ($sort_by == 'nama_armada' && $sort_order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Nama Armada
                    </a>
                </th>

                <th>
                    <a href="{{ route('master-armada.index', [
                        'sort_by' => 'kategori',
                        'sort_order' => ($sort_by == 'kategori' && $sort_order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Kategori
                    </a>
                </th>

                <th>
                    <a href="{{ route('master-armada.index', [
                        'sort_by' => 'kapasitas',
                        'sort_order' => ($sort_by == 'kapasitas' && $sort_order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Kapasitas
                    </a>
                </th>

                <th>
                    <a href="{{ route('master-armada.index', [
                        'sort_by' => 'stock',
                        'sort_order' => ($sort_by == 'stock' && $sort_order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Stock
                    </a>
                </th>

                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($armada as $a)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $a->nama_armada }}</td>
                    <td>{{ $a->kategori }}</td>
                    <td>{{ $a->kapasitas }}</td>
                    <td>{{ $a->stock }}</td>
                    <td>
                        <a href="{{ route('master-armada.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('master-armada.destroy', $a->id) }}" method="POST" class="d-inline"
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
    {{ $armada->appends(request()->query())->links('pagination::bootstrap-5') }}
    {{-- {{ $armada->links() }} --}}

</div>
@endsection
