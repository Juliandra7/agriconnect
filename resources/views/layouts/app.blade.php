<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AgriConnect</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        
        #sidebar-container, #sidebar-container * {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        }
        /* Menyembunyikan scrollbar bawaan agar sidebar tetap terlihat bersih */
        .scrollbar-none::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-none {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    @php
        // 🛠️ PERBAIKAN: Membuat URL dashboard & activeCheck dinamis sesuai rute baru Pembeli
        $dashboardUrl = url('/petani/dashboard');
        $activeCheck = 'petani/dashboard'; // Default check untuk petani
        
        if (Auth::user()->role === 'Admin') {
            $dashboardUrl = url('/admin/dashboard');
            $activeCheck = 'admin/dashboard';
        } elseif (Auth::user()->role === 'Pembeli') {
            // SEKARANG BERHASIL DIARAHKAN KE RUTE PEMBELI 🛠️
            $dashboardUrl = url('/pembeli/dashboard'); 
            $activeCheck = 'pembeli/dashboard';
        }
    @endphp

    <div class="flex h-screen overflow-hidden">
        
        <aside id="sidebar"
               class="fixed md:sticky top-0 left-0 h-screen w-64 bg-white border-r border-slate-100 shadow-sm z-50
                      transform -translate-x-full md:translate-x-0
                      transition-all duration-300 ease-in-out flex flex-col shrink-0">

            <div id="sidebar-container" class="flex flex-col h-full w-full">

                <div class="h-16 px-6 flex items-center border-b border-slate-50 shrink-0">
                    <a href="{{ $dashboardUrl }}" class="flex items-center gap-3 group">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center border border-emerald-100 group-hover:bg-emerald-100/60 transition duration-200">
                            <img src="{{ asset('uploads/logo.png') }}" class="w-5 h-5 object-contain" alt="Logo">
                        </div>
                        <span class="text-base font-bold text-slate-800 tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                            AgriConnect
                        </span>
                    </a>
                </div>

                <div class="flex-1 flex flex-col min-h-0 overflow-y-auto scrollbar-none">

                    <div class="px-6 py-5 border-b border-slate-50 shrink-0">
                        <div class="flex items-center gap-4">
                            <div class="relative flex-shrink-0">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-white flex items-center justify-center font-bold text-base shadow-md shadow-emerald-500/20">
                                    {{ strtoupper(substr(Auth::user()->nama_lengkap ?? Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-emerald-400 ring-2 ring-white"></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="font-bold text-sm text-slate-800 truncate leading-snug">
                                    {{ Auth::user()->nama_lengkap ?? Auth::user()->name }}
                                </div>
                                <div class="flex items-center gap-1.5 mt-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                        {{ Auth::user()->role }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <nav class="px-3 py-4 space-y-6">

                        <div class="space-y-1">
                            <div class="text-[10px] font-bold text-slate-400 uppercase px-3 tracking-widest opacity-80 mb-2">
                                Menu Utama
                            </div>
                            
                            <a href="{{ $dashboardUrl }}"
                               class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                               {{ Request::is($activeCheck) || Request::is('dashboard') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                               <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 transition duration-200 {{ Request::is($activeCheck) || Request::is('dashboard') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                                    </svg>
                                    <span>Dashboard</span>
                               </div>
                               @if(Request::is($activeCheck) || Request::is('dashboard'))
                                   <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                               @endif
                            </a>
                        </div>

                        @if (Auth::user()->role === 'Petani')
                            <div class="space-y-1">
                                <div class="text-[10px] font-bold text-slate-400 uppercase px-3 tracking-widest opacity-80 mb-2">
                                    Siklus Pre-Panen
                                </div>
                                <a href="{{ url('/lahan-saya') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('lahan-saya*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('lahan-saya*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                        </svg>
                                        <span>Lahan Saya</span>
                                    </div>
                                </a>
                                <a href="{{ url('/peminat-lahan') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('peminat-lahan*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('peminat-lahan*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        <span>Peminat Lahan</span>
                                    </div>
                                </a>
                            </div>

                            <div class="space-y-1">
                                <div class="text-[10px] font-bold text-slate-400 uppercase px-3 tracking-widest opacity-80 mb-2">
                                    Siklus Pasca-Panen
                                </div>
                                <a href="{{ url('/produk-saya') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('produk-saya*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('produk-saya*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 12m8 4v10M4 12v10l8 4" />
                                        </svg>
                                        <span>Produk Saya</span>
                                    </div>
                                </a>
                                <a href="{{ url('/pesanan-masuk') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('pesanan-masuk*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('pesanan-masuk*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                        <span>Pesanan Masuk</span>
                                    </div>
                                </a>
                            </div>

                        @elseif (Auth::user()->role === 'Pembeli')
                            <div class="space-y-1">
                                <div class="text-[10px] font-bold text-slate-400 uppercase px-3 tracking-widest opacity-80 mb-2">
                                    Lahan Pre-Panen
                                </div>
                                <a href="{{ route('pembeli.cari-lahan') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('pembeli/cari-lahan*') || Request::is('cari-lahan*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('pembeli/cari-lahan*') || Request::is('cari-lahan*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        <span>Cari Lahan</span>
                                    </div>
                                </a>
                                <a href="{{ route('pembeli.status-minat') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('pembeli/status-minat*') || Request::is('status-minat*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('pembeli/status-minat*') || Request::is('status-minat*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Status Minat</span>
                                    </div>
                                    @if(Request::is('pembeli/status-minat*') || Request::is('status-minat*'))
                                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                                    @endif
                                </a>
                            </div>

                            <div class="space-y-1">
                                <div class="text-[10px] font-bold text-slate-400 uppercase px-3 tracking-widest opacity-80 mb-2">
                                    Pasar Mandiri
                                </div>
                                <a href="{{ url('/belanja') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('belanja*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('belanja*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                        <span>Belanja Produk</span>
                                    </div>
                                </a>
                                {{-- 🛠️ PASAR MANDIRI - KERANJANG DIOPTIMALKAN AKTIF SECARA DINAMIS --}}
                                <a href="{{ url('pembeli/keranjang') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('keranjang*') || Request::is('pembeli/keranjang*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('keranjang*') || Request::is('pembeli/keranjang*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 110 4 2 2 0 010-4z" />
                                        </svg>
                                        <span>Keranjang</span>
                                    </div>
                                    @if(Request::is('keranjang*') || Request::is('pembeli/keranjang*'))
                                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                                    @endif
                                </a>
                                {{-- 🛠️ PASAR MANDIRI - PESANAN SAYA DIOPTIMALKAN AKTIF SECARA DINAMIS --}}
                                <a href="{{ url('/riwayat-pesanan') }}"
                                   class="group flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition-all duration-200
                                   {{ Request::is('riwayat-pesanan*') || Request::is('pembeli/riwayat-pesanan*') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 transition duration-200 {{ Request::is('riwayat-pesanan*') || Request::is('pembeli/riwayat-pesanan*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Pesanan Saya</span>
                                    </div>
                                    @if(Request::is('riwayat-pesanan*') || Request::is('pembeli/riwayat-pesanan*'))
                                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                                    @endif
                                </a>
                            </div>

                        @elseif (Auth::user()->role === 'Admin')
                            <div class="space-y-1">
                                <div class="text-[10px] font-bold text-slate-400 uppercase px-3 tracking-widest opacity-80 mb-2">
                                    Gerbang Kontrol
                                </div>
                                <a href="{{ route('admin.verifikasi.index') }}" 
                                class="flex items-center justify-between px-4 py-3 rounded-xl transition duration-150 text-sm font-medium 
                                {{ request()->routeIs('admin.verifikasi.*') ? 'bg-slate-900 text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 {{ request()->routeIs('admin.verifikasi.*') ? 'text-emerald-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                        <span>Verifikasi Petani</span>
                                    </div>
                                    @if(isset($total_petani_pending) && $total_petani_pending > 0)
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    @endif
                                </a>
                               <a href="{{ route('admin.verifikasi-lahan.index') }}" 
                                class="flex items-center justify-between px-4 py-3 rounded-xl transition duration-150 text-sm font-medium 
                                {{ request()->routeIs('admin.verifikasi-lahan.*') ? 'bg-slate-900 text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 {{ request()->routeIs('admin.verifikasi-lahan.*') ? 'text-emerald-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-5 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                        </svg>
                                        <span>Verifikasi Lahan</span>
                                    </div>
                                </a>
                                <a href="{{ route('admin.statistik') }}" 
                                class="flex items-center justify-between px-4 py-3 rounded-xl transition duration-150 text-sm font-medium 
                                {{ request()->routeIs('admin.statistik') ? 'bg-slate-900 text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 {{ request()->routeIs('admin.statistik') ? 'text-emerald-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                        <span>Statistik</span>
                                    </div>
                                </a>
                            </div>
                        @endif

                    </nav>
                </div>

            <div class="p-4 border-t border-slate-50 bg-white shrink-0">
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                    @csrf
                    <button type="submit" class="group flex items-center justify-center gap-2 w-full py-2.5 border border-slate-200 text-slate-600 text-xs font-bold rounded-xl hover:bg-rose-50 hover:text-rose-600 hover:border-rose-100 active:bg-rose-100/60 transition duration-200 shadow-sm cursor-pointer">
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-500 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar Sesi</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 h-screen overflow-y-auto p-6 bg-slate-50">
            @yield('content')
        </main>

    </div>

</body>
</html>