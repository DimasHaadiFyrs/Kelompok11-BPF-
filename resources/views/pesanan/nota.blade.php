<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota {{ $pesanan->no_nota }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: "Courier New", monospace; font-size: 13px; color: #000; background: #eee; margin: 0; padding: 16px; }
        .nota { width: 300px; max-width: 100%; margin: 0 auto; background: #fff; padding: 16px; }
        h1 { font-size: 16px; text-align: center; margin: 0 0 2px; }
        .c { text-align: center; }
        .r { text-align: right; }
        hr { border: 0; border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
        .total td { font-weight: bold; font-size: 15px; }
        .aksi { text-align: center; margin-top: 16px; font-family: Arial, sans-serif; }
        .aksi a, .aksi button { font-size: 14px; padding: 8px 14px; margin: 0 4px; cursor: pointer; text-decoration: none; border: 1px solid #333; background: #fff; color: #000; border-radius: 4px; }
        @media print {
            body { background: #fff; padding: 0; }
            .nota { width: 100%; padding: 0; }
            .aksi { display: none; }
        }
    </style>
</head>
<body @if (request()->boolean('print')) onload="window.print()" @endif>
    <div class="nota">
        <h1>{{ config('app.name') }}</h1>
        <div class="c">Nota Transaksi</div>
        <hr>
        <table>
            <tr><td>No. Nota</td><td class="r">{{ $pesanan->no_nota }}</td></tr>
            <tr><td>Tanggal</td><td class="r">{{ $pesanan->created_at->format('d/m/Y H:i') }}</td></tr>
            <tr><td>Kasir</td><td class="r">{{ $pesanan->kasir->name ?? '-' }}</td></tr>
            <tr><td>Pelanggan</td><td class="r">{{ $pesanan->pelanggan->nama }}</td></tr>
            <tr><td>No. HP</td><td class="r">{{ $pesanan->pelanggan->no_hp }}</td></tr>
        </table>
        <hr>
        <table>
            @foreach ($pesanan->items as $it)
                <tr><td colspan="2">{{ $it->jenisCucian->nama }} - {{ $it->jenisLayanan->nama }}</td></tr>
                <tr>
                    <td>{{ \App\Support\Format::angka($it->berat) }} kg x {{ number_format($it->tarif_per_kg, 0, ',', '.') }}</td>
                    <td class="r">{{ number_format($it->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
        <hr>
        <table>
            <tr class="total"><td>TOTAL</td><td class="r">{{ \App\Support\Format::rp($pesanan->total) }}</td></tr>
            <tr>
                <td>Pembayaran</td>
                <td class="r">
                    @if ($pesanan->lunas)
                        LUNAS ({{ \App\Models\Pesanan::METODE[$pesanan->metode_bayar] ?? '-' }})
                    @else
                        BELUM BAYAR
                    @endif
                </td>
            </tr>
            <tr><td>Estimasi selesai</td><td class="r">{{ $pesanan->estimasi_selesai->format('d/m/Y') }}</td></tr>
            @if ($pesanan->is_cepat)
                <tr><td colspan="2" class="c"><strong>** LAUNDRY CEPAT **</strong></td></tr>
            @endif
        </table>
        <hr>
        <div class="c">Terima kasih.<br>Harap bawa nota ini saat pengambilan.</div>
    </div>

    <div class="aksi">
        <button type="button" onclick="window.print()">Cetak</button>
        <a href="{{ route('kasir.create') }}">Transaksi Baru</a>
        <a href="{{ route('pesanan.index') }}">Daftar Pesanan</a>
    </div>
</body>
</html>
