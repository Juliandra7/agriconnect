@extends('layouts.app') {{-- Sesuaikan dengan nama layout sidebar Anda, contoh: app --}}

@section('content')
<div class="space-y-6">

    <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-emerald-900 rounded-3xl p-6 md:p-8 shadow-md border border-emerald-800/20 relative overflow-hidden flex flex-col md:flex-row md:items-center md:justify-between min-h-[160px] gap-6">
        <div class="relative z-10 max-w-xl">
            <span class="inline-block bg-emerald-700/30 backdrop-blur-md px-3 py-1 rounded-full text-xs font-semibold tracking-wider text-emerald-200 border border-emerald-600/30">
                {{ Auth::user()->role }} Panel
            </span>
            <h2 class="text-2xl md:text-3xl font-bold mt-3 tracking-tight text-white">
                Selamat Datang kembali, <span class="text-emerald-300">{{ Auth::user()->nama_lengkap ?? Auth::user()->name }}</span>!
            </h2>
            <p class="text-emerald-100/90 text-sm mt-1.5 font-medium">Temukan komoditas tani terbaik langsung dari lahan petani lokal pilihan Anda.</p>
        </div>

        <div class="absolute right-0 bottom-0 top-0 w-full md:w-1/2 h-full pointer-events-none select-none opacity-40 md:opacity-100" 
             style="mask-image: linear-gradient(to right, transparent 0%, black 60%); -webkit-mask-image: linear-gradient(to right, transparent 0%, black 60%);">
            <img src="{{ asset('uploads/pembeli.png') }}" class="w-full h-full object-cover object-right" alt="Foto Belanja">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-emerald-50 via-emerald-50/30 to-white rounded-2xl p-6 border border-emerald-100 shadow-sm flex items-center justify-between hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition duration-300">
            <div class="space-y-1">
                <p class="text-xs font-bold text-emerald-700/70 uppercase tracking-wider">Pesanan Saya</p>
                <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ $stat1 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-md shadow-emerald-600/20 border border-emerald-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 via-emerald-50/30 to-white rounded-2xl p-6 border border-emerald-100 shadow-sm flex items-center justify-between hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition duration-300">
            <div class="space-y-1">
                <p class="text-xs font-bold text-emerald-700/70 uppercase tracking-wider">Isi Keranjang</p>
                <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ $stat2 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-md shadow-amber-500/20 border border-amber-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 via-emerald-50/30 to-white rounded-2xl p-6 border border-emerald-100 shadow-sm flex items-center justify-between hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition duration-300">
            <div class="space-y-1">
                <p class="text-xs font-bold text-emerald-700/70 uppercase tracking-wider">Minat Lahan</p>
                <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ $stat3 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-sky-500 text-white flex items-center justify-center shadow-md shadow-sky-500/20 border border-sky-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503-3.498l4.875-2.437c.381-.19.822.088.822.513v9.42c0 .223-.121.428-.314.534l-4.875 2.437a1.008 1.008 0 01-.822 0l-5.625-2.812a1.008 1.008 0 00-.822 0L3.566 15.03A.5.5 0 013 14.54V5.12c0-.223.121-.428.314-.534l4.875-2.437a1.008 1.008 0 01.822 0l5.625 2.812a1.008 1.008 0 00.822 0z" />
                </svg>
            </div>
        </div>
    </div>

</div>
@endsection