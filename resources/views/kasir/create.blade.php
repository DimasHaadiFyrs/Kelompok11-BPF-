@extends('layouts.admin')

@section('title', 'Kasir')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-0">Kasir &mdash; Transaksi Baru</h1>
        <p class="text-muted mb-0">Pilih pelanggan, masukkan cucian, lalu simpan dan cetak nota.</p>
    </div>

    <form method="POST" action="{{ route('kasir.store') }}" x-data="kasirForm()" @submit="kirim()">
        @csrf
        <div class="row g-4">
            <div class="col-xl-8">

                {{-- 1. Pelanggan --}}
                <div class="card mb-4">
                    <div class="card-header"><h2 class="h6 mb-0"><i class="bi bi-person me-2"></i>1. Pelanggan</h2></div>
                    <div class="card-body">
                        <div class="btn-group mb-3" role="group" aria-label="Jenis pelanggan">
                            <button type="button" class="btn" :class="mode === 'lama' ? 'btn-primary' : 'btn-outline-secondary'" @click="mode = 'lama'">Pelanggan Lama</button>
                            <button type="button" class="btn" :class="mode === 'baru' ? 'btn-primary' : 'btn-outline-secondary'" @click="mode = 'baru'">Pelanggan Baru</button>
                        </div>

                        {{-- Pelanggan lama: pencarian cepat --}}
                        <div x-show="mode === 'lama'">
                            <template x-if="pelanggan">
                                <input type="hidden" name="pelanggan_id" :value="pelanggan.id">
                            </template>

                            <div x-show="pelanggan" class="alert alert-success d-flex justify-content-between align-items-center mb-0">
                                <div>
                                    <i class="bi bi-person-check me-2"></i>
                                    <strong x-text="pelanggan ? pelanggan.nama : ''"></strong>
                                    <span class="text-muted ms-2" x-text="pelanggan ? pelanggan.no_hp : ''"></span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" @click="pelanggan = null; q = ''">Ganti</button>
                            </div>

                            <div x-show="!pelanggan" class="position-relative">
                                <input type="search" class="form-control" placeholder="Cari nama atau nomor HP..."
                                       x-model="q" @input.debounce.300ms="cari()" autocomplete="off">
                                <div class="list-group position-absolute w-100 shadow" style="z-index: 5;" x-show="hasil.length > 0">
                                    <template x-for="h in hasil" :key="h.id">
                                        <button type="button" class="list-group-item list-group-item-action" @click="pilihPelanggan(h)">
                                            <strong x-text="h.nama"></strong>
                                            <span class="text-muted ms-2" x-text="h.no_hp"></span>
                                        </button>
                                    </template>
                                </div>
                                <div class="form-text" x-show="q.length > 0 && hasil.length === 0 && !mencari">
                                    Tidak ditemukan. Pilih tab <a href="#" @click.prevent="mode = 'baru'">Pelanggan Baru</a> untuk menambahkan.
                                </div>
                            </div>
                        </div>

                        {{-- Pelanggan baru --}}
                        <div x-show="mode === 'baru'" class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="nama">Nama</label>
                                <input type="text" id="nama" name="nama" class="form-control" maxlength="100" x-model="nama" :disabled="mode !== 'baru'">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="no_hp">Nomor HP</label>
                                <input type="tel" id="no_hp" name="no_hp" class="form-control" maxlength="20" placeholder="08xxxxxxxxxx" x-model="noHp" :disabled="mode !== 'baru'">
                            </div>
                            <div class="col-12 form-text mt-0">Pelanggan baru tersimpan otomatis ke Data Pelanggan.</div>
                        </div>
                    </div>
                </div>

                {{-- 2. Cucian --}}
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0"><i class="bi bi-basket me-2"></i>2. Cucian</h2>
                        <button type="button" class="btn btn-sm btn-outline-primary" @click="tambahBaris()"><i class="bi bi-plus-lg me-1"></i>Tambah Jenis Cucian</button>
                    </div>
                    <div class="card-body">
                        <template x-for="(item, idx) in items" :key="item.key">
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong x-text="'Item ' + (idx + 1)"></strong>
                                    <button type="button" class="btn btn-sm btn-outline-danger" x-show="items.length > 1" @click="hapusBaris(idx)"><i class="bi bi-trash"></i></button>
                                </div>

                                <input type="hidden" :name="'items[' + idx + '][jenis_cucian_id]'" :value="item.cucian_id">
                                <input type="hidden" :name="'items[' + idx + '][jenis_layanan_id]'" :value="item.layanan_id">

                                <div class="mb-3">
                                    <div class="form-text mb-1">Langkah 1 &mdash; Jenis Cucian</div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <template x-for="c in data.cucian" :key="c.id">
                                            <button type="button" class="btn btn-sm" :class="item.cucian_id === c.id ? 'btn-primary' : 'btn-outline-secondary'" @click="pilihCucian(item, c.id)" x-text="c.nama"></button>
                                        </template>
                                        <span class="text-muted small" x-show="data.cucian.length === 0">Belum ada jenis cucian aktif. Hubungi Owner.</span>
                                    </div>
                                </div>

                                <div class="mb-3" x-show="item.cucian_id">
                                    <div class="form-text mb-1">Langkah 2 &mdash; Jenis Layanan</div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <template x-for="l in layananUntuk(item.cucian_id)" :key="l.id">
                                            <button type="button" class="btn btn-sm" :class="item.layanan_id === l.id ? 'btn-primary' : 'btn-outline-secondary'" @click="item.layanan_id = l.id">
                                                <span x-text="l.nama"></span>
                                                <small class="opacity-75" x-text="'· ' + rp(tarifDari(item.cucian_id, l.id)) + '/kg'"></small>
                                            </button>
                                        </template>
                                        <span class="text-muted small" x-show="layananUntuk(item.cucian_id).length === 0">Belum ada tarif untuk jenis cucian ini.</span>
                                    </div>
                                </div>

                                <div class="row g-3 align-items-end" x-show="item.layanan_id">
                                    <div class="col-sm-5">
                                        <label class="form-label">Berat timbangan (kg)</label>
                                        <input type="number" step="0.1" min="0.1" max="1000" class="form-control"
                                               :name="'items[' + idx + '][berat]'" x-model.number="item.berat" placeholder="0.0">
                                    </div>
                                    <div class="col-sm-7 text-sm-end">
                                        <div class="text-muted small">Subtotal</div>
                                        <div class="h5 mb-0" x-text="rp(subtotal(item))"></div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- 3. Pembayaran & estimasi --}}
            <div class="col-xl-4">
                <div class="card position-sticky" style="top: 80px;">
                    <div class="card-header"><h2 class="h6 mb-0"><i class="bi bi-receipt me-2"></i>3. Pembayaran</h2></div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Total tagihan</span>
                            <span class="h3 mb-0" x-text="rp(total)"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Waktu bayar</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="waktu_bayar" id="wb-sekarang" value="sekarang" x-model="waktuBayar">
                                <label class="btn btn-outline-primary" for="wb-sekarang">Bayar Sekarang</label>
                                <input type="radio" class="btn-check" name="waktu_bayar" id="wb-nanti" value="nanti" x-model="waktuBayar">
                                <label class="btn btn-outline-primary" for="wb-nanti">Bayar Nanti</label>
                            </div>
                        </div>

                        <div class="mb-3" x-show="waktuBayar === 'sekarang'">
                            <label class="form-label">Metode pembayaran</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="metode_bayar" id="mb-cash" value="cash" x-model="metode" :disabled="waktuBayar !== 'sekarang'">
                                <label class="btn btn-outline-secondary" for="mb-cash"><i class="bi bi-cash me-1"></i>Cash</label>
                                <input type="radio" class="btn-check" name="metode_bayar" id="mb-qris" value="qris" x-model="metode" :disabled="waktuBayar !== 'sekarang'">
                                <label class="btn btn-outline-secondary" for="mb-qris"><i class="bi bi-qr-code me-1"></i>QRIS</label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="estimasi_selesai">Estimasi selesai</label>
                            <input type="date" id="estimasi_selesai" name="estimasi_selesai" class="form-control"
                                   :min="data.hariIni" x-model="estimasi" @input="estimasiManual = true">
                            <div class="form-text">
                                <span x-show="!estimasiManual">Terisi otomatis sesuai lama pengerjaan layanan.</span>
                                <span x-show="estimasiManual">Diubah manual. <a href="#" @click.prevent="estimasiManual = false; hitungEstimasi()">Kembalikan otomatis</a></span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="aksi" value="cetak" class="btn btn-primary" :disabled="!valid || mengirim">
                                <i class="bi bi-printer me-2"></i>Simpan &amp; Cetak Nota
                            </button>
                            <button type="submit" name="aksi" value="simpan" class="btn btn-outline-secondary" :disabled="!valid || mengirim">
                                <i class="bi bi-save me-2"></i>Simpan Saja
                            </button>
                        </div>
                        <div class="form-text mt-2" x-show="!valid">Lengkapi pelanggan, jenis cucian, layanan, dan berat untuk menyimpan.</div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    window.kasirData = @json($data);

    document.addEventListener('alpine:init', function () {
        Alpine.data('kasirForm', function () {
            var d = window.kasirData;
            var seq = 0;
            var baris = function (o) {
                o = o || {};
                return {
                    key: ++seq,
                    cucian_id: o.jenis_cucian_id ? parseInt(o.jenis_cucian_id, 10) : null,
                    layanan_id: o.jenis_layanan_id ? parseInt(o.jenis_layanan_id, 10) : null,
                    berat: o.berat ? parseFloat(o.berat) : ''
                };
            };

            return {
                data: d,
                mode: (d.old.pelanggan || !d.old.nama) ? 'lama' : 'baru',
                q: '',
                hasil: [],
                mencari: false,
                pelanggan: d.old.pelanggan || null,
                nama: d.old.nama || '',
                noHp: d.old.no_hp || '',
                items: (d.old.items && d.old.items.length) ? d.old.items.map(baris) : [baris()],
                waktuBayar: d.old.waktu_bayar,
                metode: d.old.metode_bayar,
                estimasi: d.old.estimasi_selesai || d.hariIni,
                estimasiManual: !!d.old.estimasi_selesai,
                mengirim: false,

                init: function () {
                    var self = this;
                    this.$watch('items', function () { self.hitungEstimasi(); });
                    this.hitungEstimasi();
                },

                rp: function (n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n || 0); },

                tarifDari: function (cid, lid) {
                    var t = this.data.tarif[cid];
                    return t && t[lid] !== undefined ? t[lid] : null;
                },
                layananUntuk: function (cid) {
                    var self = this;
                    if (!cid) return [];
                    return this.data.layanan.filter(function (l) { return self.tarifDari(cid, l.id) !== null; });
                },
                pilihCucian: function (item, cid) {
                    item.cucian_id = cid;
                    // layanan harus dipilih ulang bila tidak tersedia untuk jenis cucian ini
                    if (this.tarifDari(cid, item.layanan_id) === null) item.layanan_id = null;
                },
                subtotal: function (item) {
                    var t = this.tarifDari(item.cucian_id, item.layanan_id);
                    var b = parseFloat(item.berat);
                    if (t === null || isNaN(b) || b <= 0) return 0;
                    return Math.round(b * t);
                },
                get total() {
                    var self = this;
                    return this.items.reduce(function (s, i) { return s + self.subtotal(i); }, 0);
                },
                get valid() {
                    var self = this;
                    var pelangganOk = this.mode === 'lama'
                        ? !!this.pelanggan
                        : (this.nama.trim().length > 0 && this.noHp.trim().length >= 8);
                    var itemOk = this.items.length > 0 && this.items.every(function (i) {
                        return i.cucian_id && i.layanan_id && self.subtotal(i) > 0;
                    });
                    var bayarOk = this.waktuBayar === 'nanti' || !!this.metode;
                    return pelangganOk && itemOk && bayarOk && !!this.estimasi;
                },

                tambahBaris: function () { this.items.push(baris()); },
                hapusBaris: function (i) { this.items.splice(i, 1); },

                cari: function () {
                    var self = this;
                    var q = this.q.trim();
                    if (q.length < 1) { this.hasil = []; return; }
                    this.mencari = true;
                    fetch(@json(route('kasir.pelanggan')) + '?q=' + encodeURIComponent(q), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (rows) { if (self.q.trim() === q) self.hasil = rows; })
                        .catch(function () { self.hasil = []; })
                        .finally(function () { self.mencari = false; });
                },
                pilihPelanggan: function (p) { this.pelanggan = p; this.hasil = []; this.q = ''; },

                // Estimasi otomatis = hari ini + durasi terlama dari layanan yang dipilih (bisa diubah manual).
                hitungEstimasi: function () {
                    if (this.estimasiManual) return;
                    var self = this;
                    var hari = 0;
                    this.items.forEach(function (i) {
                        var l = self.data.layanan.find(function (x) { return x.id === i.layanan_id; });
                        if (l) hari = Math.max(hari, parseInt(l.durasi_hari, 10) || 0);
                    });
                    var p = this.data.hariIni.split('-');
                    var tgl = new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10) + hari);
                    var dua = function (n) { return String(n).padStart(2, '0'); };
                    this.estimasi = tgl.getFullYear() + '-' + dua(tgl.getMonth() + 1) + '-' + dua(tgl.getDate());
                },

                kirim: function () {
                    var self = this;
                    setTimeout(function () { self.mengirim = true; }, 0);
                }
            };
        });
    });
</script>
@endpush
