<?php

namespace Tests\Feature;

use App\Models\JenisCucian;
use App\Models\JenisLayanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Tarif;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_berhasil_dan_akun_nonaktif_ditolak(): void
    {
        User::factory()->create(['username' => 'budi', 'password' => 'rahasia1']);
        User::factory()->nonaktif()->create(['username' => 'ani', 'password' => 'rahasia1']);

        $this->post('/login', ['username' => 'ani', 'password' => 'rahasia1'])->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->post('/login', ['username' => 'budi', 'password' => 'rahasia1'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_hak_akses_per_peran(): void
    {
        $this->actingAs(User::factory()->kasir()->create())->get('/karyawan')->assertForbidden();
        $this->actingAs(User::factory()->operasional()->create())->get('/kasir')->assertForbidden();
        $this->actingAs(User::factory()->owner()->create())->get('/karyawan')->assertOk();
        $this->actingAs(User::factory()->owner()->create())->get('/layanan')->assertOk();
    }

    public function test_kasir_membuat_transaksi_dengan_total_dihitung_server(): void
    {
        $kasir = User::factory()->kasir()->create();
        $cucian = JenisCucian::create(['nama' => 'Pakaian Biasa']);
        $cepat = JenisLayanan::create(['nama' => 'Laundry Cepat', 'durasi_hari' => 1, 'is_cepat' => true]);
        Tarif::create(['jenis_cucian_id' => $cucian->id, 'jenis_layanan_id' => $cepat->id, 'tarif_per_kg' => 12000]);

        $this->actingAs($kasir)->post('/kasir', [
            'nama' => 'Siti',
            'no_hp' => '0812-3456-7890',
            'items' => [['jenis_cucian_id' => $cucian->id, 'jenis_layanan_id' => $cepat->id, 'berat' => '2.5']],
            'waktu_bayar' => 'sekarang',
            'metode_bayar' => 'qris',
            'estimasi_selesai' => today()->addDay()->toDateString(),
            'aksi' => 'cetak',
        ])->assertRedirect();

        $pesanan = Pesanan::firstOrFail();
        $this->assertSame(30000, $pesanan->total);
        $this->assertSame('lunas', $pesanan->status_bayar);
        $this->assertTrue($pesanan->is_cepat);
        $this->assertDatabaseHas('pelanggan', ['nama' => 'Siti', 'no_hp' => '081234567890']);
    }

    public function test_alur_status_pelunasan_dan_pengambilan(): void
    {
        $pelanggan = Pelanggan::create(['nama' => 'Rina', 'no_hp' => '08111111111']);
        $kasir = User::factory()->kasir()->create();
        $operasional = User::factory()->operasional()->create();

        $pesanan = Pesanan::create([
            'no_nota' => 'NT-TEST-0001', 'pelanggan_id' => $pelanggan->id, 'user_id' => $kasir->id,
            'estimasi_selesai' => today(), 'total' => 10000,
        ]);

        // Kasir tidak boleh mengubah status pengerjaan
        $this->actingAs($kasir)->patch("/pesanan/{$pesanan->id}/status")->assertForbidden();

        $this->actingAs($operasional)->patch("/pesanan/{$pesanan->id}/status");
        $this->actingAs($operasional)->patch("/pesanan/{$pesanan->id}/status");
        $this->assertSame('siap_diambil', $pesanan->fresh()->status_cucian);

        // Belum lunas -> tidak bisa diambil
        $this->actingAs($kasir)->patch("/pesanan/{$pesanan->id}/diambil");
        $this->assertSame('siap_diambil', $pesanan->fresh()->status_cucian);

        $this->actingAs($kasir)->patch("/pesanan/{$pesanan->id}/lunas", ['metode_bayar' => 'cash']);
        $this->actingAs($kasir)->patch("/pesanan/{$pesanan->id}/diambil");

        $akhir = $pesanan->fresh();
        $this->assertSame('sudah_diambil', $akhir->status_cucian);
        $this->assertSame('lunas', $akhir->status_bayar);
    }
}
