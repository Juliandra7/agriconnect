@extends('layouts.app') {{-- Hubungkan ke layout utama Anda yang berisi sidebar & navbar --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
    
    #peminat-panel-scope, #peminat-panel-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>

<main id="peminat-panel-scope" class="flex-1 flex flex-col min-h-screen bg-[#f8fafc]">

    <div class="flex-1 p-4 md:p-8">
        <div class="max-w-5xl mx-auto space-y-8">
            
            <div class="border-b border-slate-100 pb-6">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Peminat Lahan</h2>
                <p class="text-sm text-slate-400 mt-1">Evaluasi tawaran masuk, hubungi pembeli langsung, dan kelola status kesepakatan listing.</p>
            </div>

            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-2xl mb-6 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <p class="text-sm font-semibold">{!! session('success') !!}</p>
                </div>
            @endif

            @if($peminats->count() > 0)
                <div class="space-y-6">
                    @foreach($peminats as $row)
                        
                        <div class="bg-gradient-to-b from-emerald-50/20 via-white to-white rounded-[2rem] border border-emerald-100/50 shadow-sm hover:shadow-xl hover:border-emerald-200/50 transition-all duration-300 p-6 flex flex-col lg:flex-row gap-6">
                            
                            <div class="flex-1 flex flex-col justify-between space-y-5">
                                <div>
                                    <div class="flex flex-wrap items-center gap-3 mb-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100/60">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 5.657a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Komoditas: {{ $row->lahan->komoditas ?? $row->komoditas }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                                            <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    
                                    <h3 class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2.5">Pesan Lampiran Pembeli</h3>
                                    <div class="bg-slate-50/60 p-4 rounded-2xl border border-slate-100 relative overflow-hidden">
                                        <p class="text-slate-700 text-sm leading-relaxed italic font-medium">
                                            "{{ $row->pesan ? $row->pesan : 'Tidak ada pesan spesifik yang dilampirkan oleh calon pembeli.' }}"
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="w-full lg:w-80 bg-slate-50/40 p-5 rounded-2xl border border-slate-100 flex flex-col justify-between gap-5">
                                <div>
                                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3.5">Profil Pemohon</h4>
                                    
                                    <div class="flex items-center gap-3 bg-white p-3 rounded-xl border border-slate-100 shadow-xs">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center font-bold text-base shadow-sm shrink-0">
                                            {{ strtoupper(substr($row->user->nama_lengkap ?? $row->nama_pembeli, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800 text-sm truncate">{{ $row->user->nama_lengkap ?? $row->nama_pembeli }}</p>
                                            <p class="text-xs text-slate-400 truncate mt-0.5">{{ $row->user->email ?? $row->email_pembeli }}</p>
                                        </div>
                                    </div>
                                    
                                    <a href="{{ url('/chat?tujuan=' . ($row->pembeli_id ?? $row->id_pembeli)) }}" class="mt-3.5 inline-flex items-center justify-center w-full py-2.5 bg-white border border-slate-200 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 transition-all duration-150 gap-1.5 shadow-xs">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        Hubungi via Chat
                                    </a>
                                </div>

                                <form action="{{ url('/peminat-lahan/update-status') }}" method="POST" class="border-t border-slate-200/60 pt-4">
                                    @csrf
                                    <input type="hidden" name="id_pengajuan" value="{{ $row->id_pengajuan ?? $row->id }}">
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Perbarui Status</label>
                                    
                                    <div class="flex gap-2">
                                        @php
                                            $currentStatus = $row->status_pengajuan ?? $row->status;
                                        @endphp
                                        <select name="status_baru" class="flex-1 text-xs px-2.5 py-2.5 border rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none bg-white font-bold transition duration-200
                                            {{ $currentStatus == 'Menunggu' ? 'text-amber-600 border-amber-200 bg-amber-50/10' : '' }}
                                            {{ $currentStatus == 'Dipilih' ? 'text-blue-600 border-blue-200 bg-blue-50/10' : '' }}
                                            {{ $currentStatus == 'Dikonfirmasi' ? 'text-emerald-600 border-emerald-200 bg-emerald-50/10' : '' }}
                                            {{ $currentStatus == 'Ditolak' ? 'text-rose-600 border-rose-200 bg-rose-50/10' : '' }}
                                        ">
                                            <option value="Menunggu" {{ $currentStatus == 'Menunggu' ? 'selected' : '' }}>⏳ Menunggu</option>
                                            <option value="Dipilih" {{ $currentStatus == 'Dipilih' ? 'selected' : '' }}>💬 Dipilih (Nego)</option>
                                            <option value="Dikonfirmasi" {{ $currentStatus == 'Dikonfirmasi' ? 'selected' : '' }}>🤝 Dikonfirmasi (Deal)</option>
                                            <option value="Ditolak" {{ $currentStatus == 'Ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                                        </select>
                                        
                                        <button type="submit" class="px-3.5 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.97] text-white text-xs font-bold rounded-xl transition-all duration-150 shadow-sm shadow-emerald-600/10 shrink-0 cursor-pointer">
                                            Simpan
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white p-12 rounded-[2rem] text-center border border-slate-100 shadow-sm max-w-md mx-auto mt-12 flex flex-col items-center">
                    <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-5 border border-emerald-100/40">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-1">Belum Ada Peminat</h3>
                    <p class="text-sm text-slate-400 max-w-sm mx-auto mb-2">Saat ini belum ada pembeli yang mengirimkan minat pada penawaran lahan Anda.</p>
                    <div class="text-xs text-emerald-600 font-semibold bg-emerald-50/60 py-2.5 px-4 rounded-xl mt-4 border border-emerald-100/50">
                        💡 Tips: Pastikan rentang proyeksi harga Anda bersaing!
                    </div>
                </div>
            @endif
            
        </div>
    </div>
</main>
@endsection