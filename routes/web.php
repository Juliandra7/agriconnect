<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\Petani\LahanController;
use App\Http\Controllers\PeminatLahanController; // <-- PERBAIKAN: Disesuaikan dengan namespace di Controller Anda
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananMasukController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ChatController;

Route::middleware(['auth', 'role:Petani'])->group(function () {
    // Menampilkan daftar pesanan masuk (Tambahkan ->name('petani.pesanan-masuk.index'))
    Route::get('/pesanan-masuk', [PesananMasukController::class, 'index'])->name('petani.pesanan-masuk.index');
    
    // Tampilan Detail Pesanan Masuk Petani (Tambahkan ->name('petani.pesanan-masuk.show'))
    Route::get('/pesanan-masuk/detail/{id}', [PesananMasukController::class, 'show'])->name('petani.pesanan-masuk.show');
    
    // Memperbarui status pengiriman/logistik pesanan (Tambahkan ->name('petani.pesanan-masuk.update-status'))
    Route::post('/pesanan-masuk/update-status', [PesananMasukController::class, 'updateStatus'])->name('petani.pesanan-masuk.update-status');
});

Route::middleware(['auth'])->group(function () {
    
    // Rute utama halaman chat (Murni dikelola oleh ChatController)
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    
    // Rute untuk mengambil data chat secara real-time/AJAX
    Route::get('/chat/api/fetch', [ChatController::class, 'fetchMessages'])->name('chat.api.fetch');
    
    // Rute API untuk mengirim pesan chat
    Route::post('/chat/api/send', [ChatController::class, 'sendMessage'])->name('chat.api.send');

    // 🛠️ PERBAIKAN: Berikan tanda komentar (//) atau HAPUS baris ini karena metodenya tidak ada di PembeliController
    // Route::get('/pembeli/chat', [PembeliController::class, 'chat'])->name('pembeli.chat');
});


// Tambahkan ini di dalam grup pembeli pada file routes/web.php Anda
Route::middleware(['auth', 'role:Pembeli'])->group(function () {
    Route::get('/riwayat-pesanan', [PembeliController::class, 'riwayatPesanan'])->name('riwayat');
    Route::post('/riwayat-pesanan/konfirmasi', [PembeliController::class, 'konfirmasiSelesai'])->name('riwayat.konfirmasi');
});

// 🟢 Cukup gunakan middleware 'auth' bawaan Laravel
Route::middleware(['auth', 'role:Pembeli'])->prefix('pembeli')->name('pembeli.')->group(function () {
    
    // Route Dashboard & Lahan
    Route::get('/dashboard', [PembeliController::class, 'dashboard'])->name('dashboard');
    Route::get('/cari-lahan', [PembeliController::class, 'cariLahan'])->name('cari-lahan');
    Route::get('/lahan/{id}', [PembeliController::class, 'detailLahan'])->name('lahan.detail');
    Route::post('/lahan/{id}/minat', [PembeliController::class, 'prosesAjukanMinat'])->name('lahan.proses-minat');
    Route::get('/status-minat', [PembeliController::class, 'statusMinat'])->name('status-minat');

    // Route Pasar Hasil Panen (Belanja)
    Route::get('/belanja', [PembeliController::class, 'indexBelanja'])->name('belanja');
    Route::post('/keranjang/add', [PembeliController::class, 'addToCart'])->name('keranjang.add');

    // Route Keranjang Belanja
    Route::get('/keranjang', [PembeliController::class, 'indexKeranjang'])->name('keranjang');
    Route::post('/keranjang/update', [PembeliController::class, 'updateQtyCart'])->name('keranjang.update');
    Route::get('/keranjang/hapus/{id}', [PembeliController::class, 'hapusItemCart'])->name('keranjang.hapus');

    // 🛠️ PERBAIKAN UTAMA: Menggunakan POST, fungsi 'index', dan name rute disesuaikan dengan form
    // 🛠️ PERBAIKAN: Mengizinkan request GET dan POST masuk ke halaman checkout
    Route::match(['get', 'post'], '/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/proses', [CheckoutController::class, 'prosesCheckout'])->name('checkout.proses');
});

