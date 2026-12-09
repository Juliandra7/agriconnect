@extends('layouts.app')

@section('title', 'Detail Lahan Pre-Panen')

@section('content')
<main class="flex-1 p-6 bg-gray-100">

    <a href="{{ route('pembeli.cari-lahan') }}" class="text-green-600 mb-4 inline-block">
        ← Kembali
    </a>

    {{-- ALERT NOTIFIKASI BAWAAN LARAVEL SESSION --}}
    @if(session('success_notif'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success_notif') }}
        </div>
    @endif

    @if(session('error_notif'))
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            {{ session('error_notif') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white p-6 rounded shadow">

            {{-- DETEKSI PATH GAMBAR FLEKSIBEL --}}
            <img src="{{ Str::startsWith($data->foto_lahan, ['http://', 'https://']) ? $data->foto_lahan : (Str::startsWith($data->foto_lahan, 'uploads/') ? asset($data->foto_lahan) : (Str::startsWith($data->foto_lahan, 'uploads/') ? asset($data->foto_lahan) : asset('uploads/' . $data->foto_lahan))) }}" 
                 class="w-full h-60 object-cover rounded mb-4">

            <h2 class="text-xl font-bold">{{ $data->komoditas }}</h2>

            <p class="text-gray-600 mt-2">{{ $data->deskripsi }}</p>

            <div class="mt-4 space-y-2 text-sm">
                <p><b>Luas:</b> {{ $data->luas_lahan }}</p>
                <p><b>Panen:</b> {{ \Carbon\Carbon::parse($data->estimasi_panen)->translatedFormat('d M Y') }}</p>
                <p><b>Alamat:</b> {{ $data->alamat_lahan }}</p>
                <div class="mt-2">
                    <a href="{{ $data->link_gmaps }}" target="_blank"
                       class="inline-block bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                        📍 Lihat di Google Maps
                    </a>
                </div>
                <p><b>Harga:</b> Rp {{ number_format($data->harga_min, 0, ',', '.') }} - Rp {{ number_format($data->harga_max, 0, ',', '.') }}</p>
            </div>

        </div>

        <div class="bg-white p-6 rounded shadow">

            <h3 class="font-bold mb-2">Petani</h3>
            <p>{{ $data->nama_petani }}</p>
            <p class="text-sm text-gray-500">{{ $data->email_petani }}</p>

            <hr class="my-4">

            @if($sudah)
                <div class="bg-yellow-100 p-3 rounded text-sm">
                    Anda sudah mengajukan minat.<br>
                    Status: <b>{{ $status }}</b>
                </div>
            @else
                {{-- FORM MENGEPOST KE ROUTE LARAVEL --}}
                <form action="{{ route('pembeli.proses-minat', $id) }}" method="POST">
                    @csrf {{-- Token keamanan wajib Laravel --}}

                    <textarea name="pesan_singkat" required
                              class="w-full border p-2 rounded mb-3"
                              placeholder="Tulis pesan ke petani..."></textarea>

                    <button type="submit"
                            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-150">
                        Ajukan Minat
                    </button>
                </form>
            @endif

        </div>

    </div>

</main>
@endsection