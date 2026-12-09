<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Menunggu Verifikasi — AgriConnect</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body, body * { font-family: 'Plus Jakarta Sans', sans-serif !important; }
    </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 md:p-10 rounded-3xl shadow-xl border border-slate-100 w-full max-w-md text-center">
        
        <div class="w-20 h-20 rounded-full bg-amber-50 flex items-center justify-center border border-amber-100 mx-auto mb-6 animate-pulse">
            <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Akun Anda Sedang Ditinjau</h1>
        
        <p class="text-slate-500 text-sm mt-3 leading-relaxed">
            Halo, <span class="font-bold text-slate-700">{{ $user->nama_lengkap }}</span>. Terima kasih telah mendaftar sebagai Petani di AgriConnect. 
        </p>
        
        <div class="bg-amber-50 border border-amber-100 text-amber-700 p-4 rounded-2xl my-5 text-xs font-medium leading-relaxed">
            ⏳ Tim Admin kami sedang melakukan verifikasi data pendaftaran Anda guna menjaga keamanan ekosistem perdagangan. Proses ini biasanya memakan waktu maksimal 1x24 jam.
        </div>

        <p class="text-slate-400 text-xs mb-6">
            Silakan segarkan (refresh) halaman ini secara berkala untuk melihat perubahan status akun Anda.
        </p>

        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-slate-900 text-white font-bold py-3 rounded-xl hover:bg-slate-800 transition duration-200 text-xs shadow-sm cursor-pointer">
                Keluar / Log Out
            </button>
        </form>
    </div>

</body>
</html>