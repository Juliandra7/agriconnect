<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman ringkasan produk sebelum dicheckout
     */
    public function index(Request $request)
    {
        abort_unless(Auth::user()->role === 'Pembeli', 403);
        $pembeli_id = Auth::id();
        
        // Menangkap selected_ids baik dari POST form maupun GET url query
        $selected_ids = $request->input('selected_ids', []);

        // 🛠️ TAMBAHAN CADANGAN: Jika lewat refresh browser (GET), coba ambil dari session terdahulu
        if (empty($selected_ids) && $request->isMethod('get')) {
            $selected_ids = session('selected_ids', []);
        }

        if (!is_array($selected_ids)) {
            $selected_ids = [$selected_ids];
        }

        $selected_ids = array_values(array_filter(array_map('intval', array_unique($selected_ids)), function($id) {
            return $id > 0;
        }));

        // 🛠️ PROTEKSI REFRESH: Jika data produk benar-benar kosong
        if (empty($selected_ids)) {
            return redirect()->route('pembeli.keranjang')->with('error_notif', 'Silakan pilih produk yang ingin dibeli kembali dari keranjang belanja.');
        }

        // Simpan selected_ids ke session flash untuk mengantisipasi refresh halaman sementara
        session(['selected_ids' => $selected_ids]);

        $items = DB::table('keranjang as k')
            ->join('produk as p', 'k.produk_id', '=', 'p.id')
            ->where('k.pembeli_id', $pembeli_id)
            ->whereIn('k.id', $selected_ids)
            ->select(
                'k.id as keranjang_id', 
                'k.jumlah', 
                'k.produk_id', 
                'p.nama_produk', 
                'p.harga',      
                'p.satuan',      
                'p.stok',        
                'p.petani_id'    
            )
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('pembeli.keranjang')->with('error_notif', 'Produk terpilih tidak ditemukan.');
        }

        $total_belanja = $items->sum(function($item) {
            return $item->harga * $item->jumlah;
        });

        $user = DB::table('users')->where('id', $pembeli_id)->select('alamat_pengiriman')->first();
        $alamat_default = $user->alamat_pengiriman ?? '';

        return view('pembeli.checkout', compact('items', 'total_belanja', 'alamat_default', 'selected_ids'));
    }

    /**
     * Memproses pesanan, mengurangi stok, dan membersihkan keranjang
     */
    public function prosesCheckout(Request $request)
    {
        abort_unless(Auth::user()->role === 'Pembeli', 403);
        $pembeli_id = Auth::id();
        $request->validate([
            'alamat_tujuan' => 'required|string|max:2000',
            'metode_pembayaran' => 'required|in:Transfer Bank,COD',
        ]);
        $selected_ids = $request->input('selected_ids', []);
        
        // 🛠️ PERBAIKAN CADANGAN: Jika form POST gagal membawa array, baca via parameter URL Referer browser atau session
        if (empty($selected_ids)) {
            $referer = $request->headers->get('referer');
            if ($referer) {
                parse_str(parse_url($referer, PHP_URL_QUERY), $query_params);
                if (isset($query_params['selected_ids'])) {
                    $selected_ids = $query_params['selected_ids'];
                }
            }
        }
        
        if (empty($selected_ids)) {
            $selected_ids = session('selected_ids', []);
        }

        if (!is_array($selected_ids)) {
            $selected_ids = [$selected_ids];
        }

        $alamat_tujuan = $request->input('alamat_tujuan');
        $metode_pembayaran = $request->input('metode_pembayaran');

        if (empty($selected_ids) || empty($alamat_tujuan) || empty($metode_pembayaran)) {
            return redirect()->route('pembeli.keranjang')->with('error_notif', 'Data checkout tidak lengkap atau produk belum dicentang.');
        }

        DB::beginTransaction();

        // Ambil data item yang valid dan kunci baris produk untuk mencegah race condition stok.
        $items = DB::table('keranjang as k')
            ->join('produk as p', 'k.produk_id', '=', 'p.id')
            ->where('k.pembeli_id', $pembeli_id)
            ->whereIn('k.id', $selected_ids)
            ->select('k.produk_id', 'k.jumlah', 'p.harga', 'p.stok')
            ->lockForUpdate()
            ->get();

        if ($items->isEmpty()) {
            DB::rollBack();
            return redirect()->route('pembeli.keranjang')->with('error_notif', 'Item yang dipilih tidak valid atau sudah diproses.');
        }

        // Hitung total belanjaan
        $total_belanja = $items->sum(function($item) {
            return $item->harga * $item->jumlah;
        });

        // 🛠️ GENERATE KODE VA: Membuat kombinasi angka unik (Contoh: Kode Bank 6035 + ID User + 4 Angka Acak)
        $virtual_account = null;
        if ($metode_pembayaran === 'Transfer Bank') {
            $virtual_account = '6035' . str_pad($pembeli_id, 3, '0', STR_PAD_LEFT) . rand(1000, 9999);
        }

        try {
            // 1. Simpan ke tabel pesanan 
            // Kolom 'status_pesanan' dan 'status_pembayaran' tidak di-insert manual agar menggunakan 
            // nilai bawaan (Default) resmi dari ENUM database Anda secara aman dan konsisten.
            $pesanan_id = DB::table('pesanan')->insertGetId([
                'pembeli_id'        => $pembeli_id,
                'total_harga'       => $total_belanja,
                'alamat_tujuan'     => $alamat_tujuan,
                'metode_pembayaran' => $metode_pembayaran,
                'kode_va'           => $virtual_account, 
                'created_at'        => now(),
            ]);

            // 2. Simpan detail pesanan & Kurangi Stok Produk
            foreach ($items as $item) {
                // Validasi kecukupan stok sebelum dibeli
                if ($item->stok < $item->jumlah) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
                }

                DB::table('detail_pesanan')->insert([
                    'pesanan_id' => $pesanan_id,
                    'produk_id' => $item->produk_id, 
                    'jumlah' => $item->jumlah,
                    'harga_saat_beli' => $item->harga,
                ]);

                DB::table('produk')
                    ->where('id', $item->produk_id) 
                    ->decrement('stok', $item->jumlah);
            }

            // 3. Hapus item yang sudah dibeli dari keranjang
            DB::table('keranjang')
                ->where('pembeli_id', $pembeli_id)
                ->whereIn('id', $selected_ids)
                ->delete();

            DB::commit();

            // Clear session data setelah checkout sukses
            session()->forget('selected_ids');

            return redirect()->route('riwayat')->with('success_notif', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem. Silakan coba kembali.');
        }
    }
}