<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\StokLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StokController extends Controller
{
    public function index(): View
    {
        $bahan = BahanBaku::orderBy('nama')->get();
        $riwayat = StokLog::with(['bahan', 'user'])->latest('id')->limit(15)->get();

        return view('stok.index', compact('bahan', 'riwayat'));
    }

    /** Owner: daftarkan bahan baru. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:bahan_baku,nama'],
            'satuan' => ['required', 'string', 'max:20'],
            'stok' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'stok_minimum' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $bahan = BahanBaku::create([
                'nama' => trim($data['nama']),
                'satuan' => trim($data['satuan']),
                'stok' => $data['stok'] ?? 0,
                'stok_minimum' => $data['stok_minimum'],
            ]);

            if (($data['stok'] ?? 0) > 0) {
                StokLog::create([
                    'bahan_baku_id' => $bahan->id,
                    'user_id' => $request->user()->id,
                    'tipe' => 'masuk',
                    'jumlah' => $data['stok'],
                    'keterangan' => 'Stok awal',
                ]);
            }
        });

        return back()->with('success', 'Bahan "'.$data['nama'].'" ditambahkan.');
    }

    /** Pencatatan stok masuk (belanja bahan baru). */
    public function masuk(Request $request, BahanBaku $bahan): RedirectResponse
    {
        $data = $request->validate([
            'jumlah' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);

        DB::transaction(function () use ($bahan, $data, $request) {
            BahanBaku::whereKey($bahan->id)->lockForUpdate()->first()->increment('stok', $data['jumlah']);

            StokLog::create([
                'bahan_baku_id' => $bahan->id,
                'user_id' => $request->user()->id,
                'tipe' => 'masuk',
                'jumlah' => $data['jumlah'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);
        });

        return back()->with('success', 'Stok '.$bahan->nama.' bertambah '.$data['jumlah'].' '.$bahan->satuan.'.');
    }

    /** Pencatatan pemakaian bahan oleh bagian operasional. */
    public function pakai(Request $request, BahanBaku $bahan): RedirectResponse
    {
        $data = $request->validate([
            'jumlah' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);

        $error = DB::transaction(function () use ($bahan, $data, $request) {
            $terkunci = BahanBaku::whereKey($bahan->id)->lockForUpdate()->first();

            if ((float) $terkunci->stok < (float) $data['jumlah']) {
                return 'Stok '.$bahan->nama.' tidak cukup (sisa '.$terkunci->stok.' '.$bahan->satuan.').';
            }

            $terkunci->decrement('stok', $data['jumlah']);

            StokLog::create([
                'bahan_baku_id' => $bahan->id,
                'user_id' => $request->user()->id,
                'tipe' => 'pakai',
                'jumlah' => $data['jumlah'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            return null;
        });

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Pemakaian '.$bahan->nama.' sebanyak '.$data['jumlah'].' '.$bahan->satuan.' dicatat.');
    }

    /** Owner: atur batas minimum stok (pemicu peringatan di Dashboard). */
    public function minimum(Request $request, BahanBaku $bahan): RedirectResponse
    {
        $data = $request->validate([
            'stok_minimum' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ]);

        $bahan->update(['stok_minimum' => $data['stok_minimum']]);

        return back()->with('success', 'Batas minimum '.$bahan->nama.' diperbarui.');
    }
}
