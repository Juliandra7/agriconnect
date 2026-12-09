<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Menampilkan halaman percakapan chat utama
     */
    public function index(Request $request)
    {
        $user_id = Auth::id();
        
        // Mengakomodasi parameter 'id' atau 'tujuan' dari warisan native
        $lawan_id = (int) ($request->get('id') ?? $request->get('tujuan') ?? 0);

        // Validasi identitas lawan chat
        if ($lawan_id === 0 || $lawan_id === $user_id) {
            return redirect()->route('pesan.index')->with('error', 'Obrolan tidak valid.');
        }

        // Ambil info detail profil mitra obrolan
        $info_lawan = DB::table('users')
            ->where('id', $lawan_id)
            ->select('nama_lengkap', 'role')
            ->first();

        if (!$info_lawan) {
            return redirect()->route('pesan.index')->with('error', 'Pengguna tidak ditemukan.');
        }

        // Tandai semua pesan masuk dari lawan chat ini sebagai telah dibaca
        DB::table('chat_messages')
            ->where('pengirim_id', $lawan_id)
            ->where('penerima_id', $user_id)
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        // Ambil riwayat percakapan kedua belah pihak secara berurutan
        $chat_rows = DB::table('chat_messages')
            ->where(function($query) use ($user_id, $lawan_id) {
                $query->where('pengirim_id', $user_id)->where('penerima_id', $lawan_id);
            })
            ->orWhere(function($query) use ($user_id, $lawan_id) {
                $query->where('pengirim_id', $lawan_id)->where('penerima_id', $user_id);
            })
            ->orderBy('id', 'asc')
            ->get();

        // Cari tahu ID pesan terakhir untuk landasan live polling awal di JavaScript
        $last_message_id = $chat_rows->max('id') ?? 0;

        return view('chat.index', compact('user_id', 'lawan_id', 'info_lawan', 'chat_rows', 'last_message_id'));
    }

    /**
     * API Endpoint: Mengambil pesan-pesan baru (Live Polling background)
     */
    public function fetchMessages(Request $request)
    {
        $user_id = Auth::id();
        $lawan_id = (int) $request->get('id');
        $since_id = (int) $request->get('since_id', 0);
        $request->merge(['id' => $lawan_id, 'since_id' => $since_id]);

        if ($lawan_id <= 0 || $lawan_id === $user_id) {
            return response()->json(['messages' => []], 422);
        }

        // Otomatis tandai pesan baru yang masuk sebagai dibaca saat ditarik oleh client
        DB::table('chat_messages')
            ->where('pengirim_id', $lawan_id)
            ->where('penerima_id', $user_id)
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        // Cari hanya pesan yang ID-nya lebih besar dari posisi chat terakhir pada browser pembeli
        $messages = DB::table('chat_messages')
            ->where('id', '>', $since_id)
            ->where(function ($query) use ($user_id, $lawan_id) {
                $query->where(function ($query) use ($user_id, $lawan_id) {
                    $query->where('pengirim_id', $user_id)->where('penerima_id', $lawan_id);
                })->orWhere(function ($query) use ($user_id, $lawan_id) {
                    $query->where('pengirim_id', $lawan_id)->where('penerima_id', $user_id);
                });
            })
            ->orderBy('id', 'asc')
            ->get();

        return response()->json(['messages' => $messages]);
    }

    /**
     * API Endpoint: Menyimpan kiriman pesan baru via AJAX
     */
    public function sendMessage(Request $request)
    {
        // Validasi data request yang masuk
        $request->validate([
            'id' => 'required|integer',
            'pesan' => 'required|string|max:5000'
        ]);

        $pengirim_id = Auth::id();
        $penerima_id = (int) $request->input('id');
        $pesan_teks = trim($request->input('pesan'));
        if ($penerima_id <= 0 || $penerima_id === $pengirim_id || !DB::table('users')->where('id', $penerima_id)->exists()) {
            return response()->json(['error' => 'Penerima pesan tidak valid.'], 422);
        }

        if (empty($pesan_teks)) {
            return response()->json(['error' => 'Pesan tidak boleh kosong.'], 400);
        }

        // 🛠️ PERBAIKAN: Menghapus 'updated_at' karena kolomnya tidak ada di database native Anda
        $messageId = DB::table('chat_messages')->insertGetId([
            'pengirim_id' => $pengirim_id,
            'penerima_id' => $penerima_id,
            'pesan'       => $pesan_teks,
            'is_read'     => 0,
            'created_at'  => now() // Cukup gunakan created_at saja
        ]);

        $newMessage = DB::table('chat_messages')->where('id', $messageId)->first();

        return response()->json([
            'success' => true,
            'message' => $newMessage
        ]);
    }
}