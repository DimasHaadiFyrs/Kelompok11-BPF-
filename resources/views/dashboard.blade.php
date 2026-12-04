@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">Dashboard Operasional Laundry</h4>

    {{-- Ringkasan Cucian Hari Ini --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <h6 class="text-muted">Baru Masuk Hari Ini</h6>
                    <h2 class="text-primary mb-0">{{ $ringkasan['masuk'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body">
                    <h6 class="text-muted">Sedang Diproses</h6>
                    <h2 class="text-warning mb-0">{{ $ringkasan['diproses'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <h6 class="text-muted">Siap Diambil</h6>
                    <h2 class="text-success mb-0">{{ $ringkasan['siap_diambil'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Peringatan Stok Menipis --}}
    @if($stokMenipis->isNotEmpty())
    <div class="alert alert-danger">
        <strong>Peringatan Stok Hampir Habis:</strong>
        <ul class="mb-0 mt-1">
            @foreach($stokMenipis as $item)
                <li>{{ $item->nama }} — Sisa: <strong>{{ $item->stok_saat_ini }} {{ $item->satuan }}</strong> (Min: {{ $item->batas_minimum }} {{ $item->satuan }})</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="row g-3">
        {{-- Pesanan Prioritas Jatuh Tempo Hari Ini --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-danger text-white">Pesanan Prioritas Jatuh Tempo Hari Ini</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No Nota</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prioritasHariIni as $p)
                            <tr>
                                <td>{{ $p->no_nota }}</td>
                                <td>{{ $p->pelanggan->nama }}</td>
                                <td>
                                    @foreach($p->details as $d)
                                        <span class="badge {{ str_contains(strtolower($d->jenisLayanan->nama), 'cepat') ? 'bg-danger' : 'bg-secondary' }}">
                                            {{ $d->jenisLayanan->nama }} ({{ $d->jenisCucian->nama }})
                                        </span>
                                    @endforeach
                                </td>
                                <td><span class="badge bg-info text-dark">{{ $p->status_cucian }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada antrean jatuh tempo hari ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Selesai Tetapi Belum Bayar --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-warning">Selesai Tetapi Belum Bayar</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No Nota</th>
                                <th>Pelanggan</th>
                                <th>Tagihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($selesaiBelumBayar as $b)
                            <tr>
                                <td>{{ $b->no_nota }}</td>
                                <td>{{ $b->pelanggan->nama }}</td>
                                <td>Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Semua pesanan selesai sudah lunas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection