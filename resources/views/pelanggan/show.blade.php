@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Riwayat Transaksi: {{ $pelanggan->nama }} ({{ $pelanggan->no_hp }})</h4>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card table-responsive">
        <table class="table table-bordered mb-0">
            <thead>
                <tr><th>No Nota</th><th>Tgl Masuk</th><th>Estimasi Selesai</th><th>Total</th><th>Status Cucian</th><th>Status Bayar</th></tr>
            </thead>
            <tbody>
                @foreach($pelanggan->pesanans as $p)
                <tr>
                    <td><a href="{{ route('kasir.nota', $p->id) }}">{{ $p->no_nota }}</a></td>
                    <td>{{ $p->tanggal_masuk->format('d/m/Y') }}</td>
                    <td>{{ $p->estimasi_selesai->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $p->status_cucian }}</td>
                    <td>{{ $p->status_bayar }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection