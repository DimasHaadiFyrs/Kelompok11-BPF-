@extends('layouts.admin')

@section('content')
<div class="container py-3" style="max-width: 550px;">
    <div class="card" id="areaNota">
        <div class="card-body">
            <h5 class="text-center mb-1">NOTA TRANSAKSI LAUNDRY</h5>
            <p class="text-center text-muted small mb-3">{{ $pesanan->no_nota }}</p>
            <hr>
            <table class="table table-borderless table-sm mb-2">
                <tr><td>Pelanggan</td><td>: <strong>{{ $pesanan->pelanggan->nama }}</strong> ({{ $pesanan->pelanggan->no_hp }})</td></tr>
                <tr><td>Tanggal Masuk</td><td>: {{ $pesanan->tanggal_masuk->format('d/m/Y') }}</td></tr>
                <tr><td>Estimasi Selesai</td><td>: <strong>{{ $pesanan->estimasi_selesai->format('d/m/Y') }}</strong></td></tr>
                <tr><td>Status Bayar</td><td>: {{ $pesanan->status_bayar }} {{ $pesanan->metode_bayar ? '(' . $pesanan->metode_bayar . ')' : '' }}</td></tr>
            </table>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr><th>Item</th><th>Berat</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach($pesanan->details as $d)
                    <tr>
                        <td>{{ $d->jenisCucian->nama }} - {{ $d->jenisLayanan->nama }}</td>
                        <td>{{ $d->berat_kg }} kg</td>
                        <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="2">Total ({{ $pesanan->total_berat }} kg)</th><th>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th></tr>
                </tfoot>
            </table>
        </div>
    </div>
    <div class="mt-3 d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary">Cetak Nota</button>
        <a href="{{ route('kasir.index') }}" class="btn btn-secondary">Transaksi Baru</a>
    </div>
</div>
@endsection