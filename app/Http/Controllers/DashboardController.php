<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Pesanan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Ringkasan jumlah cucian hari ini
        $ringkasan = [
            'masuk' => Pesanan::whereDate('tanggal_masuk', $today)->where('status_cucian', 'Masuk')->count(),
            'diproses' => Pesanan::where('status_cucian', 'Diproses')->count(),
            'siap_diambil' => Pesanan::where('status_cucian', 'Siap Diambil')->count(),
        ];

        // Pesanan prioritas jatuh tempo hari ini / terlambat, utamakan Laundry Cepat
        $prioritasHariIni = Pesanan::with(['pelanggan', 'details.jenisLayanan', 'details.jenisCucian'])
            ->whereDate('estimasi_selesai', '<=', $today)
            ->where('status_cucian', '!=', 'Sudah Diambil')
            ->get()
            ->sortByDesc(function ($pesanan) {
                return $pesanan->details->contains(fn ($d) => str_contains(strtolower($d->jenisLayanan->nama ?? ''), 'cepat')) ? 1 : 0;
            });

        // Pesanan sudah selesai (Siap Diambil / Sudah Diambil) tetapi masih Belum Bayar
        $selesaiBelumBayar = Pesanan::with('pelanggan')
            ->whereIn('status_cucian', ['Siap Diambil', 'Sudah Diambil'])
            ->where('status_bayar', 'Belum Bayar')
            ->orderBy('estimasi_selesai')
            ->get();

        // Peringatan stok bahan baku hampir habis
        $stokMenipis = BahanBaku::whereColumn('stok_saat_ini', '<=', 'batas_minimum')->get();

        return view('dashboard', compact('ringkasan', 'prioritasHariIni', 'selesaiBelumBayar', 'stokMenipis'));
    }
}