@extends('layouts.admin')

@section('content')

<div class="container">
    <h4 class="mb-4">List Transaksi Sewa Armada</h4>

    <!-- FILTER -->
    <form method="GET" action="{{ route('transaksi-sewa.index') }}" class="row g-3 mb-4">

        <div class="col-md-3">
            <label class="form-label">Armada</label>
            <select name="armada_id" class="form-control">
                <option value="">-- Semua Armada --</option>
                @foreach($armada as $a)
                    <option value="{{ $a->id }}" {{ request()->armada_id == $a->id ? 'selected' : '' }}>{{ $a->nama_armada }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Driver</label>
            <select name="driver_id" class="form-control">
                <option value="">-- Semua Driver --</option>
                @foreach($drivers as $d)
                    <option value="{{ $d->id }}" {{ request()->driver_id == $d->id ? 'selected' : '' }}>{{ $d->nama_driver }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Origin</label>
            <select name="origin_id" class="form-control">
                <option value="">-- Semua Origin --</option>
                @foreach($drops as $dp)
                    <option value="{{ $dp->id }}" {{ request()->origin_id == $dp->id ? 'selected' : '' }}>{{ $dp->nama_drop_point }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Destination</label>
            <select name="destination_id" class="form-control">
                <option value="">-- Semua Destination --</option>
                @foreach($drops as $dp)
                    <option value="{{ $dp->id }}" {{ request()->destination_id == $dp->id ? 'selected' : '' }}>{{ $dp->nama_drop_point }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ request()->start_date }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control" value="{{ request()->end_date }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">-- Semua Status --</option>
                <option value="Booking" {{ request()->status == 'Booking' ? 'selected' : '' }}>Booking</option>
                <option value="Berjalan" {{ request()->status == 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                <option value="Selesai" {{ request()->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Batal" {{ request()->status == 'Batal' ? 'selected' : '' }}>Cancel</option>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100">Filter</button>
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <a href="{{ route('transaksi-sewa.create') }}" class="btn btn-success">+ Tambah Transaksi</a>
        </div>
    </form>
    <!-- END FILTER -->

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Armada</th>
                <th>Driver</th>
                <th>Origin</th>
                <th>Destination</th>
                <th>Jarak KM</th>
                <th>Tgl Mulai Sewa</th>
                <th>Tgl Selesai Sewa</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($transaksi as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $t->armada->nama_armada }}</td>
                    <td>{{ $t->driver->nama_driver }}</td>
                    <td>{{ $t->origin->nama_drop_point }}</td>
                    <td>{{ $t->destination->nama_drop_point }}</td>
                    <td>{{ $t->jarak_km }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tgl_mulai_sewa)->format('d F Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tgl_selesai_sewa)->format('d F Y') }}</td>
                    <td>
                        <span class="badge bg-info">{{ ucfirst($t->status) }}</span>
                        @if ($t->status == 'Booking')
                            <form action="{{ route('transaksi-sewa.start', $t->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-primary">Mulai</button>
                            </form>

                            <form action="{{ route('transaksi-sewa.batal', $t->id) }}" method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin membatalkan transaksi ini?')"
                                style="display:inline;">
                              @csrf
                              @method('POST')
                              <button type="submit" class="btn btn-danger btn-sm">
                                  Batal
                              </button>
                          </form>
                          
                        @endif

                        @if ($t->status == 'Berjalan')
                            <form action="{{ route('transaksi-sewa.finish', $t->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success">Selesaikan</button>
                            </form>
                        @endif

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- PAGINATION -->
    <div class="mt-3">
        {{ $transaksi->appends(request()->query())->links() }}
    </div>
</div>

@endsection