Route::middleware(['auth', 'role:Pembeli'])->group(function () {
    
    // Halaman Pasar / Belanja Produk
    Route::get('/belanja', [PembeliController::class, 'indexBelanja'])->name('pembeli.belanja.alias');
    
    // Proses Tambah ke Keranjang Belanja
    Route::post('/keranjang/add', [PembeliController::class, 'addToCart'])->name('pembeli.keranjang.add.alias');

});

Route::middleware(['auth', 'role:Pembeli'])->group(function () {
    // Dashboard & Cari Lahan
    Route::get('/pembeli/dashboard', [PembeliController::class, 'dashboard'])->name('pembeli.dashboard');
    Route::get('/pembeli/cari-lahan', [PembeliController::class, 'cariLahan'])->name('pembeli.cari-lahan');
    Route::get('/pembeli/detail-lahan/{id}', [PembeliController::class, 'detailLahan'])->name('pembeli.detail-lahan');
    Route::post('/pembeli/detail-lahan/{id}', [PembeliController::class, 'prosesAjukanMinat'])->name('pembeli.proses-minat');
    
    // Rute Status Minat Pembeli
    Route::get('/pembeli/status-minat', [PembeliController::class, 'statusMinat'])->name('pembeli.status-minat');
});

Route::middleware(['auth', 'role:Pembeli'])->group(function () {
    // Dashboard & Cari Lahan
    Route::get('/pembeli/dashboard', [PembeliController::class, 'dashboard'])->name('pembeli.dashboard');
    Route::get('/pembeli/cari-lahan', [PembeliController::class, 'cariLahan'])->name('pembeli.cari-lahan');

    // Rute Tampilan Detail Lahan (GET)
    Route::get('/pembeli/detail-lahan/{id}', [PembeliController::class, 'detailLahan'])->name('pembeli.detail-lahan');
    
    // Rute Kirim Pengajuan Minat (POST)
    Route::post('/pembeli/detail-lahan/{id}', [PembeliController::class, 'prosesAjukanMinat'])->name('pembeli.proses-minat');
});

Route::middleware(['auth', 'role:Pembeli'])->group(function () {
    // Dashboard Pembeli
    Route::get('/pembeli/dashboard', [PembeliController::class, 'dashboard'])->name('pembeli.dashboard');
    
    // Cari Lahan Pembeli
    Route::get('/pembeli/cari-lahan', [PembeliController::class, 'cariLahan'])->name('pembeli.cari-lahan');

    // Detail Lahan
    Route::get('/pembeli/detail-lahan/{id}', [PembeliController::class, 'detailLahan'])->name('pembeli.detail-lahan');
});

Route::middleware(['auth', 'role:Pembeli'])->group(function () {
    // Rute dashboard pembeli
    Route::get('/pembeli/dashboard', [PembeliController::class, 'dashboard'])->name('pembeli.dashboard');
    
    // Rute cari lahan pembeli
    Route::get('/pembeli/cari-lahan', [PembeliController::class, 'cariLahan'])->name('pembeli.cari-lahan');
});

Route::middleware(['auth', 'role:Petani'])->group(function () {
    // Rute Edit & Update Produk
    Route::get('/produk-saya/edit/{id}', [ProdukController::class, 'edit']);
    Route::post('/produk-saya/update/{id}', [ProdukController::class, 'update']);
});

Route::middleware(['auth', 'role:Petani'])->group(function () {
    // Halaman Form Edit Lahan
    Route::get('/lahan-saya/edit/{id}', [LahanController::class, 'edit'])->name('lahan.edit');
    // Proses Simpan Update Lahan
    Route::post('/lahan-saya/update/{id}', [LahanController::class, 'update'])->name('lahan.update');
});

Route::middleware(['auth', 'role:Petani'])->group(function () {
    // Menampilkan daftar pesanan masuk
    Route::get('/pesanan-masuk', [PesananMasukController::class, 'index']);
    
    // Memperbarui status pengiriman/logistik pesanan
    Route::post('/pesanan-masuk/update-status', [PesananMasukController::class, 'updateStatus']);
});

Route::middleware(['auth', 'role:Petani'])->group(function () {
    // Jalur untuk menampilkan form tambah produk
    Route::get('/produk-saya/tambah', [ProdukController::class, 'create']);
    // Jalur untuk memproses kiriman data form (Simpan)
    Route::post('/produk-saya/simpan', [ProdukController::class, 'store']);
});

