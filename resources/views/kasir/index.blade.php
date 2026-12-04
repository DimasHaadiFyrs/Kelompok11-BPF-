@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">Kasir — Transaksi Baru</h4>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('kasir.store') }}" method="POST">
        @csrf
        <div class="card mb-3">
            <div class="card-header">1. Data Pelanggan</div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="pelanggan_mode" id="modeLama" value="lama" checked onchange="togglePelanggan()">
                        <label class="form-check-label" for="modeLama">Pelanggan Lama</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="pelanggan_mode" id="modeBaru" value="baru" onchange="togglePelanggan()">
                        <label class="form-check-label" for="modeBaru">Pelanggan Baru</label>
                    </div>
                </div>

                <div id="boxPelangganLama">
                    <label class="form-label">Cari Nama / Nomor HP Pelanggan</label>
                    <select name="pelanggan_id" class="form-select">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggans as $pl)
                            <option value="{{ $pl->id }}">{{ $pl->nama }} ({{ $pl->no_hp }})</option>
                        @endforeach
                    </select>
                </div>

                <div id="boxPelangganBaru" class="row g-2 d-none">
                    <div class="col-md-6">
                        <label class="form-label">Nama Pelanggan Baru</label>
                        <input type="text" name="nama_baru" class="form-control" placeholder="Contoh: Budi Santoso">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="no_hp_baru" class="form-control" placeholder="0812xxxxxxxx">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>2. Daftar Cucian (Multi-Item dalam Satu Nota)</span>
                <button type="button" class="btn btn-sm btn-success" onclick="tambahBaris()">+ Tambah Jenis Cucian</button>
            </div>
            <div class="card-body">
                <table class="table table-bordered align-middle" id="tabelItem">
                    <thead>
                        <tr>
                            <th>Jenis Cucian</th>
                            <th>Jenis Layanan</th>
                            <th style="width: 140px;">Berat (Kg)</th>
                            <th>Tarif / Kg</th>
                            <th>Subtotal</th>
                            <th style="width: 60px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bodyItem"></tbody>
                </table>
                <div class="text-end">
                    <h5>Total Tagihan: <span id="labelTotal" class="text-primary">Rp 0</span></h5>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">3. Pembayaran & Estimasi Selesai</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Waktu Bayar</label>
                    <select name="waktu_bayar" id="waktuBayar" class="form-select" onchange="toggleMetode()">
                        <option value="sekarang">Bayar Sekarang (Lunas)</option>
                        <option value="nanti">Bayar Nanti (Belum Bayar)</option>
                    </select>
                </div>
                <div class="col-md-4" id="boxMetode">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="metode_bayar" class="form-select">
                        <option value="Cash">Cash</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estimasi Tanggal Selesai (Otomatis / Edit Manual)</label>
                    <input type="date" name="estimasi_selesai" id="estimasiSelesai" class="form-control" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg">Simpan & Cetak Nota Transaksi</button>
    </form>
</div>

<script>
const jenisCucians = @json($jenisCucians);
const jenisLayanans = @json($jenisLayanans);
const tarifs = @json($tarifs);
let rowIndex = 0;

function togglePelanggan() {
    const isLama = document.getElementById('modeLama').checked;
    document.getElementById('boxPelangganLama').classList.toggle('d-none', !isLama);
    document.getElementById('boxPelangganBaru').classList.toggle('d-none', isLama);
}

function toggleMetode() {
    const isSekarang = document.getElementById('waktuBayar').value === 'sekarang';
    document.getElementById('boxMetode').classList.toggle('d-none', !isSekarang);
}

function tambahBaris() {
    const idx = rowIndex++;
    const optCucian = jenisCucians.map(c => `<option value="${c.id}">${c.nama}</option>`).join('');
    const optLayanan = jenisLayanans.map(l => `<option value="${l.id}" data-hari="${l.estimasi_hari}">${l.nama} (${l.estimasi_hari} hari)</option>`).join('');

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><select name="items[${idx}][jenis_cucian_id]" class="form-select cucian-sel" onchange="hitungTotal()" required>${optCucian}</select></td>
        <td><select name="items[${idx}][jenis_layanan_id]" class="form-select layanan-sel" onchange="hitungTotal(true)" required>${optLayanan}</select></td>
        <td><input type="number" step="0.1" min="0.1" name="items[${idx}][berat_kg]" class="form-control berat-inp" value="1" oninput="hitungTotal()" required></td>
        <td class="tarif-cell">Rp 0</td>
        <td class="subtotal-cell fw-bold">Rp 0</td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove(); hitungTotal();">X</button></td>
    `;
    document.getElementById('bodyItem').appendChild(tr);
    hitungTotal(true);
}

function hitungTotal(updateTanggal = false) {
    let grandTotal = 0;
    let maxHari = 0;

    document.querySelectorAll('#bodyItem tr').forEach(tr => {
        const cId = parseInt(tr.querySelector('.cucian-sel').value);
        const lSel = tr.querySelector('.layanan-sel');
        const lId = parseInt(lSel.value);
        const hari = parseInt(lSel.options[lSel.selectedIndex]?.dataset.hari || 1);
        const berat = parseFloat(tr.querySelector('.berat-inp').value || 0);

        if (hari > maxHari) maxHari = hari;

        const found = tarifs.find(t => t.jenis_cucian_id === cId && t.jenis_layanan_id === lId);
        const harga = found ? found.harga_per_kg : 0;
        const sub = Math.round(harga * berat);

        tr.querySelector('.tarif-cell').innerText = 'Rp ' + harga.toLocaleString('id-ID');
        tr.querySelector('.subtotal-cell').innerText = 'Rp ' + sub.toLocaleString('id-ID');
        grandTotal += sub;
    });

    document.getElementById('labelTotal').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');

    if (updateTanggal && maxHari > 0) {
        const d = new Date();
        d.setDate(d.getDate() + maxHari);
        document.getElementById('estimasiSelesai').value = d.toISOString().split('T')[0];
    }
}

tambahBaris();
</script>
@endsection