<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembeliController extends Controller
{
    /**
     * Menampilkan Halaman Dashboard Pembeli
     */
    public function dashboard()
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        $user_id = Auth::id();

        // 1. Hitung total Pesanan Belum Selesai milik Pembeli
        $stat1 = DB::table('pesanan')
                    ->where('pembeli_id', $user_id)
                    ->where('status_pesanan', '!=', 'Selesai')
                    ->count();

        // 2. Hitung jumlah produk yang ada di Keranjang Pembeli
        $stat2 = DB::table('keranjang')
                    ->where('pembeli_id', $user_id)
                    ->sum('jumlah') ?? 0;

        // 3. Hitung total Pengajuan Minat Lahan milik Pembeli
        $stat3 = DB::table('pengajuan_minat')
                    ->where('pembeli_id', $user_id)
                    ->count();

        // Oper data statistik ke view pembeli.dashboard
        return view('pembeli.dashboard', compact('stat1', 'stat2', 'stat3'));
    }

    /**
     * Menampilkan Halaman Cari Lahan Pre-Panen (Fitur 7)
     * Menggunakan DB Query Builder tanpa Model Lahan
     */
    public function cariLahan(Request $request)
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        // Ambil input pencarian dari query string (?search=...)
        $searchKeyword = $request->query('search', '');

        // Hubungkan tabel lahan dengan tabel users untuk mengambil nama lengkap petani
        $query = DB::table('lahan as l')
                    ->join('users as u', 'l.petani_id', '=', 'u.id')
                    ->select('l.*', 'u.nama_lengkap as nama_petani')
                    ->where('l.status_listing', 'Buka');

        // Jika user mengisi kolom pencarian, filter berdasarkan komoditas atau alamat lahan
        if (!empty($searchKeyword)) {
            $query->where(function ($q) use ($searchKeyword) {
                $q->where('l.komoditas', 'like', '%' . $searchKeyword . '%')
                  ->orWhere('l.alamat_lahan', 'like', '%' . $searchKeyword . '%');
            });
        }

        // Urutkan berdasarkan tanggal dibuat (terbaru)
        $lahans = $query->orderBy('l.created_at', 'desc')->get();

        // Kirim data lahan dan kata kunci pencarian ke view Blade
        return view('pembeli.cari_lahan', compact('lahans', 'searchKeyword'));
    }

    /**
     * Menampilkan Detail Lahan untuk Pembeli
     */
    public function detailLahan($id)
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        $pembeli_id = Auth::id();

        // 1. Mengambil data lahan berdasarkan id (ditambah email petani sesuai kebutuhan view detail)
        $data = DB::table('lahan as l')
                    ->join('users as u', 'l.petani_id', '=', 'u.id')
                    ->select('l.*', 'u.nama_lengkap as nama_petani', 'u.email as email_petani')
                    ->where('l.id', $id)
                    ->first();

        if (!$data) {
            return redirect()->route('pembeli.cari-lahan')->with('error_notif', 'Data lahan tidak ditemukan!');
        }

        // 2. CEK SUDAH AJUKAN MINAT: Mencari status pengajuan dari pembeli saat ini pada lahan tersebut
        $cekMinat = DB::table('pengajuan_minat')
                        ->where('lahan_id', $id)
                        ->where('pembeli_id', $pembeli_id)
                        ->first();

        $sudah = $cekMinat ? true : false;
        $status = $cekMinat ? $cekMinat->status : null;

        // Mengembalikan ke file view detail_lahan dengan melemparkan variabel yang dibutuhkan
        return view('pembeli.detail_lahan', compact('data', 'sudah', 'status', 'id'));
    }

    /**
     * Memproses Form Pengajuan Minat (POST)
     */
    public function prosesAjukanMinat(Request $request, $id)
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403);
        }

        $pembeli_id = Auth::id();

        // Validasi agar pesan tidak boleh kosong
        $request->validate([
            'pesan_singkat' => 'required|string',
        ]);

        $lahan = DB::table('lahan')
            ->where('id', $id)
            ->where('status_listing', 'Buka')
            ->where('status', 'approved')
            ->exists();
        if (!$lahan) {
            return redirect()->back()->with('error_notif', 'Lahan tidak tersedia untuk pengajuan.');
        }

        $alreadySubmitted = DB::table('pengajuan_minat')
            ->where('lahan_id', $id)
            ->where('pembeli_id', $pembeli_id)
            ->exists();
        if ($alreadySubmitted) {
            return redirect()->back()->with('error_notif', 'Anda sudah mengajukan minat pada lahan ini.');
        }

        try {
            // Memasukkan data ke tabel pengajuan_minat menggunakan Query Builder kustom
            DB::table('pengajuan_minat')->insert([
                'lahan_id' => $id,
                'pembeli_id' => $pembeli_id,
                'pesan' => $request->pesan_singkat,
                'status' => 'Menunggu',
            ]);

            return redirect()->back()->with('success_notif', 'Minat berhasil diajukan!');
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error_notif', 'Terjadi kesalahan sistem. Silakan coba kembali.');
        }
    }

    /**
     * Menampilkan Halaman Status Pengajuan Minat (Riwayat)
     */
    public function statusMinat()
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        $pembeli_id = Auth::id();

        // Mengambil seluruh riwayat pengajuan minat milik pembeli ini menggunakan Query Builder kustom
        $riwayatMinat = DB::table('pengajuan_minat as p')
                            ->join('lahan as l', 'p.lahan_id', '=', 'l.id')
                            ->join('users as u', 'l.petani_id', '=', 'u.id')
                            ->select(
                                'p.id as id_pengajuan', 'p.pesan', 'p.status', 'p.created_at', 
                                'l.komoditas', 'l.luas_lahan', 'l.id as lahan_id',
                                'u.nama_lengkap as nama_petani', 'u.id as petani_id'
                            )
                            ->where('p.pembeli_id', $pembeli_id)
                            ->orderBy('p.created_at', 'desc')
                            ->get();

        // Mengembalikan ke file view status_minat
        return view('pembeli.status_minat', compact('riwayatMinat'));
    }

    /**
     * Menampilkan Pasar Hasil Panen (Halaman Belanja)
     */
    public function indexBelanja(Request $request)
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        $search = $request->input('search', '');
        $kategori = $request->input('kategori', '');

        // Query produk yang stoknya masih tersedia beserta nama petaninya
        $query = DB::table('produk as p')
            ->join('users as u', 'p.petani_id', '=', 'u.id')
            ->select('p.*', 'u.nama_lengkap as nama_petani')
            ->where('p.stok', '>', 0);

        // Filter pencarian berdasarkan nama produk
        if (!empty($search)) {
            $query->where('p.nama_produk', 'like', '%' . $search . '%');
        }

        // Filter kategori
        if (!empty($kategori)) {
            $query->where('p.kategori', $kategori);
        }

        $produk = $query->orderBy('p.created_at', 'desc')->get();

        return view('pembeli.belanja', compact('produk', 'search', 'kategori'));
    }

    /**
     * Memproses tambah produk ke keranjang belanja
     */
    public function addToCart(Request $request)
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        $request->validate([
            'produk_id' => 'required|integer'
        ]);

        $pembeli_id = Auth::id();
        $produk_id = $request->produk_id;
        $jumlah_tambah = 1;

        // Ambil data produk
        $produk = DB::table('produk')->where('id', $produk_id)->first();

        if (!$produk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan atau telah dihapus!');
        }

        // Cek apakah produk tersebut sudah ada di keranjang pembeli saat ini
        $cek_keranjang = DB::table('keranjang')
            ->where('pembeli_id', $pembeli_id)
            ->where('produk_id', $produk_id)
            ->first();

        if ($cek_keranjang) {
            $jumlah_baru = $cek_keranjang->jumlah + $jumlah_tambah;

            if ($jumlah_baru > $produk->stok) {
                return redirect()->back()->with('error', 'Gagal menambah! Stok ketersediaan ' . $produk->nama_produk . ' tidak mencukupi.');
            }

            DB::table('keranjang')
                ->where('id', $cek_keranjang->id)
                ->update([
                    'jumlah' => $jumlah_baru,
                ]);

            return redirect()->back()->with('success_cart', 'Kuantitas produk di keranjang berhasil diperbarui!');
        } else {
            if ($jumlah_tambah > $produk->stok) {
                return redirect()->back()->with('error', 'Stok hasil panen habis atau tidak mencukupi permintaan.');
            }

            DB::table('keranjang')->insert([
                'pembeli_id' => $pembeli_id,
                'produk_id'  => $produk_id,
                'jumlah'     => $jumlah_tambah,
            ]);

            return redirect()->back()->with('success_cart', 'Produk berhasil dimasukkan ke keranjang belanja!');
        }
    }

    /**
     * Menampilkan Daftar Keranjang Belanja Pembeli
     */
    public function indexKeranjang()
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        $pembeli_id = Auth::id();

        // Mengambil data keranjang belanja pembeli menggunakan Query Builder kustom
        $items = DB::table('keranjang as k')
            ->join('produk as p', 'k.produk_id', '=', 'p.id')
            ->join('users as u', 'p.petani_id', '=', 'u.id')
            ->select(
                'k.id as keranjang_id',
                'k.jumlah',
                'p.nama_produk',
                'p.harga',
                'p.satuan',
                'p.foto_produk',
                'p.stok',
                'u.nama_lengkap as nama_petani'
            )
            ->where('k.pembeli_id', $pembeli_id)
            ->orderBy('k.id', 'desc')
            ->get();

        // Hitung total akumulatif awal dari keseluruhan isi keranjang
        $total = 0;
        foreach ($items as $item) {
            $total += $item->harga * $item->jumlah;
        }

        return view('pembeli.keranjang', compact('items', 'total'));
    }

    /**
     * Memperbarui Kuantitas Produk di Keranjang
     */
    public function updateQtyCart(Request $request)
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403);
        }

        $request->validate([
            'id_keranjang' => 'required|integer',
            'qty' => 'required|integer'
        ]);

        $pembeli_id = Auth::id();
        $id_keranjang = $request->id_keranjang;
        $qty_baru = (int)$request->qty;

        // Ambil info stok barang saat ini
        $cek = DB::table('keranjang as k')
            ->join('produk as p', 'k.produk_id', '=', 'p.id')
            ->select('p.stok', 'p.nama_produk')
            ->where('k.id', $id_keranjang)
            ->where('k.pembeli_id', $pembeli_id)
            ->first();

        if (!$cek) {
            return redirect()->back()->with('error_notif', 'Data produk di keranjang tidak ditemukan.');
        }

        if ($qty_baru > $cek->stok) {
            return redirect()->back()->with('error_notif', 'Gagal mengubah! Batas maksimum stok ketersediaan untuk ' . $cek->nama_produk . ' adalah ' . $cek->stok . '.');
        } elseif ($qty_baru < 1) {
            // Jika kuantitas diatur kurang dari 1, otomatis hapus barang dari daftar
            DB::table('keranjang')
                ->where('id', $id_keranjang)
                ->where('pembeli_id', $pembeli_id)
                ->delete();

            return redirect()->back()->with('success_notif', 'Produk dihapus karena kuantitas mencapai batas minimal.');
        } else {
            // Update kuantitas terbaru
            DB::table('keranjang')
                ->where('id', $id_keranjang)
                ->where('pembeli_id', $pembeli_id)
                ->update([
                    'jumlah' => $qty_baru,
                ]);

            return redirect()->back()->with('success_notif', 'Kuantitas produk berhasil diperbarui.');
        }
    }

    /**
     * Mengeluarkan/Menghapus Item dari Keranjang
     */
    public function hapusItemCart($id)
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403);
        }

        $pembeli_id = Auth::id();

        DB::table('keranjang')
            ->where('id', $id)
            ->where('pembeli_id', $pembeli_id)
            ->delete();

        return redirect()->back()->with('success_notif', 'Produk berhasil dikeluarkan dari keranjang belanja.');
    }

    /**
     * Menampilkan Halaman Riwayat Pesanan Pembeli
     */
    public function riwayatPesanan()
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        $pembeli_id = Auth::id();

        // Ambil semua pesanan milik pembeli tersebut diurutkan dari yang terbaru
        $pesanan = DB::table('pesanan')
            ->where('pembeli_id', $pembeli_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pembeli.riwayat', compact('pesanan'));
    }

    /**
     * Memproses Konfirmasi Pesanan Selesai (POST)
     */
    public function konfirmasiSelesai(Request $request)
    {
        // 🔒 PROTEKSI KONSISTEN: Pastikan hanya Pembeli yang bisa akses
        if (Auth::user()->role !== 'Pembeli') {
            abort(403, 'Anda tidak memiliki hak akses ke tindakan ini.');
        }

        $pembeli_id = Auth::id();
        $id_pesanan = $request->input('id_pesanan');

        // Validasi apakah pesanan benar milik user ini dan sedang berstatus 'Dikirim'
        $cekPesanan = DB::table('pesanan')
            ->where('id', $id_pesanan)
            ->where('pembeli_id', $pembeli_id)
            ->where('status_pesanan', 'Dikirim')
            ->first();

        if ($cekPesanan) {
            // Update status menjadi Selesai tanpa memaksakan kolom timestamps bawaan Eloquent
            DB::table('pesanan')
                ->where('id', $id_pesanan)
                ->update(['status_pesanan' => 'Selesai']);

            return redirect()->back()->with('success_riwayat', 'Pesanan #' . $id_pesanan . ' berhasil dikonfirmasi selesai. Terima kasih telah berbelanja!');
        }

        return redirect()->back()->with('error_riwayat', 'Gagal mengonfirmasi pesanan atau status pesanan tidak valid.');
    }
}