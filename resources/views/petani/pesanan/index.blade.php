@extends('layouts.app') {{-- Sesuaikan nama master template layout Anda --}}

@section('content')
<main class="flex-1 flex flex-col min-h-screen bg-[#f8fafc]">
    <div class="flex-1 p-4 md:p-8">
        <div class="max-w-6xl mx-auto space-y-6">
            
            <div class="border-b border-slate-100 pb-5">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Pesanan Masuk</h2>
                <p class="text-sm text-slate-400 mt-1">Pantau pembayaran, kelola kelayakan dokumen, serta perbarui status pengiriman komoditas.</p>
            </div>

            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-800 p-4 rounded-2xl mb-6 shadow-xs">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center gap-3 bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-2xl mb-6 shadow-xs">
                    <p class="text-sm font-semibold">❌ {{ session('error') }}</p>
                </div>
            @endif

            <div class="bg-white rounded-[2rem] border border-emerald-100/30 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-[11px] uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-4 px-6">ID / Tanggal</th>
                                <th class="py-4 px-6">Nama Pembeli</th>
                                <th class="py-4 px-6">Status Pembayaran</th>
                                <th class="py-4 px-6">Status Logistik</th>
                                <th class="py-4 px-6 text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs font-medium text-slate-600 divide-y divide-slate-50">
                            @forelse($pesanans as $row)
                                <tr class="hover:bg-emerald-50/10 transition duration-150">
                                    <td class="py-4 px-6">
                                        <span class="font-bold text-slate-800 text-sm">#{{ $row->id }}</span>
                                        <div class="text-[11px] text-slate-400 font-normal mt-0.5">
                                            {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d M Y') }}
                                        </div>
                                    </td>
                                    
                                    <td class="py-4 px-6">
                                        <span class="font-bold text-slate-800 text-sm">{{ $row->nama_pembeli }}</span>
                                    </td>
                                    
                                    <td class="py-4 px-6">
                                        @if($row->status_pembayaran == 'Sudah Dibayar' || $row->status_pembayaran == 'PAID')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                <span class="w-1 h-1 rounded-full bg-emerald-500"></span> PAID
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-100">
                                                <span class="w-1 h-1 rounded-full bg-amber-500"></span> UNPAID
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <td class="py-4 px-6">
                                        <form action="{{ url('/pesanan-masuk/update-status') }}" method="POST" class="inline-flex items-center">
                                            @csrf
                                            <input type="hidden" name="pesanan_id" value="{{ $row->id }}">
                                            <select name="status_pesanan" onchange="this.form.submit()" 
                                                    class="bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl px-3 py-1.5 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none cursor-pointer transition duration-150">
                                                <option value="Menunggu Konfirmasi" {{ $row->status_pesanan == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                                <option value="Diproses" {{ $row->status_pesanan == 'Diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                                <option value="Dikirim" {{ $row->status_pesanan == 'Dikirim' ? 'selected' : '' }}>Dalam Pengiriman</option>
                                                <option value="Selesai" {{ $row->status_pesanan == 'Selesai' ? 'selected' : '' }}>Pesanan Selesai</option>
                                            </select>
                                        </form>
                                    </td>
                                    
                                    <td class="py-4 px-6 text-center">
                                        <a href="{{ url('/pesanan-masuk/detail/'.$row->id) }}" 
                                           class="inline-flex items-center justify-center px-4 py-2 bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-200 transition duration-150 shadow-2xs">
                                            Periksa Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-16 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-14 h-14 bg-slate-50 text-slate-300 border border-slate-100 rounded-2xl flex items-center justify-center mb-4">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-base font-bold text-slate-800 mb-0.5">Belum Ada Pesanan</h3>
                                            <p class="text-xs text-slate-400 max-w-xs mx-auto">Riwayat pesanan masuk Anda masih kosong. Semua pesanan komoditas hasil panen akan terdata di sini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</main>
@endsection