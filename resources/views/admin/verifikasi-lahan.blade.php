@extends('layouts.app') {{-- Sesuaikan dengan nama file layout utama Anda --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
    
    #content-verifikasi-lahan, #content-verifikasi-lahan * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }
</style>

{{-- 🛠️ PERBAIKAN: Mengubah tag <main> menjadi <div> biasa tanpa flex-1 overflow-hidden yang merusak layout utama --}}
<div id="content-verifikasi-lahan" class="p-6 md:p-8 w-full bg-slate-50 min-h-screen">
    <div class="max-w-6xl mx-auto">
        
        {{-- Flash Message Notifikasi Sukses/Gagal --}}
        @if(session('sukses'))
            <div class="mb-4 p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-sm">
                {{ session('sukses') }}
            </div>
        @endif

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Verifikasi Lahan Petani</h2>
                <p class="opacity-70 mt-1 text-sm text-gray-600">Periksa kecocokan data komoditas dan estimasi panen lahan sebelum dipublikasikan.</p>
            </div>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2 rounded-xl text-sm font-semibold w-fit shrink-0">
                Total Pengajuan: {{ $total }}
            </div>
        </div>

        @if($total == 0)
            <div class="bg-amber-50 border border-amber-200 text-amber-800 p-6 rounded-2xl text-center shadow-sm">
                <div class="text-3xl mb-2">☕</div>
                <p class="font-semibold text-base">Semua Aman!</p>
                <p class="text-sm opacity-80 mt-0.5">Belum ada pengajuan verifikasi lahan baru dari petani.</p>
            </div>
        @else

        {{-- 🛠️ TAMBAHAN: Ditambahkan padding bottom 'pb-12' agar bagian bawah kartu tidak mepet scrollbar --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-12">

            @foreach($lahans as $row)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between hover:shadow-md transition duration-200">
                
                <div>
                    <div class="relative mb-4 group overflow-hidden rounded-2xl">
                        @if($fotoLahanUrl = \App\Support\UploadedImage::url($row->foto_lahan))
                            <img src="{{ $fotoLahanUrl }}"
                                 class="w-full h-44 object-cover transition group-hover:scale-102 duration-200">
                        @else
                            <div class="w-full h-44 bg-gray-100 flex flex-col items-center justify-center text-gray-400 gap-1">
                                <svg class="w-8 h-8 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-xs font-medium opacity-60">Tidak ada foto lahan</span>
                            </div>
                        @endif
                        
                        <span class="absolute top-3 left-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-100 text-amber-800 shadow-sm border border-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 tracking-tight mb-3 truncate" title="{{ $row->komoditas }}">
                        {{ $row->komoditas }}
                    </h3>

                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-emerald-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="truncate" title="{{ $row->alamat_lahan }}">{{ $row->alamat_lahan }}</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 4v16M15 4v16M4 9h16M4 15h16"></path>
                            </svg>
                            <span>Luas: <b class="text-gray-800 font-semibold">{{ $row->luas_lahan }}</b></span>
                        </div>

                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 3V3m-9 4h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>Panen: <b class="text-gray-800 font-semibold">{{ $row->estimasi_panen }}</b></span>
                        </div>
                    </div>

                    <p class="text-xs text-gray-500 mt-3 p-3 bg-gray-50 rounded-xl border border-gray-100 line-clamp-2" title="{{ $row->deskripsi }}">
                        {{ $row->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}
                    </p>
                </div>

                <div class="flex gap-3 pt-4 border-t border-gray-100 mt-4">
                    <form action="{{ route('admin.verifikasi-lahan.reject', $row->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Tolak pengajuan lahan untuk komoditas ini?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="w-full text-center bg-gray-50 border border-gray-200 text-red-600 font-semibold py-2.5 rounded-xl hover:bg-red-50 hover:border-red-200 transition duration-150 text-sm flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Tolak
                        </button>
                    </form>

                    <form action="{{ route('admin.verifikasi-lahan.approve', $row->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Setujui dan publikasikan pengajuan lahan ini?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="w-full text-center bg-emerald-600 text-white font-semibold py-2.5 rounded-xl hover:bg-emerald-700 shadow-sm hover:shadow transition duration-150 text-sm flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Setujui
                        </button>
                    </form>
                </div>

            </div>
            @endforeach

        </div>

        @endif

    </div>
</div>
@endsection