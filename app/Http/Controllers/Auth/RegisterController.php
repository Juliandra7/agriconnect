<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // Menampilkan halaman form pendaftaran
    public function showRegistrationForm()
    {
        // Jika sudah login, langsung lempar ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view('auth.register'); // mengarah ke resources/views/auth/register.blade.php
    }

    // Memproses data input dari form pendaftaran
    public function register(Request $request)
    {
        // 1. Validasi Input (Otomatis melempar error jika tidak sesuai)
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|string|email|max:255|unique:users,email',
            'password'     => 'required|string|min:6|confirmed', // 'confirmed' otomatis mencari input bernama password_confirmation
            'role'         => 'required|in:Pembeli,Petani,pembeli,petani', // Menampung toleransi huruf kecil dari form
        ], [
            'email.unique'       => '❌ Email sudah terdaftar!',
            'password.min'       => '⚠️ Password minimal 6 karakter!',
            'password.confirmed' => '⚠️ Konfirmasi password tidak cocok!',
        ]);

        // 2. Tentukan status verifikasi berdasarkan role (Dibuat lowercase agar anti-gagal)
        // Pastikan kata 'Menunggu' dan 'Terverifikasi' sama persis dengan yang ada di database Anda
        $status_verifikasi = (strtolower($request->role) === 'petani') ? 'Menunggu' : 'Disetujui';

        // 3. Simpan data user ke database menggunakan Eloquent Model
        User::create([
            'name'              => $request->nama_lengkap,
            'nama_lengkap'      => $request->nama_lengkap, 
            'email'             => $request->email,
            'password'          => Hash::make($request->password), // Enkripsi se-aman standar bcrypt laravel
            'role'              => $request->role,
            'status_verifikasi' => $status_verifikasi,
        ]);

        // 4. Redirect ke halaman login dengan mengirim flash message sukses
        return redirect('/login')->with('sukses', '✨ Pendaftaran berhasil! Silakan login.');
    }
}