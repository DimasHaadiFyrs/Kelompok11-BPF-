<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jenis Cucian: Pakaian Biasa, Handuk, Selimut/Sprei, dst.
        Schema::create('jenis_cucian', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Jenis Layanan: Laundry Cepat, Laundry Biasa, Setrikaan, dst.
        // durasi_hari = standar lama pengerjaan untuk mengisi estimasi selesai otomatis di Kasir.
        Schema::create('jenis_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->unsignedSmallInteger('durasi_hari')->default(3);
            $table->boolean('is_cepat')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Tarif per kg untuk setiap kombinasi jenis cucian x jenis layanan.
        Schema::create('tarif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_cucian_id')->constrained('jenis_cucian')->cascadeOnDelete();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->cascadeOnDelete();
            $table->unsignedInteger('tarif_per_kg');
            $table->timestamps();

            $table->unique(['jenis_cucian_id', 'jenis_layanan_id']);
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 30)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan');
            $table->foreignId('user_id')->constrained('users'); // kasir yang menginput
            $table->string('status_cucian', 20)->default('masuk');      // masuk | diproses | siap_diambil | sudah_diambil
            $table->string('status_bayar', 20)->default('belum_bayar'); // belum_bayar | lunas
            $table->string('metode_bayar', 10)->nullable();             // cash | qris
            $table->timestamp('dibayar_at')->nullable();
            $table->date('estimasi_selesai');
            $table->boolean('is_cepat')->default(false);
            $table->unsignedBigInteger('total')->default(0);
            $table->timestamp('diambil_at')->nullable();
            $table->timestamps();

            $table->index('status_cucian');
            $table->index('status_bayar');
            $table->index('estimasi_selesai');
        });

        Schema::create('pesanan_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('jenis_cucian_id')->constrained('jenis_cucian');
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan');
            $table->decimal('berat', 8, 2);
            $table->unsignedInteger('tarif_per_kg');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });

        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->string('satuan', 20)->default('pcs');
            $table->decimal('stok', 10, 2)->default(0);
            $table->decimal('stok_minimum', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('stok_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_baku_id')->constrained('bahan_baku')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->string('tipe', 10); // masuk | pakai
            $table->decimal('jumlah', 10, 2);
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_log');
        Schema::dropIfExists('bahan_baku');
        Schema::dropIfExists('pesanan_item');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('tarif');
        Schema::dropIfExists('jenis_layanan');
        Schema::dropIfExists('jenis_cucian');
    }
};
