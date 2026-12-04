<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BahanBakuController extends Controller
{
    public function index()
    {
        $bahanBakus = BahanBaku::orderBy('nama')->get();
        $riwayats = RiwayatStok::with(['bahanBaku', 'user'])->latest()->take(20)->get();
        return view('stok.index', compact('bahanBakus', 'riwayats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'satuan' => 'required|string|max:30',
            'stok_saat_ini' => 'required|numeric|min:0',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        BahanBaku::create($data);
        return back()->with('success', 'Item bahan baku baru berhasil ditambahkan.');
    }

    public function mutasi(Request $request, BahanBaku $bahanBaku)
    {
        $request->validate([
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:0.01',
            'keterangan' => 'nullable|string|max:255',
        ]);

        if ($request->tipe === 'keluar' && $bahanBaku->stok_saat_ini < $request->jumlah) {
            return back()->withErrors(['error' => "Stok {$bahanBaku->nama} tidak mencukupi."]);
        }

        DB::transaction(function () use ($request, $bahanBaku) {
            if ($request->tipe === 'masuk') {
                $bahanBaku->increment('stok_saat_ini', $request->jumlah);
            } else {
                $bahanBaku->decrement('stok_saat_ini', $request->jumlah);
            }

            RiwayatStok::create([
                'bahan_baku_id' => $bahanBaku->id,
                'user_id' => auth()->id(),
                'tipe' => $request->tipe,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
            ]);
        });

        return back()->with('success', 'Pencatatan stok berhasil disimpan.');
    }

    public function updateMinimum(Request $request, BahanBaku $bahanBaku)
    {
        $request->validate(['batas_minimum' => 'required|numeric|min:0']);
        $bahanBaku->update(['batas_minimum' => $request->batas_minimum]);
        return back()->with('success', 'Batas minimum stok diperbarui.');
    }
}