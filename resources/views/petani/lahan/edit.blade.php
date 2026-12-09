@extends('layouts.app') {{-- Sesuaikan master layout Anda --}}

@section('content')
<main class="flex-1 flex flex-col min-h-screen bg-slate-50">
    <div class="flex-1 p-6 md:p-8">
        <div class="max-w-3xl mx-auto">
            
            <div class="mb-6 flex justify-between items-end">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Edit Listing Lahan</h2>
                    <p class="opacity-70 mt-1 text-sm text-gray-600">Perbarui informasi sisa luas lahan, komoditas tertanam, dan estimasi masa panen.</p>
                </div>
                <a href="{{ url('/lahan-saya') }}" class="text-emerald-600 text-sm font-semibold hover:text-emerald-700 transition duration-150">← Kembali</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded-xl mb-4 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded-xl mb-4 text-sm font-medium">
                    <ul>
                        @if(session('error')) <li>{{ session('error') }}</li> @endif
                        @foreach ($errors->all() as $error)
                            <li>❌ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                <form action="{{ route('lahan.update', $lahan->id) }}" method="POST" enctype="multipart/form-data" id="formEditLahan" onsubmit="return validasiEditLahan()" class="space-y-5">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis Komoditas <span class="text-red-500">*</span></label>
                            <input type="text" name="komoditas" id="komoditas" required value="{{ old('komoditas', $lahan->komoditas) }}"
                                   class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Luas Lahan <span class="text-red-500">*</span></label>
                            <input type="text" name="luas_lahan" id="luas_lahan" required value="{{ old('luas_lahan', $lahan->luas_lahan) }}"
                                   class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Estimasi Tanggal Panen <span class="text-red-500">*</span></label>
                        <input type="date" name="estimasi_panen" id="estimasi_panen" required value="{{ old('estimasi_panen', $lahan->estimasi_panen) }}"
                               class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Manajemen Foto Lahan</label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            @if(!empty($lahan->foto_lahan) && Storage::disk('public')->exists($lahan->foto_lahan))
                                <div class="relative group shrink-0">
                                    <img src="{{ asset('storage/' . $lahan->foto_lahan) }}" alt="Foto Lahan Saat Ini" class="h-24 w-36 object-cover rounded-xl border bg-white shadow-sm transition group-hover:scale-105 duration-200">
                                </div>
                            @else
                                <div class="h-24 w-36 bg-gray-200 rounded-xl flex items-center justify-center text-xs text-gray-400 font-medium shrink-0">Belum ada foto</div>
                            @endif
                            
                            <div class="flex-1 w-full">
                                <p class="text-xs text-gray-500 font-semibold mb-1">Ganti Foto Lahan (Opsional):</p>
                                <input type="file" name="foto_lahan" id="foto_input" accept="image/png, image/jpeg, image/jpg"
                                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer transition duration-150">
                                <p class="text-[11px] text-gray-400 mt-1">Format gambar diperbolehkan: PNG, JPG, JPEG (Maksimal 2MB). Kosongkan jika tidak diubah.</p>
                                <span id="nama_file_pilihan" class="mt-1 block text-xs font-semibold text-emerald-600"></span>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 my-2 pt-4">
                        <h3 class="text-base font-bold text-gray-800 tracking-wide">Estimasi Harga Penjualan</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Minimum (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" name="harga_min" id="harga_min" required value="{{ old('harga_min', round($lahan->harga_min)) }}"
                                   class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Maksimum (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" name="harga_max" id="harga_max" required value="{{ old('harga_max', round($lahan->harga_max)) }}"
                                   class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                        </div>
                    </div>

                    <div class="pt-1">
                        <label class="flex items-center text-sm font-medium text-gray-700 cursor-pointer select-none">
                            <input type="checkbox" name="bisa_nego" class="w-4 h-4 mr-2 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer" {{ old('bisa_nego', $lahan->bisa_nego) == 1 ? 'checked' : '' }}>
                            Tandai harga bisa dinegosiasikan dengan pembeli / tengkulak
                        </label>
                    </div>

                    <div class="border-t border-gray-100 my-2 pt-4">
                        <h3 class="text-base font-bold text-gray-800 tracking-wide">Lokasi & Deskripsi Tambahan</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap Lahan <span class="text-red-500">*</span></label>
                        <textarea name="alamat_lahan" id="alamat_lahan" rows="2" required placeholder="Masukkan alamat jelas lokasi lahan..."
                                  class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">{{ old('alamat_lahan', $lahan->alamat_lahan) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tautan Titik Google Maps <span class="text-red-500">*</span></label>
                        <input type="url" name="link_gmaps" id="link_gmaps" required value="{{ old('link_gmaps', $lahan->link_gmaps) }}" placeholder="https://maps.google.com/..."
                               class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi & Kondisi Lahan</label>
                        <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Ceritakan detail kondisi varietas tanaman..." 
                                  class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition duration-150">{{ old('deskripsi', $lahan->deskripsi) }}</textarea>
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
            var fileName = e.target.files[0].name;
            document.getElementById('nama_file_pilihan').textContent = "File baru dipilih: " + fileName;
        }
    });

    function validasiEditLahan() {
        const hargaMin = parseInt(document.getElementById('harga_min').value);
        const hargaMax = parseInt(document.getElementById('harga_max').value);
        const estimasiPanen = new Date(document.getElementById('estimasi_panen').value);
        const hariIni = new Date();
        hariIni.setHours(0,0,0,0);

        if (hargaMax < hargaMin) {
            alert('Harga Maksimum tidak boleh lebih kecil dari Harga Minimum!');
            document.getElementById('harga_max').focus();
            return false;
        }

        if (estimasiPanen < hariIni) {
            alert('Estimasi tanggal panen tidak boleh di masa lalu!');
            document.getElementById('estimasi_panen').focus();
            return false;
        }

        return true;
    }
</script>
@endsection