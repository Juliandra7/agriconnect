@extends('layouts.app') {{-- Sesuaikan dengan nama layout utama Anda (misal layouts.app / pembeli.layout) --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;500;600;700;800&display=swap');
    
    #keranjang-scope, #keranjang-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>

<main id="keranjang-scope" class="flex-1 flex flex-col h-full overflow-hidden bg-[#f8fafc] pt-10 md:pt-0">
    <header class="md:hidden bg-white border-b border-slate-100 p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold tracking-tight text-emerald-600 flex items-center gap-2">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 5.657a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            TaniDirect
        </h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-8">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="border-b border-slate-100 pb-5">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Keranjang Belanja</h2>
                <p class="text-sm text-slate-400 mt-1">Kelola kuantitas hasil panen dan pilih produk unggulan untuk diproses ke transaksi.</p>
            </div>

            {{-- Sistem Notifikasi Sukses / Error ala Laravel --}}
            @if(session('success_notif'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-2xl mb-6 shadow-xs animate-fade-in">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                    <p class="text-sm font-bold">{{ session('success_notif') }}</p>
                </div>
            @endif

            @if(session('error_notif'))
                <div class="flex items-center gap-3 bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-2xl mb-6 shadow-2xs">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="text-sm font-semibold">{{ session('error_notif') }}</p>
                </div>
            @endif

            @if($items->count() > 0)

                {{-- 🟢 PERBAIKAN UTAMA: Form dipindah ke sini agar membungkus grid layout secara fisik --}}
                <form id="checkoutSelectionForm" method="POST" action="{{ route('pembeli.checkout') }}">
                    @csrf

                    <div class="grid md:grid-cols-3 gap-6 items-start">

                        <div class="md:col-span-2 space-y-4">
                            @foreach($items as $row)
                                @php
                                    $subtotal = $row->harga * $row->jumlah;
                                @endphp
                                <div class="bg-white border border-emerald-100/10 rounded-[2rem] p-4 shadow-2xs flex gap-4 hover:shadow-xs transition duration-200">
                                    <div class="flex items-center justify-center shrink-0">
                                        {{-- Input Checkbox sekarang berada aman di dalam bungkusan Tag Form fisik --}}
                                        <input type="checkbox" name="selected_ids[]" value="{{ $row->keranjang_id }}"
                                               class="w-4 h-4 text-emerald-600 bg-slate-50 border-slate-200 rounded-lg focus:ring-emerald-500/20 focus:ring-4 focus:outline-hidden transition produk-checkbox">
                                    </div>

                                    <div class="flex-1 flex flex-col sm:flex-row gap-4">
                                        <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[1.25rem] overflow-hidden shrink-0">
                                            @if($fotoProdukUrl = \App\Support\UploadedImage::url($row->foto_produk))
                                                <img src="{{ $fotoProdukUrl }}" alt="{{ $row->nama_produk }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-bold text-sm text-slate-800 tracking-tight line-clamp-1">{{ $row->nama_produk }}</h3>
                                            <p class="text-[11px] font-semibold text-slate-400 mt-0.5 flex items-center gap-1">
                                                <span class="font-normal text-slate-300">Petani:</span> {{ $row->nama_petani }}
                                            </p>
                                            <p class="text-xs font-extrabold text-emerald-600 mt-2">
                                                Rp {{ number_format($row->harga, 0, ',', '.') }}<span class="text-[10px] text-slate-400 font-normal"> / {{ $row->satuan ?: 'Kg' }}</span>
                                            </p>
                                            <span class="inline-block mt-1.5 text-[9px] font-bold text-slate-400 bg-slate-50 border border-slate-100 px-1.5 py-0.5 rounded-md">
                                                Stok Tersedia: {{ $row->stok }}
                                            </span>
                                        </div>

                                        <div class="flex flex-row sm:flex-col justify-between items-center sm:items-end gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100 shrink-0">
                                            
                                            {{-- Form Update Qty dengan Proteksi CSRF Terpisah (Tetap Aman Berdiri Sendiri) --}}
                                            <div class="flex items-center gap-1 bg-slate-50 p-1 border border-slate-100 rounded-xl shadow-3xs" onclick="event.stopPropagation();">
                                                <input type="number" form="formUpdateQty{{ $row->keranjang_id }}" name="qty" value="{{ $row->jumlah }}" min="1" max="{{ $row->stok }}"
                                                       class="w-12 bg-transparent text-center text-xs font-bold text-slate-700 outline-none border-none p-0 focus:ring-0">
                                                <button type="submit" form="formUpdateQty{{ $row->keranjang_id }}" title="Perbarui Kuantitas"
                                                        class="p-1 bg-white hover:bg-emerald-50 hover:text-emerald-600 text-slate-400 rounded-lg shadow-2xs border border-slate-100 transition duration-150">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                                                </button>
                                            </div>

                                            <div class="text-right space-y-1">
                                                <p class="text-xs font-extrabold text-slate-800 tracking-tight">
                                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                                </p>
                                                <a href="{{ route('pembeli.keranjang.hapus', $row->keranjang_id) }}" 
                                                   onclick="return confirm('Keluarkan produk ini dari daftar keranjang belanja Anda?')"
                                                   class="inline-flex items-center gap-0.5 text-[11px] font-bold text-rose-500 hover:text-rose-600 transition">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    Hapus
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Sisi Kanan: Ringkasan --}}
                        <div class="bg-white border border-emerald-100/10 rounded-[2rem] p-5 shadow-2xs space-y-4 sticky top-6">
                            <h3 class="font-bold text-base text-slate-800 tracking-tight border-b border-slate-50 pb-3">Ringkasan Pesanan</h3>

                            <div class="space-y-2 text-xs font-semibold text-slate-500">
                                <div class="flex justify-between items-center">
                                    <span class="font-normal text-slate-400">Estimasi Total Akumulatif</span>
                                    <span class="text-slate-800 text-sm font-extrabold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="bg-amber-50/60 border border-amber-100/70 p-3 rounded-2xl text-[11px] font-medium text-amber-800 leading-relaxed">
                                Silakan tandai kotak centang pada bagian kiri produk yang ingin diproses, lalu tekan tombol checkout di bawah ini.
                            </div>

                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-1.5 py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm shadow-emerald-600/10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Checkout Produk Terpilih
                            </button>
                        </div>

                    </div>
                </form>

                {{-- 🛠️ FORM TERSEBUNYI: Ini diletakkan di luar form checkout utama agar fungsi update quantity per item tidak merusak form utama --}}
                @foreach($items as $row)
                    <form id="formUpdateQty{{ $row->keranjang_id }}" method="POST" action="{{ route('pembeli.keranjang.update') }}" class="hidden">
                        @csrf
                        <input type="hidden" name="id_keranjang" value="{{ $row->keranjang_id }}">
                    </form>
                @endforeach

            @else
                <div class="bg-white rounded-[2rem] p-12 text-center border border-emerald-100/20 shadow-2xs">
                    <div class="w-14 h-14 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center mb-4 mx-auto text-slate-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-800">Keranjang Belanja Kosong</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto mb-6">Anda belum menambahkan produk sayur atau buah hasil panen ke dalam keranjang.</p>
                    <a href="{{ route('pembeli.belanja') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm shadow-emerald-600/10">
                        Mulai Belanja Produk Segar
                    </a>
                </div>
            @endif

        </div>
    </div>
</main>

{{-- 💡 VALIDASI JAVASCRIPT: Menjaga agar pembeli tidak mengirim form kosong jika lupa menceklis produk --}}
<script>
    document.getElementById('checkoutSelectionForm').addEventListener('submit', function(e) {
        const checkedBoxes = document.querySelectorAll('.produk-checkbox:checked');
        if (checkedBoxes.length === 0) {
            e.preventDefault();
            alert('Silakan pilih/centang minimal satu produk di keranjang terlebih dahulu sebelum melakukan checkout!');
        } else {
            // Log ini untuk memastikan ID terdeteksi sebelum dikirim ke Controller
            console.log("ID yang dikirim:", Array.from(checkedBoxes).map(cb => cb.value));
        }
    });
</script>
@endsection