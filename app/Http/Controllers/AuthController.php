<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    // ==========================================
    // FUNGSI REGISTER
    // ==========================================
    public function register_proses(Request $request)
    {
        // 1. Validasi Input form registrasi sesuai dengan name pada register.blade
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|string|email|max:255|unique:users,email',
            'password'     => 'required|string|min:6|confirmed',
            'role'         => 'required|in:Pembeli,Petani',
        ], [
            'email.unique' => '❌ Email sudah terdaftar!',
            'password.min' => '⚠️ Password minimal 6 karakter!',
        ]);

        // 2. Tentukan status verifikasi (Petani statusnya Menunggu, Pembeli langsung Terverifikasi)
        $status_verifikasi = ($request->role === 'Petani') ? 'Menunggu' : 'Disetujui';

        // 3. Masukkan data ke dalam database melalui Model User
        User::create([
            'name'              => $request->nama_lengkap,
            'nama_lengkap'      => $request->nama_lengkap, 
            'email'             => $request->email,
            'password'          => Hash::make($request->password), 
            'role'              => $request->role,
            'status_verifikasi' => $status_verifikasi,
        ]);

        // 4. Setelah berhasil, lempar kembali ke halaman login membawa pesan sukses
        return redirect('/login')->with('sukses', '✨ Pendaftaran berhasil! Silakan login.');
    }

    // ==========================================
    // FUNGSI LOGIN (SUDAH DIPERBAIKI 🛠️)
    // ==========================================
    public function login_proses(Request $request)
    {
        // 1. Validasi Input form login
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255',
        ]);

        $throttleKey = strtolower($request->email).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam '.$seconds.' detik.',
            ]);
        }

        // 2. Ambil data input email dan password saja
        $kredensial = $request->only('email', 'password');
        $remember = $request->has('remember');

        // 3. Coba lakukan login
        if (Auth::attempt($kredensial, $remember)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            // Cek role user yang login
            $role = Auth::user()->role;

            // 🔥 PERBAIKAN: Menggunakan redirect biasa tanpa 'intended' agar tidak terjebak di riwayat URL lama
            if ($role === 'Admin') {
                return redirect('/admin/dashboard');
            } 
            
            if ($role === 'Petani') {
                return redirect('/petani/dashboard');
            }

            if ($role === 'Pembeli') {
                // Silakan ubah ke rute pembeli jika nanti sudah membuat dashboard khusus pembeli
                return redirect('/pembeli/dashboard'); 
            }

            // Jika ada role lain yang tidak dikenal
            Auth::logout();
            return back()->withErrors([
                'email' => 'Peran akun Anda tidak mengenali sistem.',
            ]);
        }

        // Jika email atau password salah
        RateLimiter::hit($throttleKey, 60);
        return back()->withInput($request->only('email', 'remember'))->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ]);
    }

    // ==========================================
    // FUNGSI KELUAR SESI (LOGOUT 🚪)
    // ==========================================
    public function logout(Request $request)
    {
        // 1. Keluar dari sistem autentikasi Laravel
        Auth::logout();

        // 2. Hancurkan/hapus semua data session yang tersimpan di server agar aman
        $request->session()->invalidate();

        // 3. Buat ulang token CSRF baru untuk keamanan sesi berikutnya
        $request->session()->regenerateToken();

        // 4. Alihkan pengguna kembali ke halaman login dengan flash message sukses
        return redirect('/login')->with('sukses', '👋 Anda telah berhasil keluar dari sistem.');
    }
}