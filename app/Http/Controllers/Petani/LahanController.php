<?php

namespace App\Http\Controllers\Petani;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB; // Menggunakan DB Query Builder

class LahanController extends Controller
{
    /**
     * Tampilkan List Lahan milik Petani yang sedang login
     */
    public function index()
    {
        abort_if(Auth::user()->role !== 'Petani', 403, 'Akses ditolak! Anda bukan Petani.');

        $lahans = DB::table('lahan')
                    ->where('petani_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('petani.lahan.index', compact('lahans'));
    }

    /**
     * Menampilkan Form Tambah Lahan
     */
    public function create()
    {
        abort_if(Auth::user()->role !== 'Petani', 403, 'Akses ditolak! Anda bukan Petani.');
        
        return view('petani.lahan.create');
    }

    /**
     * Memproses Penyimpanan Data Lahan Baru
     */
    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'Petani', 403, 'Akses ditolak! Anda bukan Petani.');

        // 1. VALIDASI DATA
        $request->validate([
            'komoditas'      => 'required|string|max:50', // Disesuaikan dengan varchar(50) di SQL
            'luas_lahan'     => 'required|string|max:50',  // Disesuaikan dengan varchar(50) di SQL
            'estimasi_panen' => 'required|date',
            'harga_min'      => 'required|numeric|min:0',
            'harga_max'      => 'required|numeric|gte:harga_min',
            'alamat_lahan'   => 'required|string',
            'link_gmaps'     => 'required|url|max:255',   // Disesuaikan dengan varchar(255) di SQL
            'foto_lahan'     => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi'      => 'nullable|string',
        ], [
            'harga_max.gte'    => 'Batas harga maksimum tidak boleh lebih rendah dari nominal harga minimum.',
            'foto_lahan.max'   => 'Ukuran berkas terlalu besar! Batas maksimal dokumen adalah 2 MB.',
            'foto_lahan.mimes' => 'Format ekstensi ditolak! Pastikan foto berupa JPG, JPEG, atau PNG.',
        ]);

        // 2. PROSES UPLOAD FOTO
        $foto_lahan = null;
        if ($request->hasFile('foto_lahan')) {
            $file = $request->file('foto_lahan');
            $nama_file_baru = time() . '_' . Auth::id() . '.' . $file->getClientOriginalExtension();
            
            // Pindahkan langsung ke folder public/uploads agar gampang diakses
            $file->move(public_path('uploads'), $nama_file_baru);
            $foto_lahan = $nama_file_baru;
        }

        // 3. SKEMA CHECKBOX BISA NEGO
        $bisa_nego = $request->has('bisa_nego') ? 1 : 0;

        // 4. INSERT DATA (Disesuaikan dengan kolom database Anda)
        DB::table('lahan')->insert([
            'petani_id'       => Auth::id(),
            'komoditas'       => $request->input('komoditas'),
            'luas_lahan'      => $request->input('luas_lahan'),
            'estimasi_panen'  => $request->input('estimasi_panen'),
            'harga_min'       => $request->input('harga_min'),
            'harga_max'       => $request->input('harga_max'),
            'bisa_nego'       => $bisa_nego,
            'alamat_lahan'    => $request->input('alamat_lahan'),
            'link_gmaps'      => $request->input('link_gmaps'),
            'deskripsi'       => $request->input('deskripsi'),
            'foto_lahan'      => $foto_lahan,
            'status'          => 'pending', 
            'status_listing'  => 'Buka',    
            'created_at'      => now(), // Hanya created_at yang diisi karena updated_at tidak ada di SQL Anda
        ]);

