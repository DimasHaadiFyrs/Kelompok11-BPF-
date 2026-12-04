<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['username' => 'owner'],
            [
                'name' => 'Pemilik Laundry',
                'email' => 'owner@laundry.test',
                'password' => Hash::make('password123'),
                'role' => 'owner',
                'is_active' => true,
            ]
        );

        // 1. Jenis Cucian
        $cucianIds = [];
        foreach (['Pakaian Biasa', 'Handuk', 'Selimut / Sprei'] as $nama) {
            DB::table('jenis_cucian')->updateOrInsert(
                ['nama' => $nama],
                ['is_active' => true, 'updated_at' => now(), 'created_at' => now()]
            );
            $cucianIds[$nama] = DB::table('jenis_cucian')->where('nama', $nama)->value('id');
        }

        // 2. Jenis Layanan
        $layananData = [
            ['nama' => 'Laundry Biasa', 'durasi_hari' => 3, 'is_cepat' => false],
            ['nama' => 'Laundry Cepat', 'durasi_hari' => 1, 'is_cepat' => true],
            ['nama' => 'Setrika Saja', 'durasi_hari' => 2, 'is_cepat' => false],
        ];
        $layananIds = [];
        foreach ($layananData as $item) {
            DB::table('jenis_layanan')->updateOrInsert(
                ['nama' => $item['nama']],
                [
                    'durasi_hari' => $item['durasi_hari'],
                    'is_cepat' => $item['is_cepat'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
            $layananIds[$item['nama']] = DB::table('jenis_layanan')->where('nama', $item['nama'])->value('id');
        }

        // 3. Tarif per Kg (kombinasi jenis_cucian x jenis_layanan)
        $tarifData = [
            ['Pakaian Biasa', 'Laundry Biasa', 7000],
            ['Pakaian Biasa', 'Laundry Cepat', 12000],
            ['Pakaian Biasa', 'Setrika Saja', 5000],
            ['Handuk', 'Laundry Biasa', 8000],
            ['Handuk', 'Laundry Cepat', 14000],
            ['Selimut / Sprei', 'Laundry Biasa', 10000],
            ['Selimut / Sprei', 'Laundry Cepat', 17000],
        ];
        foreach ($tarifData as [$cucian, $layanan, $harga]) {
            DB::table('tarif')->updateOrInsert(
                [
                    'jenis_cucian_id' => $cucianIds[$cucian],
                    'jenis_layanan_id' => $layananIds[$layanan],
                ],
                [
                    'tarif_per_kg' => $harga,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        // 4. Pelanggan awal
        DB::table('pelanggan')->updateOrInsert(
            ['no_hp' => '081234567890'],
            [
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Sudirman No. 10',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        // 5. Bahan Baku awal
        DB::table('bahan_baku')->updateOrInsert(
            ['nama' => 'Deterjen Cair'],
            [
                'satuan' => 'liter',
                'stok' => 20,
                'stok_minimum' => 5,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}