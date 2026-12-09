<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — AgriConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        
        body, body * {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        }
    </style>
</head>

<body class="bg-slate-50 flex items-center justify-center min-h-screen px-4">

<?php if(isset($_GET['expired'])): ?>
<script>
window.onload = function() {
    Swal.fire({
        icon: 'warning',
        title: 'Session Habis',
        text: 'Silakan login kembali.',
        confirmButtonColor: '#059669' // Sesuai warna Emerald-600 utama
    });
}
</script>
<?php endif; ?>

<div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-10">

    <div class="text-center mb-8">
        <img src="uploads/logo.png" alt="Logo AgriConnect" class="w-20 h-20 mx-auto mb-4 object-contain">
        <h1 class="text-3xl font-bold text-emerald-600 tracking-tight">AgriConnect</h1>
        <p class="text-gray-500 text-sm mt-2 font-medium">Masuk ke akun Anda</p>
    </div>

    @if(session('sukses'))
        <div class="mb-6 p-3 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm text-center font-medium">
            {{ session('sukses') }}
        </div>
    @endif

   <form action="{{ url('/login') }}" method="POST" class="space-y-5">
    @csrf @if($errors->has('email'))
        <div class="p-3 bg-red-100 border border-red-400 text-red-700 rounded-xl text-sm font-semibold">
            {{ $errors->first('email') }}
        </div>
    @endif

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
        <input 
            type="email" 
            name="email" 
            required 
            /* 2. Menggunakan old('email') agar jika login gagal, email yang diketik tidak hilang */
            value="{{ old('email') }}"
            placeholder="nama@email.com"
            class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
        <input 
            type="password" 
            name="password" 
            required 
            placeholder="••••••••"
            class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
    </div>

    <div class="pt-1">
        <label class="flex items-center text-sm font-medium text-gray-700 cursor-pointer select-none">
            <input 
                type="checkbox" 
                name="remember" 
                class="w-4 h-4 mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer" 
                /* 3. Menyesuaikan status 'Ingat Saya' versi Laravel */
                {{ old('remember') ? 'checked' : '' }}>
            Ingat Saya
        </label>
    </div>

    <div class="pt-2">
        <button type="submit" class="w-full bg-emerald-600 text-white font-semibold py-3 rounded-xl hover:bg-emerald-700 shadow-md hover:shadow-lg transition duration-200">
            Masuk
        </button>
    </div>
</form>

    <div class="text-center text-sm mt-6 text-gray-600 font-medium">
        Belum punya akun? <a href="{{ url('/register') }}" class="text-emerald-600 font-semibold hover:text-emerald-700 transition duration-150">Daftar sekarang</a>
    </div>

</div>

</body>
</html>