@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">Stok Bahan Baku</h4>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    {{-- Form Tambah Item Perlengkapan Baru --}}
    <form action="{{ route('stok.store') }}" method="POST" class="row g-2 mb-4">
        @csrf
        <div class="col-md-4"><input type="text" name="nama" class="form-control" placeholder="Nama bahan (Deterjen, Pewangi...)" required></div>
        <div class="col-md-2"><input type="text" name="satuan" class="form-control" placeholder="Satuan (Liter/Pack)" required></div>
        <div class="col-md-2"><input type="number" step="0.1" name="stok_saat_ini" class="form-control" placeholder="Stok Awal" required></div>
        <div class="col-md-2"><input type="number" step="0.1" name="batas_minimum" class="form-control" placeholder="Min. Peringatan" required></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">+ Tambah Bahan</button></div>
    </form>

    <div class="card table-responsive mb-4">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Perlengkapan</th><th>Sisa Stok</th><th>Batas Minimum</th><th>Catat Masuk / Pemakaian</th></tr>
            </thead>
            <tbody>
                @foreach($bahanBakus as $b)
                <tr>
                    <td>
                        <strong>{{ $b->nama }}</strong>
                        @if($b->stok_saat_ini <= $b->batas_minimum)
                            <span class="badge bg-danger ms-1">Menipis</span>
                        @endif
                    </td>
                    <td>{{ $b->stok_saat_ini }} {{ $b->satuan }}</td>
                    <td>
                        <form action="{{ route('stok.minimum', $b->id) }}" method="POST" class="d-flex gap-1" style="max-width: 170px;">
                            @csrf @method('PUT')
                            <input type="number" step="0.1" name="batas_minimum" class="form-control form-control-sm" value="{{ $b->batas_minimum }}">
                            <button class="btn btn-sm btn-outline-secondary">Set</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('stok.mutasi', $b->id) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            <select name="tipe" class="form-select form-select-sm" style="width: 145px;">
                                <option value="masuk">+ Belanja Masuk</option>
                                <option value="keluar">- Pemakaian</option>
                            </select>
                            <input type="number" step="0.1" min="0.1" name="jumlah" class="form-control form-control-sm" style="width: 90px;" placeholder="Qty" required>
                            <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Keterangan">
                            <button class="btn btn-sm btn-success">Catat</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection