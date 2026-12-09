@extends('layouts.app') {{-- Jalur layout induk Anda, sesuaikan jika namanya admin.layout --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
    
    #content-statistik-admin, #content-statistik-admin * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }
</style>

<main id="content-statistik-admin" class="flex-1 flex flex-col h-full overflow-hidden bg-slate-50">
    <div class="flex-1 overflow-y-auto p-6 md:p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="mb-8">
                <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span> Ringkasan Sistem
                </span>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight mt-2.5">Dashboard Statistik</h2>
                <p class="opacity-70 mt-0.5 text-sm text-gray-600">Pantau pertumbuhan ekosistem bisnis, aktivitas pengguna, dan pemanfaatan lahan secara real-time.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between hover:shadow-md transition duration-200">
                    <div>
                        <h3 class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Pembeli</h3>
                        <p class="text-3xl font-bold text-gray-800 mt-1.5 tracking-tight">{{ number_format($pembeli, 0, ',', '.') }}</p>
                        <span class="text-[11px] text-gray-500 block mt-1 font-medium">Pengguna Umum / Tengkulak</span>
                    </div>
                    <div class="w-12 h-12 bg-sky-50 text-sky-600 flex items-center justify-center rounded-2xl shadow-inner shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between hover:shadow-md transition duration-200">
                    <div>
                        <h3 class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Petani</h3>
                        <p class="text-3xl font-bold text-gray-800 mt-1.5 tracking-tight">{{ number_format($petani, 0, ',', '.') }}</p>
                        <span class="text-[11px] text-gray-500 block mt-1 font-medium">Produsen & Mitra Lahan</span>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 flex items-center justify-center rounded-2xl shadow-inner shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between hover:shadow-md transition duration-200 sm:col-span-2 lg:col-span-1">
                    <div>
                        <h3 class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Perputaran (GMV)</h3>
                        <p class="text-2xl font-bold text-emerald-600 mt-2 tracking-tight">Rp {{ number_format($gmv, 0, ',', '.') }}</p>
                        <span class="text-[11px] text-gray-500 block mt-1 font-medium">Akumulasi Nilai Transaksi</span>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 flex items-center justify-center rounded-2xl shadow-inner shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center justify-between hover:shadow-md transition duration-200">
                    <div>
                        <h3 class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Produk Aktif</h3>
                        <p class="text-3xl font-bold text-gray-800 mt-1.5 tracking-tight">{{ number_format($total_produk, 0, ',', '.') }}</p>
                        <span class="text-[11px] text-gray-500 block mt-1 font-medium">Komoditas Siap Dagang</span>
                    </div>
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 flex items-center justify-center rounded-2xl shadow-inner shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-white p-6 md:p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2.5 pb-4 border-b border-gray-100 mb-5">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-gray-800 tracking-tight">Kinerja Utilisasi Lahan</h3>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm font-medium text-gray-600 mb-1.5">
                                    <span>Lahan Terdaftar</span>
                                    <span class="font-bold text-gray-800">{{ $total_lahan }} <span class="text-xs text-gray-400 font-normal">Unit</span></span>
                                </div>
                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-gray-400 h-full rounded-full" style="width: 100%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between text-sm font-medium text-gray-600 mb-1.5">
                                    <span>Lahan Diminati Investor/Pembeli</span>
                                    <span class="font-bold text-emerald-600">{{ $lahan_diminati }} <span class="text-xs text-gray-400 font-normal">({{ $persen_lahan_diminati }}%)</span></span>
                                </div>
                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: {{ $persen_lahan_diminati }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="text-[11px] text-gray-400 font-medium mt-6 pt-3 border-t border-gray-50">Rasio sebaran ketertarikan pasar terhadap kemitraan pra-panen petani.</p>
                </div>

                <div class="bg-white p-6 md:p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2.5 pb-4 border-b border-gray-100 mb-5">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-gray-800 tracking-tight">Keseimbangan Komposisi Pengguna</h3>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm font-medium text-gray-600 mb-1.5">
                                    <span>Pembeli (Demand)</span>
                                    <span class="font-bold text-gray-800">{{ $pembeli }} <span class="text-xs text-gray-400 font-normal">({{ $persen_pembeli }}%)</span></span>
                                </div>
                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-sky-500 h-full rounded-full transition-all duration-500" style="width: {{ $persen_pembeli }}%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between text-sm font-medium text-gray-600 mb-1.5">
                                    <span>Petani (Supply)</span>
                                    <span class="font-bold text-emerald-700">{{ $petani }} <span class="text-xs text-gray-400 font-normal">({{ $persen_petani }}%)</span></span>
                                </div>
                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-emerald-600 h-full rounded-full transition-all duration-500" style="width: {{ $persen_petani }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="text-[11px] text-gray-400 font-medium mt-6 pt-3 border-t border-gray-50">Metrik rasio supply & demand ideal untuk menjaga stabilitas harga komoditas pasar.</p>
                </div>

            </div>

        </div>
    </div>
</main>
@endsection