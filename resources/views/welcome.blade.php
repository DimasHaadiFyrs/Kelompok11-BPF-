<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Cucian - Laundry Kelompok 11</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#e9f4f6; color:#12343f; }
        .kotak { background:#fff; border-radius:14px; padding:1.5rem; margin-bottom:1rem; }
    </style>
</head>
<body>
<main class="container py-4" style="max-width:640px">
    <h1 class="h4 fw-bold mb-3">Laundry Kelompok 11</h1>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @isset($pesanan)
        @php
            $tahap = ['Masuk', 'Diproses', 'Siap Diambil', 'Sudah Diambil'];
            $posisi = array_search($pesanan->status_cucian, $tahap);
        @endphp
        <div class="kotak">
            <h2 class="h5">Nota {{ $pesanan->no_nota }}: {{ $pesanan->status_cucian }}</h2>
            <div class="progress my-3"><div class="progress-bar" style="width: {{ ($posisi + 1) * 25 }}%"></div></div>
            <div>Perkiraan selesai: <strong>{{ $pesanan->estimasi_selesai->format('d/m/Y') }}</strong></div>
            @if($posisi < 2 && $pesanan->estimasi_selesai->lt(today()))
                <div class="alert alert-warning mt-2">Pesanan terlambat. Silakan hubungi kasir.</div>
            @endif
        </div>

        <div class="kotak">
            <h2 class="h6">Rincian</h2>
            @foreach($pesanan->details as $item)
                <div>{{ $item->jenisCucian->nama }}, {{ $item->jenisLayanan->nama }}, {{ $item->berat_kg + 0 }} kg</div>
            @endforeach
            <div class="fw-bold mt-2">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }} ({{ $pesanan->status_bayar }})</div>
        </div>

        <div class="kotak">
            <h2 class="h6">Keluhan</h2>
            <form action="{{ route('cek.keluhan') }}" method="POST">
                @csrf
                <textarea class="form-control mb-2" name="isi" maxlength="500" required></textarea>
                <button class="btn btn-warning">Kirim keluhan</button>
            </form>
            @foreach($keluhans as $k)
                <div class="border-top mt-2 pt-2">{{ $k->isi }} <span class="badge text-bg-secondary">{{ $k->status }}</span></div>
            @endforeach
        </div>
        <a href="{{ route('cek') }}">Cek nota lain</a>
    @else
        <form class="kotak" action="{{ route('cek.cari') }}" method="POST">
            @csrf
            <label class="form-label">Nomor nota</label>
            <input class="form-control mb-3" name="no_nota" value="{{ old('no_nota') }}" placeholder="LND-20261214-0001" required>
            <label class="form-label">4 angka terakhir nomor HP</label>
            <input class="form-control mb-3" name="hp_akhir" inputmode="numeric" maxlength="4" required>
            <button class="btn btn-warning w-100">Cek status</button>
        </form>
    @endisset

    <p class="small mt-3">Buka 10.00 - 22.00. Hari Minggu tutup lebih awal.</p>
</main>
</body>
</html>