        return redirect('/lahan-saya')->with('success', 'Pengajuan Lahan Berhasil Terkirim! Mohon tunggu verifikasi oleh administrator.');
    }

    /**
     * Menampilkan Form Edit Lahan
     */
    public function edit($id)
    {
        abort_if(Auth::user()->role !== 'Petani', 403, 'Akses ditolak! Anda bukan Petani.');

        // Ambil data lahan yang sesuai dengan ID dan milik petani yang login
        $lahan = DB::table('lahan')
                    ->where('id', $id)
                    ->where('petani_id', Auth::id())
                    ->first();

        if (!$lahan) {
            return redirect('/lahan-saya')->with('error', 'Data lahan tidak ditemukan atau Anda tidak memiliki hak akses!');
        }

        return view('petani.lahan.edit', compact('lahan'));
    }

    /**
     * Memproses Perubahan Data Lahan
     */
    public function update(Request $request, $id)
    {
        abort_if(Auth::user()->role !== 'Petani', 403, 'Akses ditolak! Anda bukan Petani.');

        // 1. Ambil data lama untuk pengecekan kepemilikan data & foto lama
        $lahan = DB::table('lahan')
                    ->where('id', $id)
                    ->where('petani_id', Auth::id())
                    ->first();

        if (!$lahan) {
            return redirect('/lahan-saya')->with('error', 'Data lahan tidak ditemukan atau Anda tidak memiliki hak akses!');
        }

        // 2. VALIDASI DATA MASUKAN
        $request->validate([
            'komoditas'      => 'required|string|max:50',
            'luas_lahan'     => 'required|string|max:50',
            'estimasi_panen' => 'required|date',
            'harga_min'      => 'required|numeric|min:0',
            'harga_max'      => 'required|numeric|gte:harga_min',
            'alamat_lahan'   => 'required|string',
            'link_gmaps'     => 'required|url|max:255',
            'foto_lahan'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable karena opsional saat edit
            'deskripsi'      => 'nullable|string',
        ], [
            'harga_max.gte'    => 'Batas harga maksimum tidak boleh lebih rendah dari nominal harga minimum.',
            'foto_lahan.max'   => 'Ukuran berkas terlalu besar! Batas maksimal dokumen adalah 2 MB.',
            'foto_lahan.mimes' => 'Format ekstensi ditolak! Pastikan foto berupa JPG, JPEG, atau PNG.',
        ]);

        $foto_lahan = $lahan->foto_lahan; // Default menggunakan foto lama

        // 3. PROSES DATA FOTO JIKA ADA PERUBAHAN
        if ($request->hasFile('foto_lahan')) {
            // Hapus foto lama dari folder public/uploads jika berkas fisiknya ada
            $pathFotoLama = public_path('uploads/' . $lahan->foto_lahan);
            if ($lahan->foto_lahan && File::exists($pathFotoLama)) {
                File::delete($pathFotoLama);
            }

            // Upload foto baru
            $file = $request->file('foto_lahan');
            $nama_file_baru = time() . '_edit_' . Auth::id() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $nama_file_baru);
            $foto_lahan = $nama_file_baru;
        }

        $bisa_nego = $request->has('bisa_nego') ? 1 : 0;

        // 4. OPERASI UPDATE DATA KE DATABASE
        DB::table('lahan')
            ->where('id', $id)
            ->where('petani_id', Auth::id())
            ->update([
                'komoditas'      => $request->input('komoditas'),
                'luas_lahan'     => $request->input('luas_lahan'),
                'estimasi_panen' => $request->input('estimasi_panen'),
                'harga_min'      => $request->input('harga_min'),
                'harga_max'      => $request->input('harga_max'),
                'bisa_nego'      => $bisa_nego,
                'alamat_lahan'   => $request->input('alamat_lahan'),
                'link_gmaps'     => $request->input('link_gmaps'),
                'deskripsi'      => $request->input('deskripsi'),
                'foto_lahan'     => $foto_lahan,
            ]);

        return redirect()->back()->with('success', '✨ Perubahan data lahan berhasil disimpan!');
    }

    /**
     * Mengubah Status Listing (Buka / Tutup)
     */
    public function toggleStatus(Request $request, $id)
    {
        abort_if(Auth::user()->role !== 'Petani', 403, 'Akses ditolak! Anda bukan Petani.');
        $request->validate([
            'status' => 'required|in:Buka,Tutup',
        ]);

        $lahan = DB::table('lahan')->where('id', $id)->where('petani_id', Auth::id())->first();
        
        if (!$lahan) {
            abort(404, 'Lahan tidak ditemukan.');
        }

        $statusBaru = $request->input('status');

        DB::table('lahan')->where('id', $id)->update([
            'status_listing' => $statusBaru
        ]);

        if ($statusBaru === 'Tutup') {
            return redirect()->back()->with('info', 'Status listing lahan telah ditutup.');
        }

        return redirect()->back()->with('success', 'Status lahan berhasil dibuka kembali untuk publik!');
    }

    /**
     * Hapus Lahan & Berkas Foto Terkait
     */
    public function destroy($id)
    {
        abort_if(Auth::user()->role !== 'Petani', 403, 'Akses ditolak! Anda bukan Petani.');

        $lahan = DB::table('lahan')->where('id', $id)->where('petani_id', Auth::id())->first();

        if (!$lahan) {
            abort(404, 'Lahan tidak ditemukan.');
        }

        $pathFoto = public_path('uploads/' . $lahan->foto_lahan);
        if ($lahan->foto_lahan && File::exists($pathFoto)) {
            File::delete($pathFoto);
        }

        DB::table('lahan')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Lahan berhasil dihapus secara permanen!');
    }
}