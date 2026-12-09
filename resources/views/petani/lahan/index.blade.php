@extends('layouts.app') {{-- Pastikan mengarah ke main layout Anda yang berisi sidebar & navbar --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
    
    #lahan-panel-scope, #lahan-panel-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>

<main id="lahan-panel-scope" class="flex-1 flex flex-col min-h-screen bg-[#f8fafc]">

    <div class="flex-1 p-4 md:p-8">
        <div class="max-w-7xl mx-auto space-y-8">
            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-slate-100 pb-6 gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Kelola Katalog Lahan</h2>
                    <p class="text-sm text-slate-400 mt-1">Pantau perkembangan, edit data, atau sesuaikan status listing pasar komoditas Anda.</p>
                </div>
                <a href="{{ url('/lahan-saya/tambah') }}" class="inline-flex items-center justify-center px-5 py-3 bg-emerald-600 text-white rounded-2xl font-semibold text-sm hover:bg-emerald-700 active:scale-[0.98] transition-all shadow-sm shadow-emerald-600/10 gap-2 self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Lahan Baru
                </a>
            </div>

            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-2xl mb-6 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('info'))
                <div class="flex items-center gap-3 bg-amber-50 border border-amber-100 text-amber-800 p-4 rounded-2xl mb-6 shadow-sm">
                    <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="text-sm font-semibold">{{ session('info') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($lahans as $lahan)
                    
                    <div class="bg-gradient-to-b from-emerald-50/20 via-white to-white rounded-[2rem] border border-emerald-100/40 shadow-xs hover:shadow-md hover:border-emerald-200/50 transition-all duration-300 flex flex-col overflow-hidden group">
                        
                        <div class="relative h-44 w-full bg-slate-50 overflow-hidden">
                            <img src="{{ \App\Support\UploadedImage::url($lahan->foto_lahan) }}" alt="{{ $lahan->komoditas }}" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/5 to-white/90"></div>
                            
                            <div class="absolute top-4 right-4 z-10">
                                @if($lahan->status_listing === 'Buka')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-500 text-white shadow-xs tracking-wider uppercase">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-extrabold bg-slate-400 text-white shadow-xs tracking-wider uppercase">Ditutup</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="p-5 flex-1 flex flex-col justify-between relative z-10 space-y-4">
                            <div>
                                <span class="text-[9px] font-extrabold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Kategori Lahan</span>
                                <h3 class="font-extrabold text-xl text-slate-800 mt-1.5 tracking-tight capitalize">{{ $lahan->komoditas }}</h3>
                                
                                <div class="mt-3.5 space-y-2 text-xs border-t border-b border-slate-100/80 py-3">
                                    <div class="flex items-center justify-between text-slate-600">
                                        <span class="text-slate-400 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                                            Luas Lahan
                                        </span>
                                        <span class="font-bold text-slate-800">{{ $lahan->luas_lahan }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between text-slate-600">
                                        <span class="text-slate-400 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            Estimasi Panen
                                        </span>
                                        <span class="font-bold text-slate-800">
                                            {{ \Carbon\Carbon::parse($lahan->estimasi_panen)->translatedFormat('d M Y') }}
                                        </span>
                                    </div>

                                    <div class="flex flex-col gap-1 pt-1">
                                        <span class="text-[9px] text-slate-400 font-extrabold uppercase tracking-wider flex items-center gap-1">
                                            <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M6 20a1 1 0 02-1-1V5a1 1 0 011-1h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 010 1.414l-7 7a1 1 0 01-.707.293H6z"></path></svg>
                                            Proyeksi Nilai Jual
                                        </span>
                                        <div class="font-bold text-emerald-700 bg-emerald-50/40 px-3 py-2 rounded-xl mt-0.5 text-center border border-emerald-100/30 text-xs sm:text-sm tracking-wide">
                                            Rp {{ number_format($lahan->harga_min, 0, ',', '.') }} — {{ number_format($lahan->harga_max, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ url('/lahan-saya/edit/'.$lahan->id) }}" class="inline-flex items-center justify-center gap-1 px-2 py-2 bg-slate-50 hover:bg-slate-100 text-slate-700 text-[11px] font-bold rounded-xl transition duration-150 border border-slate-200/40">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit
                                    </a>
                                    
                                    <form action="{{ url('/lahan-saya/hapus/'.$lahan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lahan ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-2 py-2 bg-rose-50/40 hover:bg-rose-50 text-rose-600 text-[11px] font-bold rounded-xl transition duration-150 border border-rose-100/50 cursor-pointer">
                                            <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                                
                                @if($lahan->status_listing === 'Buka')
                                    <form action="{{ url('/lahan-saya/toggle-status/'.$lahan->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Tutup">
                                        <button type="submit" onclick="return confirm('Tutup listing ini?')" class="w-full inline-flex items-center justify-center gap-1 px-3 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-xl transition-all duration-150 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                            Selesaikan & Tutup Listing
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ url('/lahan-saya/toggle-status/'.$lahan->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Buka">
                                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-3 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-[11px] font-bold rounded-xl transition duration-150 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                            Buka Listing Kembali
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-12 rounded-[2rem] text-center border border-slate-100 shadow-sm max-w-md mx-auto mt-6 flex flex-col items-center">
                        <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-5">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-1">Belum Ada Lahan</h3>
                        <p class="text-sm text-slate-400 mb-6">Katalog listing lahan Anda kosong. Mulai publikasikan komoditas Anda ke pasar sekarang.</p>
                        <a href="{{ url('/lahan-saya/tambah') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 text-white rounded-xl font-semibold text-sm hover:bg-emerald-700 shadow-sm transition">
                            Tambah Sekarang
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</main>
@endsection