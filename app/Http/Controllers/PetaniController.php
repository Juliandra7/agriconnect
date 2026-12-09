<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Digunakan untuk menjalankan query database lewat Query Builder

class PetaniController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;
        $user_id = $user->id;
        abort_unless($role === 'Petani', 403);

        // 1. Cek Status Verifikasi Khusus Petani
        if ($role === 'Petani' && $user->status_verifikasi === 'Menunggu') {
            return view('petani.pending', compact('user'));
        }

        // 2. Inisialisasi Variabel Angka Statis & Grafik
        $stat1 = 0; $stat2 = 0; $stat3 = 0;
        $chart_petani = [];
        $label1 = ""; $label2 = ""; $label3 = "";

        // 3. Ambil data dari database menggunakan standard Laravel Query Builder
        if ($role === 'Petani') {
            // Stat 1: Produk Aktif
            $stat1 = DB::table('produk')
                        ->where('petani_id', $user_id)
                        ->where('stok', '>', 0)
                        ->count();

            // Stat 2: Pesanan Berjalan
            $stat2 = DB::table('pesanan as p')
                        ->join('detail_pesanan as dp', 'p.id', '=', 'dp.pesanan_id')
                        ->join('produk as pr', 'dp.produk_id', '=', 'pr.id')
                        ->where('pr.petani_id', $user_id)
                        ->where('p.status_pesanan', '!=', 'Selesai')
                        ->distinct('p.id')
                        ->count();

            // Stat 3: Lahan Aktif
            $stat3 = DB::table('lahan')
                        ->where('petani_id', $user_id)
                        ->where('status_listing', 'Buka')
                        ->count();

            $label1 = "Produk Aktif"; 
            $label2 = "Pesanan Berjalan"; 
            $label3 = "Lahan Aktif";

            $chart_petani = [
                ['label' => 'Produk Aktif', 'count' => $stat1, 'color' => '#10b981'],
                ['label' => 'Lahan Aktif', 'count' => $stat3, 'color' => '#0ea5e9'],
            ];

        } else {
            // JIKA ROLE PEMBELI
            $stat1 = DB::table('pesanan')
                        ->where('pembeli_id', $user_id)
                        ->where('status_pesanan', '!=', 'Selesai')
                        ->count();

            $stat2 = DB::table('keranjang')
                        ->where('pembeli_id', $user_id)
                        ->sum('jumlah') ?? 0;

            $stat3 = DB::table('pengajuan_minat')
                        ->where('pembeli_id', $user_id)
                        ->count();

            $label1 = "Pesanan Saya"; 
            $label2 = "Isi Keranjang"; 
            $label3 = "Minat Lahan";
        }

        // 4. Kirim semua data yang sudah matang ke dalam view dashboard utama
        return view('petani.dashboard', compact(
            'user', 'role', 'stat1', 'stat2', 'stat3', 'label1', 'label2', 'label3', 'chart_petani'
        ));
    }
}