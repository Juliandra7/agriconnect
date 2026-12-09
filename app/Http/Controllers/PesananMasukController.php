<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PesananMasukController extends Controller
{
    /**
     * Menampilkan daftar pesanan yang berisi produk milik Petani yang sedang login
     */
    public function index()
    {
        abort_unless(Auth::user()->role === 'Petani', 403);
        $petani_id = Auth::id();

        // Mengambil pesanan unik yang mengandung komoditas milik petani ini
        $pesanans = DB::table('pesanan as p')
            ->join('detail_pesanan as dp', 'p.id', '=', 'dp.pesanan_id')
            ->join('produk as pr', 'dp.produk_id', '=', 'pr.id')
            ->join('users as u', 'p.pembeli_id', '=', 'u.id')
            ->where('pr.petani_id', $petani_id)
            ->select('p.id', 'p.total_harga', 'p.status_pesanan', 'p.status_pembayaran', 'p.created_at', 'p.alamat_tujuan', 'u.nama_lengkap as nama_pembeli')
            ->distinct()
            ->orderBy('p.created_at', 'desc')
            ->get();

        return view('petani.pesanan.index', compact('pesanans'));
    }

    /**
     * Memperbarui status logistik/pesanan
     */
    public function updateStatus(Request $request)
    {
        abort_unless(Auth::user()->role === 'Petani', 403);
        $request->validate([
            'pesanan_id'     => 'required|integer',
            'status_pesanan' => 'required|string|in:Menunggu Konfirmasi,Diproses,Dikirim,Selesai'
        ]);

        $petani_id = Auth::id();
        $pesanan_id = $request->pesanan_id;
        $status_baru = $request->status_pesanan;

        // Validasi Keamanan: Pastikan pesanan tersebut memang benar-benar berisi produk milik petani ini
        $punya_akses = DB::table('pesanan as p')
            ->join('detail_pesanan as dp', 'p.id', '=', 'dp.pesanan_id')
            ->join('produk as pr', 'dp.produk_id', '=', 'pr.id')
            ->where('p.id', $pesanan_id)
            ->where('pr.petani_id', $petani_id)
            ->exists();

        if (!$punya_akses) {
            return redirect()->back()->with('error', 'Akses ditolak! Anda tidak memiliki hak atas pesanan ini.');
        }

        // Jalankan pembaruan status jika validasi kepemilikan lolos
        DB::table('pesanan')
            ->where('id', $pesanan_id)
            ->update(['status_pesanan' => $status_baru]);

        return redirect()->back()->with('success', 'Status logistik pesanan berhasil diperbarui!');
    }

    /**
     * 🛠️ TAMBAHAN BARU: Menampilkan Detail Pesanan Masuk Khusus Komoditas Petani yang Login
     */
public function show($id)
    {
        abort_unless(Auth::user()->role === 'Petani', 403);
        $petani_id = Auth::id();

        // 1. Ambil info umum pesanan & profil pembeli
        $info = DB::table('pesanan as p')
            ->join('users as u', 'p.pembeli_id', '=', 'u.id')
            ->select('p.*', 'u.nama_lengkap', 'u.email')
            ->where('p.id', $id)
            ->first();

        // Validasi Keamanan: Jika dokumen pesanan global tidak ditemukan
        if (!$info) {
            // 🛠️ PERBAIKAN KONSISTENSI: Menggunakan redirect ke URL langsung untuk menghindari error Route Not Found
            return redirect('/pesanan-masuk')
                             ->with('error', 'Pesanan tidak ditemukan!');
        }

        // 2. Ambil komoditas produk milik petani ini saja yang ada dalam pesanan tersebut
        $items = DB::table('detail_pesanan as dp')
            ->join('produk as pr', 'dp.produk_id', '=', 'pr.id')
            ->select('dp.*', 'pr.nama_produk', 'pr.satuan')
            ->where('dp.pesanan_id', $id)
            ->where('pr.petani_id', $petani_id)
            ->get();

        // Validasi Keamanan: Jika pesanan ada, tetapi tidak berisi produk milik petani yang sedang login
        if ($items->isEmpty()) {
            // 🛠️ PERBAIKAN KONSISTENSI: Menggunakan redirect ke URL langsung untuk menghindari error Route Not Found
            return redirect('/pesanan-masuk')
                             ->with('error', 'Akses ditolak! Anda tidak memiliki hak atas data pesanan ini.');
        }

        // Sesuai struktur view bawaan Anda, diarahkan ke folder petani/pesanan/detail
        return view('petani.pesanan.detail', compact('info', 'items', 'id'));
    }
}