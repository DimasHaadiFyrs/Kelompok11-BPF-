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
}