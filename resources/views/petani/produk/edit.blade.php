@extends('layouts.app') {{-- Sesuaikan nama master layout dashboard Anda --}}

@section('content')
<main class="flex-1 flex flex-col min-h-screen bg-slate-50">
    <div class="flex-1 p-6 md:p-8">
        <div class="max-w-3xl mx-auto">
            
            <div class="mb-6 flex justify-between items-end">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Edit Produk Pasca-Panen</h2>
                    <p class="opacity-70 mt-1 text-sm text-gray-600">Perbarui kuantitas stok, penyesuaian harga, atau deskripsi komoditas Anda.</p>
                </div>
                <a href="{{ url('/produk-saya') }}" class="text-emerald-600 text-sm font-semibold hover:text-emerald-700 transition duration-150">← Kembali</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded-xl mb-4 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded-xl mb-4 text-sm font-medium">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>❌ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                <form action="{{ url('/produk-saya/update/' . $produk->id) }}" method="POST" enctype="multipart/form-data" id="formEditProduk" onsubmit="return validasiEditProduk()" class="space-y-5">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required 
                                   class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                            <select name="kategori" id="kategori" required class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition bg-white duration-150">
                                @foreach(['Beras & Biji-bijian', 'Sayuran', 'Buah-buahan', 'Umbi-umbian', 'Bumbu & Rempah', 'Lainnya'] as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori', $produk->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rupiah) <span class="text-red-500">*</span></label>
                            <input type="number" name="harga" id="harga" value="{{ old('harga', $produk->harga) }}" required min="1"
                                   class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Stok <span class="text-red-500">*</span></label>
                            <input type="number" name="stok" id="stok" value="{{ old('stok', $produk->stok) }}" required min="0"
                                   class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Satuan Jual <span class="text-red-500">*</span></label>
                            <select name="satuan" id="satuan" required class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition bg-white duration-150">
                                @foreach(['Kg' => 'Kg (Kilogram)', 'Gram' => 'Gram', 'Ton' => 'Ton', 'Ikat' => 'Ikat', 'Karung' => 'Karung', 'Pcs' => 'Pcs / Kemasan'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('satuan', $produk->satuan) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Manajemen Foto Produk</label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            @if(!empty($produk->foto_produk) && file_exists(public_path('uploads/' . $produk->foto_produk)))
                                <div class="relative group shrink-0">
                                    <img src="{{ asset('uploads/' . $produk->foto_produk) }}" alt="Foto Produk Sekarang" class="h-20 w-20 object-cover rounded-xl border bg-white shadow-sm transition group-hover:scale-105 duration-200">
                                </div>
                            @else
                                <div class="h-20 w-20 bg-gray-200 rounded-xl flex items-center justify-center text-xs text-gray-400 font-medium shrink-0">Belum ada foto</div>
                            @endif
                            
                            <div class="flex-1 w-full">
                                <p class="text-xs text-gray-500 font-semibold mb-1">Ganti File Gambar (Opsional):</p>
                                <input type="file" name="foto_produk" id="foto_input" accept="image/png, image/jpeg, image/jpg"
                                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer transition duration-150">
                                <p class="text-[11px] text-gray-400 mt-1">Format gambar diperbolehkan: PNG, JPG, JPEG (Maksimal 2MB). Kosongkan jika tidak ingin diubah.</p>
                                <span id="nama_file_pilihan" class="mt-1 block text-xs font-semibold text-emerald-600"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi & Keterangan Produk</label>
                        <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Jelaskan detail produk Anda (contoh: kondisi kesegaran, varietas produk, masa penyimpanan)..." 
                                  class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="w-full md:w-auto bg-emerald-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-emerald-700 shadow-md hover:shadow-lg transition duration-200">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('foto_input').addEventListener('change', function(e){
    if(e.target.files.length > 0) {
        var file = e.target.files[0];
        var fileName = file.name;
        var fileSize = file.size;
        var idxDot = fileName.lastIndexOf(".") + 1;
        var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
        
        if (extFile !== "jpg" && extFile !== "jpeg" && extFile !== "png") {
            alert('Hanya file foto dengan ekstensi JPG, JPEG, atau PNG yang diperbolehkan!');
            this.value = ""; 
            document.getElementById('nama_file_pilihan').textContent = "";
            return;
        }

        if (fileSize > 2097152) {
            alert('Ukuran berkas gambar terlalu besar! Maksimal adalah 2MB.');
            this.value = ""; 
            document.getElementById('nama_file_pilihan').textContent = "";
            return;
        }

        document.getElementById('nama_file_pilihan').textContent = "File baru dipilih: " + fileName;
    }
});

function validasiEditProduk() {
    const harga = parseInt(document.getElementById('harga').value);
    const stok = parseInt(document.getElementById('stok').value);
    const namaProduk = document.getElementById('nama_produk').value.trim();

    if(namaProduk === "") {
        alert('Nama Produk tidak boleh kosong!');
        return false;
    }

    if (harga <= 0) {
        alert('Harga jual produk harus bernilai lebih dari 0!');
        document.getElementById('harga').focus();
        return false;
    }

    if (stok < 0) {
        alert('Jumlah kuantitas stok tidak boleh kurang dari 0!');
        document.getElementById('stok').focus();
        return false;
    }

    return true;
}
</script>
@endsection