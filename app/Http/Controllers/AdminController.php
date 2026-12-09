<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Pastikan baris ini ada untuk menggunakan DB::table
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === 'Admin', 403);
        // 1. Ambil statistik total utama
        $total_pembeli = DB::table('users')->where('role', 'Pembeli')->count();
        $total_petani  = DB::table('users')->where('role', 'Petani')->count();
        $total_produk  = DB::table('produk')->count();
        
        // Di sini letak kodenya! Menghitung total GMV dari kolom total_harga di tabel pesanan
        $total_gmv = DB::table('pesanan')->sum('total_harga') ?? 0;

        // 3. Ambil data chart peringkat penjualan petani (Peringkat 6 besar)
        $chart_result = DB::table('users as u')
            ->join('produk as p', 'p.petani_id', '=', 'u.id')
            ->join('detail_pesanan as dp', 'dp.produk_id', '=', 'p.id')
            ->join('pesanan as o', 'o.id', '=', 'dp.pesanan_id')
            ->where('u.role', 'Petani')
            ->select('u.nama_lengkap', DB::raw('COUNT(dp.id) as total_penjualan'))
            ->groupBy(['u.id', 'u.nama_lengkap']) 
            ->orderBy('total_penjualan', 'desc')
            ->limit(6)
            ->get();

        // 4. Petakan hasil query menjadi format array untuk Chart.js
        $chart_petani = [];
        foreach ($chart_result as $row) {
            $chart_petani[] = [
                'name' => $row->nama_lengkap,
                'count' => (int) $row->total_penjualan
            ];
        }

        // 5. Kirim semua data ke file View dashboard admin
        return view('admin.dashboard', compact('total_pembeli', 'total_petani', 'total_produk', 'total_gmv', 'chart_petani'));
    }

    // =========================================================================
    // 🔥 FUNGSI UNTUK VERIFIKASI PETANI
    // =========================================================================

    /**
     * Menampilkan halaman daftar antrean verifikasi petani
     */
    public function index_verifikasi()
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Akses ditolak!');
        }

        $data_petani = DB::table('users')
                            ->where('role', 'Petani')
                            ->where('status_verifikasi', 'Menunggu')
                            ->get();

        return view('admin.verifikasi', compact('data_petani'));
    }

    /**
     * Menerima pendaftaran petani dan mengubah status menjadi Disetujui
     */
    public function verifikasi_petani($id)
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Akses ditolak!');
        }

        DB::table('users')
            ->where('id', $id)
            ->update(['status_verifikasi' => 'Disetujui']); 

        return redirect()->back()->with('msg', 'Akun Petani berhasil disetujui masuk ekosistem!');
    }

    /**
     * Menolak pendaftaran petani (menghapus data pendaftaran)
     */
    public function tolak_petani($id)
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Akses ditolak!');
        }

        DB::table('users')
            ->where('id', $id)
            ->delete(); 

        return redirect()->back()->with('msg', 'Pendaftaran akun petani telah berhasil ditolak.');
    }

    // =========================================================================
    // 🌾 TAMBAHAN BARU: FUNGSI UNTUK VERIFIKASI LAHAN (MENGGUNAKAN NATIVE DB)
    // =========================================================================

    /**
     * Menampilkan halaman daftar pengajuan lahan pending
     */
    public function index_verifikasi_lahan()
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Akses ditolak!');
        }

        // Mengambil data dari tabel 'lahan' menggunakan Query Builder
        $lahans = DB::table('lahan')->where('status', 'pending')->get();
        $total = $lahans->count();

        return view('admin.verifikasi-lahan', compact('lahans', 'total'));
    }

    /**
     * Menyetujui pengajuan lahan
     */
    public function approve_lahan($id)
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Akses ditolak!');
        }

        DB::table('lahan')
            ->where('id', $id)
            ->update(['status' => 'approved']); // Sesuaikan enum status disetujui di DB Anda

        return redirect()->back()->with('sukses', '✨ Pengajuan lahan berhasil disetujui!');
    }

    /**
     * Menolak pengajuan lahan
     */
    public function reject_lahan($id)
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Akses ditolak!');
        }

        DB::table('lahan')
            ->where('id', $id)
            ->update(['status' => 'rejected']); // Sesuaikan enum status ditolak di DB Anda

        return redirect()->back()->with('sukses', '❌ Pengajuan lahan telah ditolak.');
    }

    // =========================================================================
    // 📊 TAMBAHAN BARU: FUNGSI DASHBOARD STATISTIK UTUH
    // =========================================================================

    /**
     * Menampilkan halaman ringkasan statistik ekosistem AgriConnect
     */
    public function statistik()
    {
        // Proteksi memastikan hanya role Admin yang bisa masuk
        if (auth()->user()->role !== 'Admin') {
            abort(403, 'Akses ditolak!');
        }

        // 1. Ambil data hitungan dasar menggunakan Query Builder (DB::table)
        $pembeli = DB::table('users')->where('role', 'Pembeli')->count();
        $petani  = DB::table('users')->where('role', 'Petani')->count();
        
        // Menggunakan tabel 'pesanan' dan kolom 'total_harga' sesuai standar proyek Anda sebelumnya
        $gmv = DB::table('pesanan')->sum('total_harga') ?? 0;
        
        $total_lahan = DB::table('lahan')->count();
        $total_produk = DB::table('produk')->count();

        // 2. Ambil data lahan yang unik diminati dari tabel pengajuan_minat
        $lahan_diminati = DB::table('pengajuan_minat')
                            ->distinct('lahan_id')
                            ->count('lahan_id');

        // 3. Hitung matematika persentase indikator visual (Rasio Supply & Demand)
        $total_user = $pembeli + $petani;
        $persen_pembeli = $total_user > 0 ? round(($pembeli / $total_user) * 100) : 0;
        $persen_petani  = $total_user > 0 ? round(($petani / $total_user) * 100) : 0;

        $persen_lahan_diminati = $total_lahan > 0 ? round(($lahan_diminati / $total_lahan) * 100) : 0;

        // 4. Kirim variabel ke view admin.statistik
        return view('admin.statistik', compact(
            'pembeli', 
            'petani', 
            'gmv', 
            'total_lahan', 
            'lahan_diminati', 
            'total_produk', 
            'persen_pembeli', 
            'persen_petani', 
            'persen_lahan_diminati'
        ));
    }

    // =========================================================================
    // 📥 TAMBAHAN BARU: METODE EXPORT DATA KE CSV (KOMPATIBEL DENGAN MS EXCEL)
    // =========================================================================

