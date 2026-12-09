@extends('layouts.app')

@section('content')
<div id="content-verifikasi-admin" class="space-y-6">
    
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Verifikasi Akun Petani</h2>
        <p class="opacity-70 mt-1 text-sm text-gray-600">Tinjau dan konfirmasi pendaftaran mitra produsen lahan baru sebelum masuk ekosistem digital.</p>
    </div>

    @if(session('msg'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 p-4 rounded-xl mb-6 text-sm font-medium flex items-center gap-2 shadow-sm">
            ✨ {{ session('msg') }}
        </div>
    @endif

    @if($data_petani->isEmpty())
        <div class="bg-amber-50 border border-amber-200 text-amber-800 p-6 rounded-2xl text-center shadow-sm">
            <div class="text-3xl mb-2">☕</div>
            <p class="font-semibold text-base">Semua Bersih!</p>
            <p class="text-sm opacity-80 mt-0.5">Tidak ada antrean pengajuan verifikasi petani untuk saat ini.</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($data_petani as $row)
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition duration-200">
            
            <div>
                <div class="flex items-center gap-3.5 mb-4">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-700 flex items-center justify-center rounded-2xl text-lg font-bold shrink-0 shadow-inner">
                        {{ strtoupper(substr($row->nama_lengkap, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="font-bold text-gray-800 truncate text-base" title="{{ $row->nama_lengkap }}">
                            {{ $row->nama_lengkap }}
                        </p>
                        <p class="text-xs text-gray-500 truncate" title="{{ $row->email }}">
                            {{ $row->email }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-between p-3 bg-amber-50 rounded-xl border border-amber-100 mb-5">
                    <span class="text-xs text-amber-700 font-semibold">Status Pendaftaran</span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 animate-pulse">
                        ⏳ Menunggu
                    </span>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <form action="{{ route('admin.verifikasi.tolak', $row->id) }}" method="POST" class="flex-1"
                      onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK akun pendaftaran dari {{ $row->nama_lengkap }}?')">
                    @csrf
                    <button type="submit" class="w-full text-center bg-gray-50 border border-gray-200 text-red-600 font-semibold py-2.5 rounded-xl hover:bg-red-50 hover:border-red-200 transition duration-150 text-sm flex items-center justify-center gap-1 cursor-pointer">
                        ✖ Tolak
                    </button>
                </form>

                <form action="{{ route('admin.verifikasi.setujui', $row->id) }}" method="POST" class="flex-1"
                      onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI akun pendaftaran dari {{ $row->nama_lengkap }}?')">
                    @csrf
                    <button type="submit" class="w-full text-center bg-emerald-600 text-white font-semibold py-2.5 rounded-xl hover:bg-emerald-700 shadow-sm hover:shadow transition duration-150 text-sm flex items-center justify-center gap-1 cursor-pointer">
                        ✔ Setujui
                    </button>
                </form>
            </div>

        </div>
        @endforeach

    </div>
</div>
@endsection