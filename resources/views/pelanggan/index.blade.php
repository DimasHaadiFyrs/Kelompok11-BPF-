@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">Data Pelanggan</h4>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="q" class="form-control" placeholder="Cari nama atau nomor HP..." value="{{ request('q') }}">
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Cari</button></div>
    </form>

    <div class="card table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Nama</th><th>Nomor HP</th><th>Alamat</th><th>Total Transaksi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($pelanggans as $pl)
                <tr>
                    <form action="{{ route('pelanggan.update', $pl->id) }}" method="POST">
                        @csrf @method('PUT')
                        <td><input type="text" name="nama" class="form-control form-control-sm" value="{{ $pl->nama }}" required></td>
                        <td><input type="text" name="no_hp" class="form-control form-control-sm" value="{{ $pl->no_hp }}" required></td>
                        <td><input type="text" name="alamat" class="form-control form-control-sm" value="{{ $pl->alamat }}"></td>
                        <td>{{ $pl->pesanans_count }} nota</td>
                        <td class="d-flex gap-1">
                            <button class="btn btn-sm btn-success">Ubah</button>
                            <a href="{{ route('pelanggan.show', $pl->id) }}" class="btn btn-sm btn-info text-white">Riwayat</a>
                        </td>
                    </form>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $pelanggans->links() }}</div>
</div>
@endsection