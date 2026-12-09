@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    
    #riwayat-scope, #riwayat-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>

<main id="riwayat-scope" class="flex-1 flex flex-col h-full overflow-hidden bg-[#f8fafc] pt-10 md:pt-0">
    <header class="md:hidden bg-white border-b border-slate-100 p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold tracking-tight text-emerald-600 flex items-center gap-2">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 5.657a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            TaniDirect
        </h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-8">
        <div class="max-w-5xl mx-auto space-y-6">
            
            <div class="border-b border-slate-100 pb-5">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Pesanan</h2>
                <p class="text-sm text-slate-400 mt-1">Pantau real-time status pembayaran, pemrosesan, dan pelacakan pengiriman komoditas agrikultur Anda.</p>
            </div>

            {{-- Alert Notifikasi Sukses --}}
            @if(session('success_riwayat'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-2xl mb-6 shadow-xs animate-fade-in">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                    <p class="text-sm font-bold">{{ session('success_riwayat') }}</p>
                </div>
            @endif

            {{-- Alert Notifikasi Gagal --}}
            @if(session('error_riwayat'))
                <div class="flex items-center gap-3 bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-2xl mb-6 shadow-xs">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="text-sm font-bold">{{ session('error_riwayat') }}</p>
                </div>
            @endif

            @if($pesanan->count() > 0)
                <div class="space-y-5">
                    @foreach($pesanan as $row)
                        @php
                            // Konfigurasi Badge Pembayaran
                            if ($row->status_pembayaran == 'Sudah Dibayar') {
                                $badge_bayar = 'bg-emerald-50 text-emerald-700 border-emerald-100';
                            } else {
                                $badge_bayar = 'bg-amber-50 text-amber-700 border-amber-100';
                            }

                            // Konfigurasi Badge Status Operasional Pesanan
                            if ($row->status_pesanan == 'Selesai') {
                                $badge_status = 'bg-emerald-100 text-emerald-800 border-transparent';
                            } elseif ($row->status_pesanan == 'Dikirim') {
                                $badge_status = 'bg-blue-50 text-blue-700 border-blue-100';
                            } elseif ($row->status_pesanan == 'Diproses') {
                                $badge_status = 'bg-purple-50 text-purple-700 border-purple-100';
                            } else {
                                $badge_status = 'bg-slate-100 text-slate-600 border-transparent';
                            }
                        @endphp
                        
                        <div class="bg-white border border-slate-100 rounded-[2rem] p-5 shadow-2xs hover:shadow-xs transition duration-200">
                            
                            <div class="flex flex-wrap justify-between items-center gap-3 border-b border-slate-50 pb-4 mb-4">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-slate-800 tracking-tight">Invoice #{{ $row->id }}</span>
                                        <span class="text-[10px] font-semibold text-slate-400 bg-slate-50 px-2 py-0.5 rounded-md border border-slate-100">
                                            {{ date('d M Y, H:i', strtotime($row->created_at)) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-xl text-[10px] font-bold border {{ $badge_bayar }}">{{ $row->status_pembayaran }}</span>
                                    <span class="px-2.5 py-1 rounded-xl text-[10px] font-bold border {{ $badge_status }}">{{ $row->status_pesanan }}</span>
                                </div>
                            </div>

                            <div class="flex flex-col md:flex-row gap-6 justify-between">
                                
                                <div class="flex-1 space-y-4">
                                    <div>
                                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Alamat Tujuan Pengiriman</h4>
                                        <p class="text-xs text-slate-600 leading-relaxed max-w-xl">{!! nl2br(e($row->alamat_tujuan)) !!}</p>
                                    </div>
                                    
                                    <div>
                                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kanal Pembayaran</h4>
                                        <p class="text-xs text-slate-700 font-bold flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                            {{ $row->metode_pembayaran }}
                                        </p>
                                    </div>
                                    
                                    @if($row->status_pembayaran == 'Belum Bayar' && $row->metode_pembayaran == 'Transfer Bank')
                                        <div class="p-3.5 bg-amber-50/60 border border-amber-100 rounded-2xl max-w-md space-y-1">
                                            <p class="text-[9px] font-bold text-amber-700 uppercase tracking-wider">Nomor Rekening / Virtual Account:</p>
                                            <div class="flex items-center gap-2">
                                                <p class="text-base font-mono font-extrabold text-slate-800 tracking-wider">{{ $row->kode_va ?: '-' }}</p>
                                            </div>
                                            <p class="text-[10px] text-amber-600/80">*Lakukan transfer dana tepat sesuai total tagihan agar divalidasi otomatis oleh sistem.</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="w-full md:w-56 border-t md:border-t-0 md:border-l border-slate-50 pt-4 md:pt-0 md:pl-5 flex flex-col justify-between shrink-0">
                                    <div class="space-y-0.5">
                                        <p class="text-[11px] font-medium text-slate-400">Total Tagihan Transaksi</p>
                                        <p class="text-xl font-extrabold text-emerald-600 tracking-tight">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</p>
                                    </div>
                                    
                                    <div class="mt-5 space-y-2">
                                        {{-- Sesuai dengan route rincian milik Anda (misal: pembeli.detail-pesanan) --}}
                                        <a href="{{ url('pembeli/detail-pesanan/' . $row->id) }}" 
                                           class="w-full inline-flex items-center justify-center py-2.5 border border-slate-200 hover:border-emerald-600 text-slate-600 hover:text-emerald-600 text-xs font-bold rounded-xl transition duration-150 bg-white shadow-3xs">
                                            Rincian Komoditas
                                        </a>
                                        
                                        @if($row->status_pesanan == 'Dikirim')
                                            <form method="POST" action="{{ route('riwayat.konfirmasi') }}" class="w-full" onsubmit="return confirm('Apakah Anda yakin produk hasil panen telah sampai dalam kondisi baik dan ingin menyelesaikan pesanan?')">
                                                @csrf
                                                <input type="hidden" name="id_pesanan" value="{{ $row->id }}">
                                                <button type="submit" 
                                                        class="w-full inline-flex items-center justify-center py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm shadow-emerald-600/10">
                                                    Konfirmasi Selesai
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-[2rem] p-12 text-center border border-emerald-100/20 shadow-2xs">
                    <div class="w-14 h-14 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center mb-4 mx-auto text-slate-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-800">Belum Ada Transaksi</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto mb-6">Anda belum memiliki riwayat pembelian produk pangan ataupun hasil bumi langsung dari petani.</p>
                    <a href="{{ route('pembeli.belanja') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm shadow-emerald-600/10">
                        Mulai Transaksi Pertama
                    </a>
                </div>
            @endif

        </div>
    </div>
</main>
@endsection