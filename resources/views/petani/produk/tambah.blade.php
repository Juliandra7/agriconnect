@extends('layouts.app') {{-- Sesuaikan dengan nama file layout master Anda --}}

@section('content')
<main class="flex-1 flex flex-col min-h-screen bg-slate-50">
    <div class="flex-1 p-6 md:p-8">
        <div class="mx-auto max-w-3xl">
            
            <div class="mb-6 flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Tambah Produk Pasca-Panen</h2>
                    <p class="mt-1 text-sm text-slate-400">Unggah komoditas hasil panen terbaik Anda ke pasar.</p>
                </div>
                <a href="{{ url('/produk-saya') }}" class="text-emerald-600 text-sm font-semibold transition hover:text-emerald-700">&larr; Kembali</a>
            </div>

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-xl mb-5 space-y-1 shadow-2xs">
                    <p class="text-sm font-bold">❌ Mohon perbaiki kesalahan berikut:</p>
                    <ul class="list-disc list-inside text-xs font-medium opacity-90">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-xl mb-5">
                    <p class="text-sm font-semibold">{{ session('error') }}</p>
                </div>
            @endif

            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-xs md:p-8">
                <form action="{{ url('/produk-saya/simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf {{-- Proteksi Token Laravel Token --}}

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-gray-700">Nama Produk</label>
                        <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: Beras Menthik Wangi Organik" required 
                            class="w-full rounded-xl border border-gray-300 p-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-gray-700">Kategori</label>
                        <select name="kategori" required 
                            class="w-full rounded-xl border border-gray-300 bg-white p-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            <option value="">Pilih Kategori</option>
                            <option value="Beras & Biji-bijian" {{ old('kategori') == 'Beras & Biji-bijian' ? 'selected' : '' }}>Beras & Biji-bijian</option>
                            <option value="Sayuran" {{ old('kategori') == 'Sayuran' ? 'selected' : '' }}>Sayuran</option>
                            <option value="Buah-buahan" {{ old('kategori') == 'Buah-buahan' ? 'selected' : '' }}>Buah-buahan</option>
                            <option value="Umbi-umbian" {{ old('kategori') == 'Umbi-umbian' ? 'selected' : '' }}>Umbi-umbian</option>
                            <option value="Bumbu & Rempah" {{ old('kategori') == 'Bumbu & Rempah' ? 'selected' : '' }}>Bumbu & Rempah</option>
                            <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-sm font-semibold text-gray-700">Harga (Rupiah)</label>
                            <input type="number" name="harga" value="{{ old('harga') }}" placeholder="Contoh: 15000" min="1" required 
                                class="w-full rounded-xl border border-gray-300 p-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        
                        <div>
                            <label class="mb-1 block text-sm font-semibold text-gray-700">Jumlah Stok</label>
                            <input type="number" name="stok" value="{{ old('stok') }}" placeholder="Contoh: 100" min="0" required 
                                class="w-full rounded-xl border border-gray-300 p-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-semibold text-gray-700">Satuan</label>
                            <select name="satuan" required 
                                class="w-full rounded-xl border border-gray-300 bg-white p-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                <option value="Kg" {{ old('satuan') == 'Kg' ? 'selected' : '' }}>Kg (Kilogram)</option>
                                <option value="Gram" {{ old('satuan') == 'Gram' ? 'selected' : '' }}>Gram</option>
                                <option value="Ton" {{ old('satuan') == 'Ton' ? 'selected' : '' }}>Ton</option>
                                <option value="Pcs" {{ old('satuan') == 'Pcs' ? 'selected' : '' }}>Pcs / Ikat / Buah</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-gray-700">Foto Produk</label>
                        <div class="mt-1 flex justify-center rounded-xl border-2 border-dashed border-gray-300 px-6 pb-6 pt-5 transition hover:border-emerald-500 bg-slate-50/50">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4-4m4 24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex justify-center text-sm text-gray-600">
                                    <label class="relative cursor-pointer rounded-md font-bold text-emerald-600 focus-within:outline-none hover:text-emerald-500">
                                        <span>Unggah file foto</span>
                                        <input type="file" name="foto_produk" required class="sr-only" id="foto_input" accept="image/png, image/jpeg, image/jpg">
                                    </label>
                                </div>
                                <p class="text-xs text-gray-400">PNG, JPG, JPEG sampai 2MB</p>
                                <span id="nama_file_pilihan" class="mt-1 block text-xs font-bold text-emerald-600"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-gray-700">Deskripsi Produk</label>
                        <textarea name="deskripsi" rows="4" placeholder="Ceritakan detail produk Anda (misal: baru dipanen, tanpa pestisida, varietas beras, dll.)" 
                            class="w-full rounded-xl border border-gray-300 p-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full rounded-xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-xs duration-200 transition hover:bg-emerald-700 hover:shadow-md md:w-auto cursor-pointer">
                            Simpan & Publikasikan Produk
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</main>

<script>
    // Deteksi real-time perubahan nama file terpilih
    document.getElementById('foto_input').addEventListener('change', function(e){
        if(e.target.files.length > 0) {
            var fileName = e.target.files[0].name;
            document.getElementById('nama_file_pilihan').textContent = "File terpilih: " + fileName;
        }
    });
</script>
@endsection