<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\JenisCucian;
use App\Models\JenisLayanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\TarifLayanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $jenisCucians = JenisCucian::where('is_active', true)->get();
        $jenisLayanans = JenisLayanan::where('is_active', true)->get();
        $tarifs = TarifLayanan::where('is_active', true)->get();

        return view('kasir.index', compact('pelanggans', 'jenisCucians', 'jenisLayanans', 'tarifs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_mode' => 'required|in:lama,baru',
            'pelanggan_id' => 'required_if:pelanggan_mode,lama|nullable|exists:pelanggans,id',
            'nama_baru' => 'required_if:pelanggan_mode,baru|nullable|string|max:100',
            'no_hp_baru' => 'required_if:pelanggan_mode,baru|nullable|string|max:25',
            'waktu_bayar' => 'required|in:sekarang,nanti',
            'metode_bayar' => 'required_if:waktu_bayar,sekarang|nullable|in:Cash,QRIS',
            'estimasi_selesai' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.jenis_cucian_id' => 'required|exists:jenis_cucians,id',
            'items.*.jenis_layanan_id' => 'required|exists:jenis_layanans,id',
            'items.*.berat_kg' => 'required|numeric|min:0.1',
        ]);

        $pesanan = DB::transaction(function () use ($request) {
            if ($request->pelanggan_mode === 'lama') {
                $pelanggan = Pelanggan::findOrFail($request->pelanggan_id);
            } else {
                $pelanggan = Pelanggan::updateOrCreate(
                    ['no_hp' => $request->no_hp_baru],
                    ['nama' => $request->nama_baru]
                );
            }

            $today = Carbon::today();
            $countToday = Pesanan::whereDate('created_at', $today)->count() + 1;
            $noNota = 'LND-' . $today->format('Ymd') . '-' . str_pad((string) $countToday, 4, '0', STR_PAD_LEFT);

            $pesanan = Pesanan::create([
                'no_nota' => $noNota,
                'pelanggan_id' => $pelanggan->id,
                'user_id' => auth()->id(),
                'status_cucian' => 'Masuk',
                'status_bayar' => $request->waktu_bayar === 'sekarang' ? 'Lunas' : 'Belum Bayar',
                'metode_bayar' => $request->waktu_bayar === 'sekarang' ? $request->metode_bayar : null,
                'tanggal_masuk' => $today,
                'estimasi_selesai' => $request->estimasi_selesai,
            ]);

            $totalBerat = 0;
            $totalHarga = 0;

            foreach ($request->items as $item) {
                $tarif = TarifLayanan::where('jenis_cucian_id', $item['jenis_cucian_id'])
                    ->where('jenis_layanan_id', $item['jenis_layanan_id'])
                    ->firstOrFail();

                $berat = (float) $item['berat_kg'];
                $subtotal = (int) round($berat * $tarif->harga_per_kg);

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'jenis_cucian_id' => $item['jenis_cucian_id'],
                    'jenis_layanan_id' => $item['jenis_layanan_id'],
                    'berat_kg' => $berat,
                    'harga_per_kg' => $tarif->harga_per_kg,
                    'subtotal' => $subtotal,
                ]);

                $totalBerat += $berat;
                $totalHarga += $subtotal;
            }

            $pesanan->update([
                'total_berat' => $totalBerat,
                'total_harga' => $totalHarga,
            ]);

            return $pesanan;
        });

        return redirect()->route('kasir.nota', $pesanan->id)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function nota(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'kasir', 'details.jenisCucian', 'details.jenisLayanan']);
        return view('kasir.nota', compact('pesanan'));
    }
}