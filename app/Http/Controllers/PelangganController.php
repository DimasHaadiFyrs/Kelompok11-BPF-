<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::withCount('pesanans');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('nama', 'like', "%{$q}%")->orWhere('no_hp', 'like', "%{$q}%");
        }

        $pelanggans = $query->orderBy('nama')->paginate(15)->withQueryString();
        return view('pelanggan.index', compact('pelanggans'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:25|unique:pelanggans,no_hp,' . $pelanggan->id,
            'alamat' => 'nullable|string|max:255',
        ]);

        $pelanggan->update($data);
        return back()->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load(['pesanans.details.jenisCucian', 'pesanans.details.jenisLayanan']);
        return view('pelanggan.show', compact('pelanggan'));
    }
        public function cek()
    {
        return view('welcome');
    }

    public function cari(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'no_nota' => 'required|string|max:30',
            'hp_akhir' => 'required|digits:4',
        ]);

        $pesanan = \App\Models\Pesanan::with('pelanggan')->where('no_nota', trim($data['no_nota']))->first();
        $hp = preg_replace('/\D/', '', $pesanan?->pelanggan?->no_hp ?? '');

        if (! $pesanan || substr($hp, -4) !== $data['hp_akhir']) {
            return back()->withInput()->withErrors(['no_nota' => 'Pesanan tidak ditemukan. Periksa nota dan nomor HP.']);
        }

        $request->session()->put('cek_pesanan', $pesanan->id);

        return redirect()->route('cek.status');
    }

    public function status()
    {
        $pesanan = \App\Models\Pesanan::with(['details.jenisCucian', 'details.jenisLayanan'])
            ->find(session('cek_pesanan'));

        if (! $pesanan) {
            return redirect()->route('cek');
        }

        $keluhans = \Illuminate\Support\Facades\DB::table('keluhans')
            ->where('pesanan_id', $pesanan->id)->latest()->get();

        return view('welcome', compact('pesanan', 'keluhans'));
    }

    public function keluhan(\Illuminate\Http\Request $request)
    {
        if (! session('cek_pesanan')) {
            return redirect()->route('cek');
        }

        $data = $request->validate(['isi' => 'required|string|max:500']);

        \Illuminate\Support\Facades\DB::table('keluhans')->insert([
            'pesanan_id' => session('cek_pesanan'),
            'isi' => $data['isi'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Keluhan terkirim.');
    }
}
