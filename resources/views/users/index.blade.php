@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Master Data User</h4>

    {{-- Filter --}}
    <form method="GET" class="row mb-3">
        <div class="col-md-7">
            <input type="text" name="search" placeholder="Cari Nama..." value="{{ $search }}" class="form-control d-inline">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
        </div>
        <div class="col-md-3 text-end">
            <a href="{{ route('users.create') }}" class="btn btn-success btn-sm mb-2">+ Tambah User</a>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>
                    <a href="{{ route('users.index', [
                        'sort_by' => 'name',
                        'sort_order' => ($sort_by == 'name' && $sort_order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Nama
                    </a>
                </th>
                <th>
                    <a href="{{ route('users.index', [
                        'sort_by' => 'email',
                        'sort_order' => ($sort_by == 'email' && $sort_order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Email
                    </a>
                </th>
                <th>
                    <a href="{{ route('users.index', [
                        'sort_by' => 'role',
                        'sort_order' => ($sort_by == 'role' && $sort_order == 'asc') ? 'desc' : 'asc'
                    ] + request()->query()) }}">
                        Role
                    </a>
                </th>
                <th width="160px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ ucfirst($u->role) }}</td>
                <td>
                    <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