/**
     * Export data semua pengguna (Users) ke file CSV
     */
    public function exportUsers()
    {
        if (auth()->user()->role !== 'Admin') { abort(403, 'Akses ditolak!'); }

        $filename = "AgriConnect_Data_Users_" . date('Y-m-d_H-i-s') . ".csv";
        
        // 🛠️ PERBAIKAN: Mengubah 'name' menjadi 'nama_lengkap' sesuai kolom asli di tabel users Anda
        $users = DB::table('users')->select('id', 'nama_lengkap', 'email', 'role', 'status_verifikasi', 'created_at')->get();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($users) {
            $file = fopen('php://output', 'w');
            
            // Tambahkan BOM agar karakter terbaca rapi oleh Microsoft Excel saat dibuka langsung
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // 📊 Merapikan Header: Menggunakan delimiter ';' agar otomatis terbagi menjadi kolom di Excel Indonesia
            fputcsv($file, ['ID User', 'Nama Lengkap', 'Email', 'Peran (Role)', 'Status Verifikasi', 'Tanggal Terdaftar'], ';');

            foreach ($users as $user) {
                // ✨ Merapikan format tanggal terdaftar
                $tanggal = $user->created_at ? date('d-m-Y H:i', strtotime($user->created_at)) : '-';

                fputcsv($file, [
                    $user->id, 
                    $user->nama_lengkap ?? '-', 
                    $user->email, 
                    $user->role, 
                    ucfirst($user->status_verifikasi ?? '-'), // Huruf awal kapital agar rapi
                    $tanggal
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export data komoditas dagang (Produk) ke file CSV
     */
    public function exportProduk()
    {
        if (auth()->user()->role !== 'Admin') { abort(403, 'Akses ditolak!'); }

        $filename = "AgriConnect_Data_Produk_" . date('Y-m-d_H-i-s') . ".csv";
        $produk = DB::table('produk')->select('id', 'nama_produk', 'harga', 'stok', 'petani_id', 'created_at')->get();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($produk) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // 📊 Merapikan Header dengan delimiter ';'
            fputcsv($file, ['ID Produk', 'Nama Komoditas', 'Harga Jual', 'Sisa Stok', 'ID Petani Pemilik', 'Tanggal Input'], ';');

            foreach ($produk as $item) {
                // ✨ Merapikan harga menjadi format rupiah (Contoh: Rp 50.000) dan tanggal input
                $harga_rapi = "Rp " . number_format($item->harga, 0, ',', '.');
                $stok_rapi = number_format($item->stok, 0, ',', '.') . " Kg";
                $tanggal = $item->created_at ? date('d-m-Y H:i', strtotime($item->created_at)) : '-';

                fputcsv($file, [
                    $item->id, 
                    $item->nama_produk, 
                    $harga_rapi, 
                    $stok_rapi, 
                    $item->petani_id, 
                    $tanggal
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export katalog lahan (Lahan) ke file CSV
     */
    public function exportLahan()
    {
        if (auth()->user()->role !== 'Admin') { abort(403, 'Akses ditolak!'); }

        $filename = "AgriConnect_Data_Lahan_" . date('Y-m-d_H-i-s') . ".csv";
        
        // 🛠️ Menyesuaikan dengan kolom yang ada di database terbaru Anda (termasuk koordinat/gmaps jika dibutuhkan)
        $lahan = DB::table('lahan')->select(
            'id', 
            'petani_id',
            'komoditas', 
            'luas_lahan', 
            'estimasi_panen',
            'alamat_lahan', 
            'status', 
            'created_at'
        )->get();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($lahan) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8 agar Excel rapi
            
            // Header kolom menggunakan pemisah ';'
            fputcsv($file, [
                'ID Lahan', 
                'ID Petani', 
                'Nama Komoditas', 
                'Luas Lahan', 
                'Estimasi Panen', 
                'Alamat Lahan', 
                'Status Verifikasi', 
                'Tanggal Registrasi'
            ], ';');

            foreach ($lahan as $row) {
                // 🛠️ PROTEKSI STRIP STRING: Karena tipe datanya VARCHAR, kita cek secara aman
                if (is_numeric($row->luas_lahan)) {
                    $luas_rapi = number_format((float)$row->luas_lahan, 0, ',', '.') . " m²";
                } else {
                    // Jika berisi tulisan 'dfghjk', keluarkan langsung apa adanya tanpa merusak response aplikasi
                    $luas_rapi = ($row->luas_lahan ?? '-') . " m²";
                }

                // Format tanggal estimasi panen dan tanggal registrasi sistem
                $panen_rapi = $row->estimasi_panen && $row->estimasi_panen != '0000-00-00' ? date('d-m-Y', strtotime($row->estimasi_panen)) : '-';
                $tanggal = $row->created_at ? date('d-m-Y H:i', strtotime($row->created_at)) : '-';

                // Menyelaraskan teks status (pending -> Pending, approved -> Approved)
                $status_rapi = $row->status ? ucfirst($row->status) : 'Pending';

                fputcsv($file, [
                    $row->id, 
                    $row->petani_id,
                    $row->komoditas ?? '-', 
                    $luas_rapi, 
                    $panen_rapi,
                    $row->alamat_lahan ?? '-', 
                    $status_rapi, 
                    $tanggal
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}