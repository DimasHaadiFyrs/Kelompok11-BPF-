@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">Daftar Pesanan / Antrean Cucian</h4>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control" placeholder="Cari No Nota / Nama Pelanggan..." value="{{ request('q') }}">
        </div>
        <div class="col-md-3">
            <select name="status_cucian" class="form-select">
                <option value="">-- Semua Status Cucian --</option>
                @foreach(['Masuk', 'Diproses', 'Siap Diambil', 'Sudah Diambil'] as $st)
                    <option value="{{ $st }}" {{ request('status_cucian') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="status_bayar" class="form-select">
                <option value="">-- Semua Status Bayar --</option>
                @foreach(['Lunas', 'Belum Bayar'] as $sb)
                    <option value="{{ $sb }}" {{ request('status_bayar') === $sb ? 'selected' : '' }}>{{ $sb }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <div class="card table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No Nota</th>
                    <th>Pelanggan</th>
                    <th>Rincian Cucian</th>
                    <th>Estimasi Selesai</th>
                    <th>Status Cucian</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanans as $p)
                <tr>
                    <td><a href="{{ route('kasir.nota', $p->id) }}">{{ $p->no_nota }}</a></td>
                    <td>{{ $p->pelanggan->nama }}<br><small class="text-muted">{{ $p->pelanggan->no_hp }}</small></td>
                    <td>
                        @foreach($p->details as $d)
                            <div>{{ $d->jenisCucian->nama }} ({{ $d->jenisLayanan->nama }}) - {{ $d->berat_kg }} kg</div>
                        @endforeach
                    </td>
                    <td><strong>{{ $p->estimasi_selesai->format('d/m/Y') }}</strong></td>
                    <td><span class="badge bg-info text-dark">{{ $p->status_cucian }}</span></td>
                    <td>
                        <span class="badge {{ $p->status_bayar === 'Lunas' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $p->status_bayar }} {{ $p->metode_bayar ? '(' . $p->metode_bayar . ')' : '' }}
                        </span><br>
                        <small>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</small>
                    </td>
                    <td>
                        {{-- Tombol Update Status Pengerjaan: Operasional & Owner --}}
                        @if(in_array(auth()->user()->role, ['operasional', 'owner']) && $p->status_cucian !== 'Sudah Diambil')
                        <form action="{{ route('pesanan.status', $p->id) }}" method="POST" class="d-flex gap-1 mb-1">
                            @csrf @method('PATCH')
                            <select name="status_cucian" class="form-select form-select-sm">
                                @foreach(['Masuk', 'Diproses', 'Siap Diambil'] as $st)
                                    <option value="{{ $st }}" {{ $p->status_cucian === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-outline-primary">Simpan</button>
                        </form>
                        @endif

                        {{-- Tombol Pelunasan & Konfirmasi Diambil: Kasir & Owner --}}
                        @if(in_array(auth()->user()->role, ['kasir', 'owner']))
                            @if($p->status_bayar === 'Belum Bayar')
                            <form action="{{ route('pesanan.lunasi', $p->id) }}" method="POST" class="d-flex gap-1 mb-1">
                                @csrf @method('PATCH')
                                <select name="metode_bayar" class="form-select form-select-sm">
                                    <option value="Cash">Cash</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                                <button class="btn btn-sm btn-success">Lunasi</button>
                            </form>
                            @endif

                            @if($p->status_cucian === 'Siap Diambil' && $p->status_bayar === 'Lunas')
                            <form action="{{ route('pesanan.ambil', $p->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-dark w-100">Konfirmasi Diambil</button>
                            </form>
                            @endif
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $pesanans->links() }}</div>
</div>
@endsection