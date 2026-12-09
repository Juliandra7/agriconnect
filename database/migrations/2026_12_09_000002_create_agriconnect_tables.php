<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('petani_id')->constrained('users')->restrictOnDelete();
            $table->string('nama_produk');
            $table->string('kategori', 100);
            $table->decimal('harga', 15, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->string('satuan', 30);
            $table->string('foto_produk')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            $table->index(['petani_id', 'stok']);
            $table->index('kategori');
        });

        Schema::create('lahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('petani_id')->constrained('users')->restrictOnDelete();
            $table->string('komoditas', 50);
            $table->string('luas_lahan', 50);
            $table->date('estimasi_panen');
            $table->decimal('harga_min', 15, 2);
            $table->decimal('harga_max', 15, 2);
            $table->boolean('bisa_nego')->default(false);
            $table->text('alamat_lahan');
            $table->string('link_gmaps');
            $table->longText('deskripsi')->nullable();
            $table->string('foto_lahan')->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('status_listing', 30)->default('Buka');
            $table->timestamps();
            $table->index(['petani_id', 'created_at']);
            $table->index(['status', 'status_listing']);
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembeli_id')->constrained('users')->restrictOnDelete();
            $table->decimal('total_harga', 15, 2);
            $table->text('alamat_tujuan');
            $table->string('metode_pembayaran', 40);
            $table->string('kode_va', 40)->nullable();
            $table->string('status_pesanan', 40)->default('Menunggu Konfirmasi');
            $table->string('status_pembayaran', 40)->default('Belum Bayar');
            $table->timestamps();
            $table->index(['pembeli_id', 'created_at']);
            $table->index('status_pesanan');
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_saat_beli', 15, 2);
            $table->unique(['pesanan_id', 'produk_id']);
        });

        Schema::create('keranjang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembeli_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->unsignedInteger('jumlah')->default(1);
            $table->timestamps();
            $table->unique(['pembeli_id', 'produk_id']);
        });

        Schema::create('pengajuan_minat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lahan_id')->constrained('lahan')->cascadeOnDelete();
            $table->foreignId('pembeli_id')->constrained('users')->cascadeOnDelete();
            $table->text('pesan');
            $table->string('status', 30)->default('Menunggu');
            $table->timestamps();
            $table->unique(['lahan_id', 'pembeli_id']);
            $table->index(['pembeli_id', 'created_at']);
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengirim_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('penerima_id')->constrained('users')->cascadeOnDelete();
            $table->text('pesan');
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['pengirim_id', 'penerima_id', 'id']);
            $table->index(['penerima_id', 'pengirim_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('pengajuan_minat');
        Schema::dropIfExists('keranjang');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('lahan');
        Schema::dropIfExists('produk');
    }
};