Route::middleware(['auth', 'role:Petani'])->group(function () {
    
    // Manajemen Produk Petani
    Route::get('/produk-saya', [ProdukController::class, 'index']);
    Route::delete('/produk-saya/hapus/{id}', [ProdukController::class, 'destroy']);
    
    // Placeholder rute untuk langkah berikutnya (form tambah & simpan)
    Route::get('/produk-saya/tambah', [ProdukController::class, 'create']);
    Route::get('/produk-saya/edit/{id}', [ProdukController::class, 'edit']);
});

/*
|--------------------------------------------------------------------------
| 1. GUEST ROUTES (Rute Publik - Sebelum Login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

Route::middleware(['guest'])->group(function () {
    // Halaman Login & Proses
    Route::get('/login', function () { return view('login'); })->name('login');
    Route::post('/login', [AuthController::class, 'login_proses']);

    // Halaman Register & Proses
    Route::get('/register', function () { return view('register'); });
    Route::post('/register', [AuthController::class, 'register_proses']);
});

/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATED ROUTES (Harus Login Terlebih Dahulu)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Rute Umum setelah login (Proses Logout)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
     |-- A. KELOMPOK KHUSUS PETANI --
     */
    Route::prefix('petani')->middleware('role:Petani')->group(function () {
        // Dashboard Petani
        Route::get('/dashboard', [PetaniController::class, 'index'])->name('petani.dashboard');
    });

    // Katalog Lahan Petani
    Route::get('/lahan-saya', [LahanController::class, 'index'])->middleware('role:Petani');
    Route::get('/lahan-saya/tambah', [LahanController::class, 'create'])->middleware('role:Petani');
    Route::post('/lahan-saya/simpan', [LahanController::class, 'store'])->middleware('role:Petani');
    Route::delete('/lahan-saya/hapus/{id}', [LahanController::class, 'destroy'])->middleware('role:Petani');
    Route::patch('/lahan-saya/toggle-status/{id}', [LahanController::class, 'toggleStatus'])->middleware('role:Petani');

    // Peminat Lahan Petani (Diatur di dalam middleware auth agar aman)
    Route::get('/peminat-lahan', [PeminatLahanController::class, 'index'])->middleware('role:Petani');
    Route::post('/peminat-lahan/update-status', [PeminatLahanController::class, 'updateStatus'])->middleware('role:Petani');

    /*
     |-- B. KELOMPOK KHUSUS ADMIN --
     */
    Route::prefix('admin')->middleware('role:Admin')->group(function () {
        // Dashboard Admin
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

        // 📊 Rute Halaman Statistik Admin
        Route::get('/statistik', [AdminController::class, 'statistik'])->name('admin.statistik');

        // 📥 TAMBAHAN BARU: Kelompok Rute Proses Export Data (.CSV)
        Route::get('/export/users', [AdminController::class, 'exportUsers'])->name('admin.export.users');
        Route::get('/export/produk', [AdminController::class, 'exportProduk'])->name('admin.export.produk');
        Route::get('/export/lahan', [AdminController::class, 'exportLahan'])->name('admin.export.lahan');

        // Verifikasi Akun Petani oleh Admin (Nama disesuaikan menjadi verifikasi.index demi kecocokan sistem blade)
        Route::get('/verifikasi', [AdminController::class, 'index_verifikasi'])->name('admin.verifikasi.index');
        Route::post('/verifikasi/setujui/{id}', [AdminController::class, 'verifikasi_petani'])->name('admin.verifikasi.setujui');
        Route::post('/verifikasi/tolak/{id}', [AdminController::class, 'tolak_petani'])->name('admin.verifikasi.tolak');

        // 🌾 Verifikasi Lahan Menggunakan AdminController (Tanpa Model Lahan)
        Route::get('/verifikasi-lahan', [AdminController::class, 'index_verifikasi_lahan'])->name('admin.verifikasi-lahan.index');
        Route::put('/verifikasi-lahan/{id}/approve', [AdminController::class, 'approve_lahan'])->name('admin.verifikasi-lahan.approve');
        Route::put('/verifikasi-lahan/{id}/reject', [AdminController::class, 'reject_lahan'])->name('admin.verifikasi-lahan.reject');
    });

});