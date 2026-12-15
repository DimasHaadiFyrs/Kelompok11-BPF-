<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom username, role, dan status aktif pada tabel users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->unique()->after('name');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['owner', 'kasir', 'operasional'])->default('kasir')->after('password');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        // 2. Tabel Pelanggan (menyesuaikan jika tabel pelanggans sudah ada)
        if (!Schema::hasTable('pelanggans')) {
            Schema::create('pelanggans', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('no_hp', 25)->unique();
                $table->text('alamat')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('pelanggans', function (Blueprint $table) {
                if (!Schema::hasColumn('pelanggans', 'nama')) $table->string('nama');
                if (!Schema::hasColumn('pelanggans', 'no_hp')) $table->string('no_hp', 25)->unique();
                if (!Schema::hasColumn('pelanggans', 'alamat')) $table->text('alamat')->nullable();
            });
        }

        // 3. Master Jenis Cucian (Pakaian Biasa, Handuk, Selimut/Sprei)
        Schema::create('jenis_cucians', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Master Jenis Layanan & Standar Lama Pengerjaan (hari)
        Schema::create('jenis_layanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->unsignedInteger('estimasi_hari')->default(2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. Kombinasi Tarif per Kg (Jenis Cucian x Jenis Layanan)
        Schema::create('tarif_layanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_cucian_id')->constrained('jenis_cucians')->cascadeOnDelete();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanans')->cascadeOnDelete();
            $table->unsignedInteger('harga_per_kg');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['jenis_cucian_id', 'jenis_layanan_id']);
        });

        // 6. Header Transaksi / Pesanan
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->decimal('total_berat', 8, 2)->default(0);
            $table->unsignedInteger('total_harga')->default(0);
            $table->enum('status_cucian', ['Masuk', 'Diproses', 'Siap Diambil', 'Sudah Diambil'])->default('Masuk');
            $table->enum('status_bayar', ['Lunas', 'Belum Bayar'])->default('Belum Bayar');
            $table->enum('metode_bayar', ['Cash', 'QRIS'])->nullable();
            $table->date('tanggal_masuk');
            $table->date('estimasi_selesai');
            $table->timestamp('tanggal_diambil')->nullable();
            $table->timestamps();
        });

        // 7. Detail Item Cucian dalam Satu Nota
        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->foreignId('jenis_cucian_id')->constrained('jenis_cucians')->restrictOnDelete();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanans')->restrictOnDelete();
            $table->decimal('berat_kg', 8, 2);
            $table->unsignedInteger('harga_per_kg');
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });

        // 8. Stok Bahan Baku & Log Keluar-Masuk
        Schema::create('bahan_bakus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('satuan', 30); // liter, kg, pcs, botol
            $table->decimal('stok_saat_ini', 10, 2)->default(0);
            $table->decimal('batas_minimum', 10, 2)->default(5);
            $table->timestamps();
        });

        Schema::create('riwayat_stoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_baku_id')->constrained('bahan_bakus')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('tipe', ['masuk', 'keluar']);
            $table->decimal('jumlah', 10, 2);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
        
        Schema::create('keluhans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->text('isi');
            $table->string('status', 20)->default('Baru');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_stoks');
        Schema::dropIfExists('bahan_bakus');
        Schema::dropIfExists('detail_pesanans');
        Schema::dropIfExists('pesanans');
        Schema::dropIfExists('tarif_layanans');
        Schema::dropIfExists('jenis_layanans');
        Schema::dropIfExists('jenis_cucians');
        Schema::dropIfExists('keluhans');
    }
};
