<?php

namespace App\Http\Controllers;

use App\Models\JenisCucian;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use Illuminate\Http\Request;

class LayananHargaController extends Controller
{
    public function index()
    {
        $jenisCucians = JenisCucian::orderBy('nama')->get();
        $jenisLayanans = JenisLayanan::orderBy('estimasi_hari')->get();
        $tarifs = TarifLayanan::with(['jenisCucian', 'jenisLayanan'])->get();

        return view('layanan.index', compact('jenisCucians', 'jenisLayanans', 'tarifs'));
    }

    public function storeCucian(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:100']);
        JenisCucian::create($data);
        return back()->with('success', 'Jenis cucian ditambahkan.');
    }

    public function toggleCucian(JenisCucian $jenisCucian)
    {
        $jenisCucian->update(['is_active' => !$jenisCucian->is_active]);
        return back()->with('success', 'Status jenis cucian diubah.');
    }

    public function storeLayanan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'estimasi_hari' => 'required|integer|min:1|max:30',
        ]);
        JenisLayanan::create($data);
        return back()->with('success', 'Jenis layanan ditambahkan.');
    }

    public function updateLayanan(Request $request, JenisLayanan $jenisLayanan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'estimasi_hari' => 'required|integer|min:1|max:30',
            'is_active' => 'required|boolean',
        ]);
        $jenisLayanan->update($data);
        return back()->with('success', 'Jenis layanan diperbarui.');
    }

    public function saveTarif(Request $request)
    {
        $data = $request->validate([
            'jenis_cucian_id' => 'required|exists:jenis_cucians,id',
            'jenis_layanan_id' => 'required|exists:jenis_layanans,id',
            'harga_per_kg' => 'required|integer|min:500',
        ]);

        TarifLayanan::updateOrCreate(
            [
                'jenis_cucian_id' => $data['jenis_cucian_id'],
                'jenis_layanan_id' => $data['jenis_layanan_id'],
            ],
            [
                'harga_per_kg' => $data['harga_per_kg'],
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Tarif per kilogram berhasil disimpan.');
    }

    public function destroyCucian(JenisCucian $jenisCucian)
    {
        try {
            $jenisCucian->delete();
            return back()->with('success', 'Jenis cucian berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Gagal menghapus: Jenis cucian ini masih digunakan pada data tarif.');
        }
    }

    public function destroyLayanan(JenisLayanan $jenisLayanan)
    {
        try {
            $jenisLayanan->delete();
            return back()->with('success', 'Jenis layanan berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Gagal menghapus: Jenis layanan ini masih digunakan pada data tarif.');
        }
    }

    public function destroyTarif($id)
    {
        try {
            TarifLayanan::findOrFail($id)->delete();
            return back()->with('success', 'Tarif berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Gagal menghapus: Tarif ini sudah pernah digunakan dalam transaksi.');
        }
    }
}