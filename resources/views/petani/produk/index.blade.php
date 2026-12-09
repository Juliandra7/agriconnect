@extends('layouts.app') {{-- Sesuaikan nama file layout utama Anda --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
    
    #produk-panel-scope, #produk-panel-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>

<main id="produk-panel-scope" class="flex-1 flex flex-col min-h-screen bg-[#f8fafc]">
    
    <div class="flex-1 p-4 md:p-8">
        <div class="max-w-6xl mx-auto space-y-6">

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 border-b border-slate-100 pb-5">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Produk Saya</h2>
                    <p class="text-sm text-slate-400 mt-1">Kelola, perbarui komoditas pasca-panen, dan pantau ketersediaan stok aktif Anda.</p>
                </div>

                <a href="{{ url('/produk-saya/tambah') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-sm font-bold rounded-xl transition-all duration-150 shadow-sm shadow-emerald-600/10 shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Produk
                </a>
            </div>

            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-2xl mb-6 shadow-xs animate-fade-in">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center gap-3 bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-2xl mb-6 shadow-xs animate-fade-in">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="text-sm font-semibold">{{ session('error') }}</p>
                </div>
            @endif

            @if($produks->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($produks as $row)

                        <div class="bg-white rounded-[2rem] border border-emerald-100/30 shadow-xs hover:shadow-md hover:border-emerald-200/50 transition-all duration-300 overflow-hidden flex flex-col group">

                            <div class="h-44 bg-slate-100 relative overflow-hidden shrink-0">
                                @if($fotoProdukUrl = \App\Support\UploadedImage::url($row->foto_produk))
                                    <img src="{{ $fotoProdukUrl }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $row->nama_produk }}">
                                @else
                                    <div class="flex flex-col items-center justify-center h-full text-slate-300 gap-2">
                                        <svg class="w-10 h-10 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.375A1.5 1.5 0 001.875 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path></svg>
                                        <span class="text-xs font-semibold tracking-wide uppercase">Tidak ada foto</span>
                                    </div>
                                @endif

                                @if(!empty($row->kategori))
                                    <span class="absolute top-3 left-3 inline-flex px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white/90 backdrop-blur-xs text-slate-700 border border-slate-200/40 shadow-2xs">
                                        {{ $row->kategori }}
                                    </span>
                                @endif
                            </div>

                            <div class="p-5 flex flex-col flex-1 bg-gradient-to-b from-emerald-50/10 to-white">
                                <h3 class="font-bold text-slate-800 text-base leading-tight mb-2 truncate group-hover:text-emerald-700 transition duration-150">
                                    {{ $row->nama_produk ?? '-' }}
                                </h3>

                                <p class="text-emerald-600 font-extrabold text-lg tracking-tight mb-3">
                                    Rp {{ number_format($row->harga ?? 0, 0, ',', '.') }}
                                    @if(!empty($row->satuan))
                                        <span class="text-xs font-semibold text-slate-400">/ {{ $row->satuan }}</span>
                                    @endif
                                </p>

                                <div class="mt-auto pt-2 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400 font-medium mb-4">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                        Sisa Ketersediaan:
                                    </span>
                                    <span class="font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md">
                                        {{ $row->stok ?? 0 }} {{ $row->satuan ?? '' }}
                                    </span>
                                </div>

                                <div class="flex gap-2.5">
                                    <a href="{{ url('/produk-saya/edit/' . $row->id) }}"
                                       class="flex-1 text-center bg-slate-50 border border-slate-200 text-slate-700 py-2 rounded-xl text-xs font-bold hover:bg-slate-100 hover:text-slate-900 hover:border-slate-300 transition duration-150 shadow-2xs">
                                        Edit
                                    </a>

                                    <form action="{{ url('/produk-saya/hapus/' . $row->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini dari katalog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full text-center bg-rose-50 border border-rose-100 text-rose-600 py-2 rounded-xl text-xs font-bold hover:bg-rose-100 hover:text-rose-700 transition duration-150 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white p-12 rounded-[2rem] text-center border border-slate-100 shadow-xs max-w-md mx-auto mt-12 flex flex-col items-center">
                    <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-5 border border-emerald-100/40">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-1">Katalog Produk Kosong</h3>
                    <p class="text-sm text-slate-400 max-w-sm mx-auto mb-6">Anda belum mendaftarkan komoditas hasil panen apa pun ke dalam katalog penjualan.</p>
                    <a href="{{ url('/produk-saya/tambah') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm shadow-emerald-600/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                        Mulai Tambah Produk
                    </a>
                </div>
            @endif

        </div>
    </div>
</main>
@endsection