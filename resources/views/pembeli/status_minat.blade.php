@extends('layouts.app') {{-- Sesuaikan dengan nama file layout utama Anda --}}

@section('title', 'Status Pengajuan Minat')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    
    #status-pengajuan-scope, #status-pengajuan-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>
@endpush

@section('content')
<main id="status-pengajuan-scope" class="flex-1 flex flex-col h-full overflow-hidden bg-[#f8fafc] pt-10 md:pt-0">
    <header class="md:hidden bg-white border-b border-slate-100 p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold tracking-tight text-emerald-600 flex items-center gap-2">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 5.657a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            TaniDirect
        </h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-8">
        <div class="max-w-5xl mx-auto space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-5">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Status Pengajuan Minat</h2>
                    <p class="text-sm text-slate-400 mt-1">Pantau perkembangan negosiasi kontrak dan status persetujuan investasi lahan Anda.</p>
                </div>
                <a href="{{ route('pembeli.cari-lahan') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-white border border-slate-200 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-50 hover:text-emerald-600 transition duration-150 shadow-2xs shrink-0">
                    Cari Lahan Lain
                </a>
            </div>

            @if($riwayatMinat->count() > 0)
                <div class="space-y-4">
                    @foreach($riwayatMinat as $row)
                        <div class="bg-white rounded-[2rem] border border-emerald-100/20 shadow-xs p-5 md:p-6 flex flex-col md:flex-row gap-6 items-start md:items-center hover:shadow-md transition duration-300">
                            
                            <div class="flex-1 w-full space-y-3">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-base font-bold text-slate-800 tracking-tight flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></div>
                                        {{ $row->komoditas }}
                                    </h3>
                                    <span class="text-[11px] font-medium text-slate-400 block md:hidden bg-slate-50 px-2.5 py-1 rounded-lg">
                                        {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                
                                <div class="text-xs font-semibold text-slate-500 space-y-1.5 pl-4 border-l-2 border-slate-100">
                                    <p class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-normal">Petani:</span> 
                                        <span class="text-slate-700">{{ $row->nama_petani }}</span>
                                    </p>
                                    <p class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-normal">Luas Lahan:</span> 
                                        <span class="text-slate-700">{{ $row->luas_lahan }}</span>
                                    </p>
                                </div>

                                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-3.5">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Pesan Lampiran Anda:</span>
                                    <p class="text-xs text-slate-600 font-medium italic leading-relaxed">
                                        "{{ $row->pesan ?: 'Tidak menyertakan pesan lampiran.' }}"
                                    </p>
                                </div>
                            </div>

                            <div class="w-full md:w-56 flex flex-col items-stretch md:items-end gap-3 border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6 shrink-0">
                                <span class="text-[11px] font-semibold text-slate-400 hidden md:block w-full text-right">
                                    Diajukan: <span class="text-slate-600">{{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d M Y, H:i') }}</span>
                                </span>
                                
                                @php 
                                    $bgColor = ''; $textColor = ''; $borderColor = ''; $statusLabel = ''; $svgIcon = '';
                                    
                                    switch($row->status) {
                                        case 'Menunggu':
                                            $bgColor = 'bg-amber-50'; $textColor = 'text-amber-700'; $borderColor = 'border-amber-200/60'; $statusLabel = 'MENUNGGU';
                                            $svgIcon = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                                            break;
                                        case 'Dipilih':
                                            $bgColor = 'bg-blue-50'; $textColor = 'text-blue-700'; $borderColor = 'border-blue-200/60'; $statusLabel = 'TERPILIH (NEGO)';
                                            $svgIcon = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>';
                                            break;
                                        case 'Dikonfirmasi':
                                            $bgColor = 'bg-emerald-50'; $textColor = 'text-emerald-700'; $borderColor = 'border-emerald-200/60'; $statusLabel = 'DIKONFIRMASI';
                                            $svgIcon = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>';
                                            break;
                                        case 'Ditolak':
                                            $bgColor = 'bg-rose-50'; $textColor = 'text-rose-700'; $borderColor = 'border-rose-200/60'; $statusLabel = 'DITOLAK';
                                            $svgIcon = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>';
                                            break;
                                    }
                                @endphp
                                
                                <div class="px-3 py-2 {{ $bgColor }} {{ $textColor }} border {{ $borderColor }} rounded-xl font-bold text-xs tracking-wider flex items-center justify-center gap-1.5 shadow-3xs w-full">
                                    {!! $svgIcon !!}
                                    <span>{{ $statusLabel }}</span>
                                </div>

                                <div class="w-full space-y-2 mt-1">
                                {{-- Memastikan perbandingan status menggunakan huruf kecil sesuai dengan struktur ENUM database terbaru Anda ('pending', 'approved', 'rejected') --}}
                                @if(strtolower($row->status) !== 'rejected' && strtolower($row->status) !== 'ditolak')
                                    {{-- SINKRONISASI KE HALAMAN CHAT LARAVEL --}}
                                    <a href="{{ route('chat.index', ['tujuan' => $row->petani_id]) }}" 
                                    class="inline-flex w-full items-center justify-center gap-1.5 py-2 bg-white border border-emerald-200 text-emerald-600 hover:bg-emerald-50/50 active:scale-[0.98] text-xs font-bold rounded-xl transition duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                        Hubungi Petani
                                    </a>
                                @endif
                                    
                                    <a href="{{ route('pembeli.detail-lahan', $row->lahan_id) }}" 
                                       class="inline-flex w-full items-center justify-center gap-1 py-2 text-slate-400 hover:text-slate-700 text-xs font-bold rounded-xl transition duration-150 group">
                                        Detail Aset Lahan
                                        <svg class="w-3 h-3 transform group-hover:translate-x-0.5 transition duration-150" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-[2rem] p-12 text-center border border-emerald-100/20 shadow-xs">
                    <div class="w-14 h-14 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center mb-4 mx-auto text-slate-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-800">Belum Ada Riwayat Pengajuan</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto mb-6">Anda belum mendaftarkan atau mengirim minat negosiasi kontrak ke lahan komoditas manapun saat ini.</p>
                    <a href="{{ route('pembeli.cari-lahan') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm shadow-emerald-600/10">
                        Mulai Jelajahi Lahan Tani
                    </a>
                </div>
            @endif

        </div>
    </div>
</main>
@endsection