@extends('layouts.app') {{-- Sesuaikan dengan nama file layout utama dashboard petani Anda --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;500;600;700;800&display=swap');
    
    #detail-invoice-scope, #detail-invoice-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>

<main id="detail-invoice-scope" class="flex-1 flex flex-col h-full overflow-hidden bg-[#f8fafc] pt-10 md:pt-0">
    <header class="md:hidden bg-white border-b border-slate-100 p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold tracking-tight text-emerald-600 flex items-center gap-2">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 5.657a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            AgriConnect
        </h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-8">
        <div class="max-w-4xl mx-auto space-y-6">
            
        <div class="flex flex-col gap-2 border-b border-slate-100 pb-5">
                {{-- 🛠️ PERBAIKAN KONSISTENSI: Mengubah route() menjadi url() agar tidak memicu RouteNotFoundException --}}
                <a href="{{ url('/pesanan-masuk') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 hover:text-emerald-600 transition duration-150 group w-fit">
                    <svg class="w-3.5 h-3.5 transform group-hover:-translate-x-0.5 transition duration-150" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali ke Daftar Pesanan Masuk
                </a>
                
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-1">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Detail Dokumen Pesanan</h2>
                        <p class="text-sm text-slate-400 mt-0.5">ID Transaksi Ringkasan: <span class="font-mono text-slate-700 font-semibold">#{{ $id }}</span></p>
                    </div>
                    
                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200/70 rounded-xl text-xs text-slate-500 font-semibold self-start sm:self-auto shadow-xs">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Waktu Masuk: {{ \Carbon\Carbon::parse($info->created_at)->translatedFormat('d M Y, H:i') }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                
                {{-- Sisi Kiri: Daftar Produk Comodity --}}
                <div class="md:col-span-2 space-y-4">
                    <div class="bg-white rounded-[2rem] border border-emerald-100/30 p-6 shadow-xs flex flex-col">
                        <h3 class="text-sm font-bold text-slate-800 tracking-wide uppercase mb-4 border-b border-slate-50 pb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            Daftar Komoditas yang Dipesan
                        </h3>
                        
                        <div class="divide-y divide-slate-100">
                            @php $totalPendapatanKotor = 0; @endphp
                            
                            @foreach($items as $item)
                                @php 
                                    $subtotal = $item->jumlah * $item->harga_saat_beli;
                                    $totalPendapatanKotor += $subtotal;
                                @endphp
                                <div class="flex justify-between items-center py-4 first:pt-1 last:pb-1 gap-4">
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm leading-snug">{{ $item->nama_produk }}</p>
                                        <p class="text-xs font-semibold text-slate-400 mt-1 bg-slate-50 px-2 py-0.5 rounded-md inline-block">
                                            {{ $item->jumlah }} {{ $item->satuan }} 
                                            <span class="font-normal text-slate-300 mx-1">×</span> 
                                            Rp {{ number_format($item->harga_saat_beli, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <p class="font-extrabold text-slate-800 text-sm shrink-0">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 pt-5 border-t border-dashed border-slate-200 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-wide">Estimasi Total Pendapatan</p>
                                <p class="text-[10px] text-slate-400 font-medium mt-0.5">*Belum termasuk ongkos kirim (jika ada)</p>
                            </div>
                            <p class="text-xl font-black text-emerald-600 tracking-tight">
                                Rp {{ number_format($totalPendapatanKotor, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Sisi Kanan: Metadata Profil Pembeli & Alamat Pengiriman --}}
                <div class="space-y-4">
                    <div class="bg-white rounded-[2rem] border border-emerald-100/30 p-6 shadow-xs space-y-5">
                        
                        <div>
                            <h3 class="text-[11px] font-bold text-slate-400 tracking-wide uppercase mb-3 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Profil Pembeli
                            </h3>
                            <div class="bg-slate-50/70 border border-slate-100 rounded-xl p-3.5">
                                <p class="text-sm font-bold text-slate-800 leading-tight">{{ $info->nama_lengkap }}</p>
                                <p class="text-xs text-slate-400 font-medium mt-1 truncate">{{ $info->email }}</p>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-4">
                            <h3 class="text-[11px] font-bold text-slate-400 tracking-wide uppercase mb-3 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Lokasi Pengantaran
                            </h3>
                            <div class="bg-slate-50/70 border border-slate-100 rounded-xl p-3.5">
                                <p class="text-xs text-slate-600 font-medium leading-relaxed whitespace-pre-wrap">{{ $info->alamat_tujuan }}</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</main>
@endsection