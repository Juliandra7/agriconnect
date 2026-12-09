<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeminatLahanController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === 'Petani', 403);
        $petani_id = Auth::id();

        // Mengambil data peminat menggunakan Query Builder / Eloquent yang sesuai struktur database
        $peminats = DB::table('pengajuan_minat as p')
            ->join('lahan as l', 'p.lahan_id', '=', 'l.id')
            ->join('users as u', 'p.pembeli_id', '=', 'u.id')
            ->select(
                'p.id as id_pengajuan', 'p.pesan', 'p.status as status_pengajuan', 'p.created_at', 'p.pembeli_id',
                'l.komoditas', 'l.luas_lahan', 
                'u.nama_lengkap as nama_pembeli', 'u.email as email_pembeli'
            )
            ->where('l.petani_id', $petani_id)
            ->orderBy('p.created_at', 'desc')
            ->get();

        return view('petani.peminat.index', compact('peminats'));
    }

    public function updateStatus(Request $request)
    {
        abort_unless(Auth::user()->role === 'Petani', 403);
        $request->validate([
            'id_pengajuan' => 'required|integer',
            'status_baru' => 'required|in:Menunggu,Dipilih,Dikonfirmasi,Ditolak',
        ]);
        $petani_id = Auth::id();
        $id_pengajuan = $request->id_pengajuan;
        $status_baru = $request->status_baru;

        // Proteksi keamanan: Validasi kepemilikan lahan sebelum update
        $cekKepemilikan = DB::table('pengajuan_minat as p')
            ->join('lahan as l', 'p.lahan_id', '=', 'l.id')
            ->where('p.id', $id_pengajuan)
            ->where('l.petani_id', $petani_id)
            ->exists();

        if ($cekKepemilikan) {
            DB::table('pengajuan_minat')
                ->where('id', $id_pengajuan)
                ->update(['status' => $status_baru]);

            return redirect()->back()->with('success', 'Status peminat berhasil diperbarui menjadi: <span class="font-bold underline text-emerald-700">' . e($status_baru) . '</span>');
        }

        return redirect()->back()->with('error', 'Akses ditolak atau pengajuan tidak valid.');
    }
}