@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    
    #pasar-panen-scope, #pasar-panen-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>

<main id="pasar-panen-scope" class="flex-1 flex flex-col h-full overflow-hidden bg-[#f8fafc] pt-10 md:pt-0">
    {{-- Header Mobile --}}
    <header class="md:hidden bg-white border-b border-slate-100 p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold tracking-tight text-emerald-600 flex items-center gap-2">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 5.657a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            TaniDirect
        </h1>
        <a href="{{ route('pembeli.keranjang') }}" class="p-2 text-slate-600 hover:text-emerald-600 transition bg-slate-50 rounded-xl relative">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </a>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-8">
        <div class="max-w-6xl mx-auto space-y-6">

            <div class="border-b border-slate-100 pb-5">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Pasar Hasil Panen</h2>
                <p class="text-sm text-slate-400 mt-1">Beli langsung produk agrikultur segar berkualitas tinggi dari kelompok tani lokal.</p>
            </div>

            {{-- Alert Notifikasi Laravel --}}
            @if(session('error'))
                <div class="flex items-center gap-3 bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-2xl mb-6 shadow-2xs">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="text-sm font-semibold">{{ session('error') }}</p>
                </div>
            @endif

            @if(session('success_cart'))
                <div class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-2xl mb-6 shadow-xs animate-fade-in">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                        <p class="text-sm font-bold">{{ session('success_cart') }}</p>
                    </div>
                    <a href="{{ route('pembeli.keranjang') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 underline shrink-0">Lihat Keranjang &rarr;</a>
                </div>
            @endif

            {{-- Form Filter & Pencarian --}}
            <form method="GET" action="{{ route('pembeli.belanja') }}" class="bg-white p-4 rounded-[1.5rem] border border-emerald-100/20 shadow-2xs flex flex-col sm:flex-row items-center gap-3">
                <div class="w-full sm:w-44 shrink-0">
                    <select name="kategori" class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold rounded-xl px-3 py-2.5 outline-none focus:border-emerald-500 transition">
                        <option value="">Semua Kategori</option>
                        <option value="Sayuran" {{ $kategori === 'Sayuran' ? 'selected' : '' }}>Sayuran</option>
                        <option value="Buah-buahan" {{ $kategori === 'Buah-buahan' ? 'selected' : '' }}>Buah-buahan</option>
                    </select>
                </div>

                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama produk hasil panen..." 
                           class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150 placeholder-slate-400">
                </div>

                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl transition duration-150 shrink-0 shadow-sm shadow-emerald-600/10">
                    Saring
                </button>
            </form>

            {{-- Grid List Produk --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @if($produk->count() > 0)
                    @foreach($produk as $row)
                        <div class="bg-white border border-emerald-100/10 rounded-[2rem] p-3 shadow-2xs flex flex-col justify-between group hover:shadow-md transition duration-300">
                            
                            {{-- Foto Produk --}}
                            <div class="w-full h-36 md:h-40 bg-slate-50 rounded-[1.5rem] overflow-hidden mb-3 shrink-0 relative">
                                @if($fotoProdukUrl = \App\Support\UploadedImage::url($row->foto_produk))
                                    <img src="{{ $fotoProdukUrl }}" alt="{{ $row->nama_produk }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 gap-1">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                                
                                <span class="absolute bottom-2 left-2 px-2 py-0.5 bg-black/40 backdrop-blur-xs text-white font-bold text-[9px] tracking-wide uppercase rounded-md">
                                    {{ $row->kategori }}
                                </span>
                            </div>

                            {{-- Informasi Produk --}}
                            <div class="flex-1 flex flex-col justify-between gap-3 px-1">
                                <div class="space-y-1">
                                    <h3 class="font-bold text-xs md:text-sm text-slate-800 line-clamp-1 tracking-tight group-hover:text-emerald-600 transition duration-150">{{ $row->nama_produk }}</h3>
                                    <p class="text-[10px] text-slate-400 font-semibold flex items-center gap-1">
                                        <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        {{ $row->nama_petani }}
                                    </p>
                                </div>

                                <div class="space-y-2.5 pt-2 border-t border-slate-50">
                                    <div class="flex items-baseline justify-between gap-1 flex-wrap">
                                        <span class="font-extrabold text-xs md:text-sm text-emerald-600">
                                            Rp {{ number_format($row->harga, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] font-bold text-slate-400 bg-slate-50 border border-slate-100 rounded-md px-1.5 py-0.5">
                                            Stok: {{ $row->stok }}
                                        </span>
                                    </div>

                                    {{-- Form Tambah ke Keranjang --}}
                                    <form method="POST" action="{{ route('pembeli.keranjang.add') }}" class="w-full">
                                        @csrf
                                        <input type="hidden" name="produk_id" value="{{ $row->id }}">
                                        <button type="submit" 
                                                class="w-full inline-flex items-center justify-center gap-1.5 py-2 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.97] text-white font-bold rounded-xl text-[11px] transition duration-150 shadow-3xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                                            Keranjang
                                        </button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    @endforeach
                @else
                    {{-- State Kosong --}}
                    <div class="col-span-full bg-white rounded-[2rem] p-12 text-center border border-emerald-100/20 shadow-2xs">
                        <div class="w-14 h-14 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center mb-4 mx-auto text-slate-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Komoditas Panen Kosong</h3>
                        <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">Tidak ada produk pertanian aktif yang memenuhi kriteria pencarian atau filter kategori saat ini.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</main>
@endsection