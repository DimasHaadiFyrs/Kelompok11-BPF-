<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['pelanggan', 'details.jenisCucian', 'details.jenisLayanan']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('no_nota', 'like', "%{$q}%")
                    ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('status_cucian')) {
            $query->where('status_cucian', $request->status_cucian);
        }

        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->status_bayar);
        }

        // Urutan otomatis berdasarkan estimasi tanggal selesai paling dekat
        $pesanans = $query->orderByRaw("CASE WHEN status_cucian = 'Sudah Diambil' THEN 1 ELSE 0 END ASC")
            ->orderBy('estimasi_selesai', 'asc')
            ->orderBy('created_at', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('pesanan.index', compact('pesanans'));
    }

    // Khusus Karyawan Operasional (dan Owner): update status pengerjaan
    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status_cucian' => 'required|in:Masuk,Diproses,Siap Diambil',
        ]);

        $pesanan->update(['status_cucian' => $request->status_cucian]);

        return back()->with('success', "Status cucian {$pesanan->no_nota} diperbarui menjadi {$request->status_cucian}.");
    }

    // Khusus Kasir (dan Owner): pelunasan Cash/QRIS
    public function lunasi(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'metode_bayar' => 'required|in:Cash,QRIS',
        ]);

        $pesanan->update([
            'status_bayar' => 'Lunas',
            'metode_bayar' => $request->metode_bayar,
        ]);

        return back()->with('success', "Nota {$pesanan->no_nota} telah dilunasi via {$request->metode_bayar}.");
    }

    // Khusus Kasir (dan Owner): konfirmasi baju sudah diambil
    public function ambil(Pesanan $pesanan)
    {
        if ($pesanan->status_bayar !== 'Lunas') {
            return back()->withErrors(['error' => 'Pesanan belum lunas. Harap lakukan pelunasan sebelum menyerahkan cucian.']);
        }

        $pesanan->update([
            'status_cucian' => 'Sudah Diambil',
            'tanggal_diambil' => now(),
        ]);

        return back()->with('success', "Cucian {$pesanan->no_nota} dikonfirmasi telah diambil pelanggan.");
    }
}