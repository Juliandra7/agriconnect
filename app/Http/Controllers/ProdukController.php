<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * 1. MENAMPILKAN DAFTAR PRODUK (KATALOG SAYA)
     */
    public function index()
    {
        abort_unless(Auth::user()->role === 'Petani', 403);
        $petani_id = Auth::id();

        // Mengambil semua data produk milik petani yang sedang login
        $produks = DB::table('produk')
            ->where('petani_id', $petani_id)
            ->orderBy('id', 'desc')
            ->get();

        return view('petani.produk.index', compact('produks'));
    }

    /**
     * 2. MENAMPILKAN HALAMAN FORM TAMBAH PRODUK
     */
    public function create()
    {
        abort_unless(Auth::user()->role === 'Petani', 403);
        return view('petani.produk.tambah');
    }

    /**
     * 3. MENYIMPAN DATA PRODUK BARU (PROSES FORM)
     */
    public function store(Request $request)
    {
        // Validasi Input Form (Membatasi tipe berkas & ukuran maksimal)
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string',
            'harga'       => 'required|numeric|min:1',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string',
            'foto_produk' => 'required|image|mimes:jpeg,png,jpg|max:2048', // maks 2MB
            'deskripsi'   => 'nullable|string',
        ], [
            // Kustomisasi notifikasi error ke dalam Bahasa Indonesia
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required'    => 'Kategori produk harus dipilih.',
            'harga.min'            => 'Harga produk harus lebih besar dari 0.',
            'stok.min'             => 'Stok produk tidak boleh bernilai minus.',
            'satuan.required'      => 'Satuan produk wajib dipilih.',
            'foto_produk.required' => 'Foto produk wajib diunggah.',
            'foto_produk.image'    => 'Berkas yang diunggah harus berupa gambar.',
            'foto_produk.mimes'    => 'Format gambar harus berupa jpeg, png, atau jpg.',
            'foto_produk.max'      => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        try {
            $foto_path = null;

            // Proses upload file ke disk public jika file dikirimkan
            if ($request->hasFile('foto_produk')) {
                $file = $request->file('foto_produk');
                // Otomatis disimpan ke folder: storage/app/public/uploads dengan nama acak yang aman
                $foto_path = $file->store('uploads', 'public');
            }

            // Memasukkan data ke tabel produk menggunakan Query Builder
            DB::table('produk')->insert([
                'petani_id'   => Auth::id(),
                'nama_produk' => trim($request->nama_produk),
                'kategori'    => $request->kategori,
                'harga'       => (int) $request->harga,
                'stok'        => (int) $request->stok,
                'satuan'      => $request->satuan,
                'foto_produk' => $foto_path,
                'deskripsi'   => trim($request->deskripsi),
            ]);

            // Alihkan ke halaman utama katalog dengan membawa session flash success
            return redirect('/produk-saya')->with('success', 'Produk berhasil ditambahkan ke katalog aktif!');

        } catch (\Exception $e) {
            // Jika terjadi error tak terduga, kembali ke halaman sebelumnya tanpa menghapus ketikan form lama
            report($e);
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem. Silakan coba kembali.');
        }
    }

    /**
     * MENAMPILKAN FORM EDIT PRODUK
     */
    public function edit($id)
    {
        $petani_id = Auth::id();

        // Cari data produk bersangkutan untuk di-edit
        $produk = DB::table('produk')
            ->where('id', $id)
            ->where('petani_id', $petani_id)
            ->first();

        if (!$produk) {
            return redirect('/produk-saya')->with('error', 'Produk tidak ditemukan atau Anda tidak memiliki akses!');
        }

        return view('petani.produk.edit', compact('produk'));
    }

    /**
     * MEMPROSES PERUBAHAN DATA PRODUK
     */
    public function update(Request $request, $id)
    {
        $petani_id = Auth::id();

        // 1. Ambil data lama untuk validasi hak akses dan pengelolaan berkas gambar
        $produk = DB::table('produk')
            ->where('id', $id)
            ->where('petani_id', $petani_id)
            ->first();

        if (!$produk) {
            return redirect('/produk-saya')->with('error', 'Produk tidak ditemukan atau Anda tidak memiliki akses!');
        }

        // 2. VALIDASI DATA MASUKAN
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string',
            'harga'       => 'required|numeric|min:1',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable karena opsional saat edit
            'deskripsi'   => 'nullable|string',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required'    => 'Kategori produk harus dipilih.',
            'harga.min'            => 'Harga produk harus lebih besar dari 0.',
            'stok.min'             => 'Stok produk tidak boleh bernilai minus.',
            'satuan.required'      => 'Satuan produk wajib dipilih.',
            'foto_produk.image'    => 'Berkas yang diunggah harus berupa gambar.',
            'foto_produk.mimes'    => 'Format gambar harus berupa jpeg, png, atau jpg.',
            'foto_produk.max'      => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        try {
            $foto_path = $produk->foto_produk; // Jalur foto bawaan (foto lama)

            // 3. PROSES PENGGANTIAN FOTO JIKA ADA FILE BARU YANG DIUNGGAH
            if ($request->hasFile('foto_produk')) {
                // Hapus berkas gambar lama dari penyimpanan storage fisik jika ada
                if (!empty($produk->foto_produk) && Storage::disk('public')->exists($produk->foto_produk)) {
                    Storage::disk('public')->delete($produk->foto_produk);
                }

                // Upload berkas gambar baru ke folder storage/app/public/uploads
                $file = $request->file('foto_produk');
                $foto_path = $file->store('uploads', 'public');
            }

            // 4. OPERASI UPDATE DATA MENGGUNAKAN QUERY BUILDER
            DB::table('produk')
                ->where('id', $id)
                ->where('petani_id', $petani_id)
                ->update([
                    'nama_produk' => trim($request->nama_produk),
                    'kategori'    => $request->kategori,
                    'harga'       => (int) $request->harga,
                    'stok'        => (int) $request->stok,
                    'satuan'      => $request->satuan,
                    'foto_produk' => $foto_path,
                    'deskripsi'   => trim($request->deskripsi),
                ]);

            return redirect('/produk-saya')->with('success', '✨ Data produk berhasil diperbarui!');

        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem. Silakan coba kembali.');
        }
    }

    /**
     * 4. MENGHAPUS PRODUK SEKALIGUS BERKAS GAMBARNYA
     */
    public function destroy($id)
    {
        $petani_id = Auth::id();

        // Cari data produk bersangkutan untuk validasi kepemilikan & mengambil nama file foto
        $produk = DB::table('produk')
            ->where('id', $id)
            ->where('petani_id', $petani_id)
            ->first();

        if (!$produk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan atau Anda tidak memiliki akses!');
        }

        // Hapus file foto produk secara fisik jika filenya terdeteksi ada di directory storage
        if (!empty($produk->foto_produk) && Storage::disk('public')->exists($produk->foto_produk)) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        // Hapus data dari tabel database
        $deleted = DB::table('produk')->where('id', $id)->delete();

        if ($deleted) {
            return redirect()->back()->with('success', 'Produk berhasil dihapus secara permanen!');
        }

        return redirect()->back()->with('error', 'Gagal menghapus produk! Silakan coba beberapa saat lagi.');
    }
}