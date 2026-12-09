@extends('layouts.app') {{-- Pastikan ini sesuai dengan layout utama AgriConnect Anda --}}

@section('content')
<main class="flex-1 flex flex-col h-full overflow-hidden bg-cream">
    <header class="md:hidden bg-white shadow-sm p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-serif text-leaf font-bold">🌱 AgriConnect</h1>
    </header>

    <div class="flex-1 overflow-y-auto p-6 md:p-8">
        <div class="max-w-4xl mx-auto">
            
            <div class="mb-8">
                <a href="{{ route('pembeli.keranjang') }}" class="text-leaf text-sm font-semibold hover:underline mb-2 inline-block">&larr; Kembali ke Keranjang</a>
                <h2 class="text-3xl font-serif font-bold text-soil">Checkout Pesanan</h2>
                <p class="opacity-70 mt-1 text-sm">Lengkapi detail pengiriman dan pembayaran Anda.</p>
            </div>

            {{-- Alert Notifikasi Error Gagal Pembelian --}}
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            {{-- 🟢 FORM UTAMA: Membungkus seluruh grid agar TIDAK ADA data yang tertinggal saat disubmit --}}
            <form id="formCheckout" method="POST" action="{{ route('pembeli.checkout.proses') }}">
                @csrf

                {{-- 🛠️ PERBAIKAN: Validasi tipe data array hidden input agar mencegah hilangnya id produk terpilih --}}
                @if(isset($selected_ids) && is_array($selected_ids))
                    @foreach ($selected_ids as $selected_id)
                        <input type="hidden" name="selected_ids[]" value="{{ $selected_id }}">
                    @endforeach
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    {{-- Sisi Kiri: Alamat dan Metode Pembayaran --}}
                    <div class="lg:col-span-2 space-y-6">
                        
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                            <h3 class="font-bold text-soil text-lg mb-4 flex items-center gap-2">📍 Alamat Pengiriman</h3>
                            <textarea name="alamat_tujuan" rows="4" required placeholder="Tuliskan alamat lengkap (Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kota/Kabupaten, Kode Pos)..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-1 focus:ring-leaf focus:border-leaf outline-none text-sm">{{ old('alamat_tujuan', $alamat_default) }}</textarea>
                            <p class="text-xs text-gray-500 mt-2">Pastikan alamat terisi lengkap agar petani mudah dalam mengirimkan pesanan.</p>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                            <h3 class="font-bold text-soil text-lg mb-4 flex items-center gap-2">💳 Metode Pembayaran</h3>
                            
                            <div class="space-y-3">
                                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition border-leaf bg-mist">
                                    <input type="radio" name="metode_pembayaran" value="Transfer Bank" checked class="w-4 h-4 text-leaf focus:ring-leaf">
                                    <div class="ml-3">
                                        <span class="block text-sm font-bold text-soil">Transfer Bank (Virtual Account)</span>
                                        <span class="block text-xs text-gray-500">Mendukung BCA, Mandiri, BNI, BRI.</span>
                                    </div>
                                </label>
                                
                                <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                    <input type="radio" name="metode_pembayaran" value="COD" class="w-4 h-4 text-leaf focus:ring-leaf">
                                    <div class="ml-3">
                                        <span class="block text-sm font-bold text-soil">Cash on Delivery (COD)</span>
                                        <span class="block text-xs text-gray-500">Bayar di tempat saat pesanan tiba.</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                    </div>

                    {{-- Sisi Kanan: Ringkasan & Tombol Submit --}}
                    <div class="w-full">
                        <div class="bg-white rounded-2xl shadow-sm border border-wheat p-6 sticky top-6">
                            <h3 class="font-bold text-soil text-lg mb-4 pb-3 border-b border-gray-100">Ringkasan Pesanan</h3>
                            
                            <div class="space-y-4 mb-4">
                                @foreach($items as $item)
                                    <div class="flex justify-between items-start text-sm">
                                        <div class="flex-1 pr-4">
                                            <p class="font-semibold text-soil line-clamp-1">{{ $item->nama_produk }}</p>
                                            <p class="text-xs text-gray-500">{{ $item->jumlah }} {{ $item->satuan }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                                        </div>
                                        <span class="font-bold text-soil">Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-4 border-t border-gray-100 mb-6 space-y-2">
                                <div class="flex justify-between items-center text-sm text-gray-600">
                                    <span>Subtotal</span>
                                    <span>Rp {{ number_format($total_belanja, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center text-sm text-gray-600">
                                    <span>Biaya Layanan</span>
                                    <span>Gratis</span>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-200 mb-6 flex justify-between items-center">
                                <span class="font-bold text-soil text-lg">Total Bayar</span>
                                <span class="font-bold text-leaf text-xl">Rp {{ number_format($total_belanja, 0, ',', '.') }}</span>
                            </div>

                            {{-- Tombol submit dipastikan mengirim form 'formCheckout' --}}
                            <button type="submit" form="formCheckout" class="block w-full text-center px-4 py-3 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 active:scale-[0.98] transition shadow-sm text-lg">
                                Buat Pesanan
                            </button>
                        </div>
                    </div>

                </div>
            </form> {{-- 🔴 Batas akhir form diletakkan di paling bawah setelah grid selesai --}}

        </div>
    </div>
</main>
@endsection