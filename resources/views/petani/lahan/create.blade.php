@extends('layouts.app') {{-- Ganti dengan nama master layout/header-sidebar proyek Laravel Anda --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;500;600;700;800&display=swap');
    
    #tambah-lahan-scope, #tambah-lahan-scope * {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
    }
</style>

<main id="tambah-lahan-scope" class="flex-1 flex flex-col h-full overflow-hidden bg-[#f8fafc] pt-10 md:pt-0">
    <header class="md:hidden bg-white border-b border-slate-100 p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold tracking-tight text-emerald-600 flex items-center gap-2">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 5.657a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            AgriConnect
        </h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-8">
        <div class="max-w-4xl mx-auto space-y-6">

            <div class="border-b border-slate-100 pb-5">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Daftarkan Lahan Baru</h2>
                <p class="text-sm text-slate-400 mt-1">Isi detail aset lahan komoditas Anda untuk proses kurasi investasi pendanaan bersama.</p>
            </div>

            {{-- MENAMPILKAN ERROR VALIDASI LARAVEL --}}
            @if ($errors->any())
                <div class="flex flex-col gap-2 bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-2xl mb-6 shadow-2xs">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <p class="text-sm font-semibold">{{ $error }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="bg-white rounded-[2rem] border border-emerald-100/30 shadow-xs p-6 md:p-8">
                <form action="{{ url('/lahan-saya/simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf {{-- Proteksi CSRF Token Laravel (Wajib) --}}
                    
                    <div>
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Informasi Inti Komoditas
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Komoditas / Tanaman <span class="text-rose-500">*</span></label>
                                <input type="text" name="komoditas" value="{{ old('komoditas') }}" placeholder="Contoh: Padi IR 64, Jagung Manis" required 
                                       class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl px-4 py-3 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Luas Cakupan Lahan <span class="text-rose-500">*</span></label>
                                <input type="text" name="luas_lahan" value="{{ old('luas_lahan') }}" placeholder="Contoh: 2 Hektar, 1500 m²" required 
                                       class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl px-4 py-3 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-50 pt-5">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Estimasi Waktu & Skema Keuangan
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Perkiraan Tanggal Panen <span class="text-rose-500">*</span></label>
                                <input type="date" name="estimasi_panen" value="{{ old('estimasi_panen') }}" required 
                                       class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl px-4 py-2.5 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Harga Minimum (Rp) <span class="text-rose-500">*</span></label>
                                <input type="number" name="harga_min" value="{{ old('harga_min') }}" placeholder="Minimal batas bawah" required 
                                       class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl px-4 py-3 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Harga Maksimum (Rp) <span class="text-rose-500">*</span></label>
                                <input type="number" name="harga_max" value="{{ old('harga_max') }}" placeholder="Maksimal batas atas" required 
                                       class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl px-4 py-3 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="bisa_nego" {{ old('bisa_nego', '1') == '1' ? 'checked' : '' }}
                                       class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500/20 focus:ring-offset-0 cursor-pointer">
                                <span class="text-xs font-bold text-slate-600">Buka opsi tawar-menawar harga (Dapat Dinegosiasikan)</span>
                            </label>
                        </div>
                    </div>

                    <div class="border-t border-slate-50 pt-5">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Geokurasi & Dokumentasi Visual Lahan
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Fisik Kompleks Lahan <span class="text-rose-500">*</span></label>
                                    <textarea name="alamat_lahan" placeholder="Tulis alamat jalan, blok, RT/RW, kelurahan, kecamatan secara detail" required rows="3"
                                              class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl px-4 py-3 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150 resize-none">{{ old('alamat_lahan') }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tautan URL Google Maps <span class="text-rose-500">*</span></label>
                                    <input type="url" name="link_gmaps" value="{{ old('link_gmaps') }}" placeholder="https://maps.google.com/..." required 
                                           class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl px-4 py-3 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150">
                                </div>
                            </div>
                            
                            <div class="flex flex-col">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Unggah Foto Sertifikasi / Kondisi Lahan <span class="text-rose-500">*</span></label>
                                <div class="flex-1 border-2 border-dashed border-slate-200 hover:border-emerald-500/50 rounded-[1.5rem] bg-slate-50/50 flex flex-col items-center justify-center p-4 text-center group relative transition duration-150">
                                    <svg class="w-8 h-8 text-slate-300 group-hover:text-emerald-500 transition duration-150 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="text-[11px] font-bold text-slate-600 block">Klik atau seret berkas foto ke sini</span>
                                    <span class="text-[10px] text-slate-400 font-medium block mt-0.5">Mendukung JPG, JPEG, PNG (Maks. 2MB)</span>
                                    <input type="file" name="foto_lahan" required 
                                           class="absolute inset-0 opacity-0 w-full h-full cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-50 pt-5">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Tambahan & Informasi Kontrak Kerja Lahan</label>
                        <textarea name="deskripsi" placeholder="Tulis deskripsi tambahan mengenai histori kesuburan tanah, irigasi, atau ketentuan negosiasi khusus..." rows="4"
                                  class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-xl px-4 py-3 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition duration-150">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                        <button type="submit"
                                class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white text-xs font-bold rounded-xl transition-all duration-150 shadow-sm shadow-emerald-600/10">
                            Ajukan Registrasi Lahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</main>
@endsection