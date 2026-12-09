<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — AgriConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        
        body, body * {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        }
    </style>
</head>

<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 md:p-10 rounded-3xl shadow-xl border border-gray-100 w-full max-w-md">

        <div class="text-center mb-8">
            <img src="uploads/logo.png" alt="Logo AgriConnect" class="w-20 h-20 mx-auto mb-4 object-contain">
            <h1 class="text-3xl font-bold text-emerald-600 tracking-tight">AgriConnect</h1>
            <p class="text-gray-500 text-sm mt-2 font-medium">
                Mulai langkahmu di ekosistem pertanian digital.
            </p>
        </div>

        @if(session('sukses'))
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-700 p-4 rounded-xl mb-4 text-sm text-center font-medium">
                {{ session('sukses') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl mb-4 text-sm text-center font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="" method="POST" id="registerForm" onsubmit="return validasiRegister()" class="space-y-4">

           @csrf <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" required 
                       class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" placeholder="nama@email.com" required 
                       class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" id="password" placeholder="••••••••" required 
                       class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                <p id="error-password" class="text-red-500 text-xs mt-1 font-semibold hidden">⚠️ Password minimal 6 karakter!</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" id="konfirmasi_password" placeholder="••••••••" required 
                       class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                <p id="error-match" class="text-red-500 text-xs mt-1 font-semibold hidden">⚠️ Konfirmasi password tidak cocok!</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Daftar Sebagai <span class="text-red-500">*</span></label>
                <select name="role" required 
                        class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition bg-white duration-150">
                    <option value="" disabled selected>Pilih peran...</option>
                    <option value="Pembeli">Pembeli (Tengkulak / Umum)</option>
                    <option value="Petani">Petani (Produsen Lahan)</option>
                </select>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-emerald-600 text-white font-semibold py-3 rounded-xl hover:bg-emerald-700 shadow-md hover:shadow-lg transition duration-200">
                    Daftar Sekarang
                </button>
            </div>

        </form>

        <div class="text-center text-sm mt-6 text-gray-600 font-medium">
            Sudah punya akun? 
            <a href="{{ url('/login') }}" class="text-emerald-600 font-semibold hover:text-emerald-700 transition duration-150">
                Masuk di sini
            </a>
        </div>

    </div>

    <script>
        function validasiRegister() {
            const password = document.getElementById('password').value;
            const konfirmasi = document.getElementById('konfirmasi_password').value;
            let isValid = true;

            document.getElementById('error-password').classList.add('hidden');
            document.getElementById('error-match').classList.add('hidden');

            if (password.length < 6) {
                document.getElementById('error-password').classList.remove('hidden');
                isValid = false;
            }

            if (password !== konfirmasi) {
                document.getElementById('error-match').classList.remove('hidden');
                isValid = false;
            }

            return isValid;
        }
    </script>

</body>
</html>