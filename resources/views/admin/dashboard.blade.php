@extends('layouts.app')

@section('content')

    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 pb-5 gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/60 mb-2">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Sistem Pusat
            </div>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Dashboard Ringkasan</h2>
            <p class="text-sm text-slate-500 mt-1">Performa platform dan metrik aktivitas pengguna real-time.</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 p-6 rounded-2xl shadow-sm mt-6">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">Export Data Ekosistem</h2>
        <div class="flex flex-wrap gap-3">

            <a href="{{ route('admin.export.users') }}"
                class="px-4 py-2 rounded-lg text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 transition flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export User (.csv)
            </a>

            <a href="{{ route('admin.export.produk') }}"
                class="px-4 py-2 rounded-lg text-sm font-medium bg-green-600 text-white hover:bg-green-700 transition flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export Produk (.csv)
            </a>

            <a href="{{ route('admin.export.lahan') }}"
                class="px-4 py-2 rounded-lg text-sm font-medium bg-yellow-500 text-white hover:bg-yellow-600 transition flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export Lahan (.csv)
            </a>

        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-6">
        <div class="bg-gradient-to-br from-emerald-50 via-emerald-50/30 to-white rounded-2xl border border-emerald-100 p-6 shadow-sm hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition duration-300 flex flex-col justify-between">
            <div>
                <p class="text-xs font-bold text-emerald-700/70 uppercase tracking-wider">Total Pembeli</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-2 tracking-tight">{{ number_format($total_pembeli, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-4 pt-3 border-t border-emerald-100 flex items-center text-xs text-emerald-600 font-semibold">
                <span>Pengguna Aktif</span>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 via-emerald-50/30 to-white rounded-2xl border border-emerald-100 p-6 shadow-sm hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition duration-300 flex flex-col justify-between">
            <div>
                <p class="text-xs font-bold text-emerald-700/70 uppercase tracking-wider">Total Petani</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-2 tracking-tight">{{ number_format($total_petani, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-4 pt-3 border-t border-emerald-100 flex items-center text-xs text-emerald-600 font-semibold">
                <span>Mitra Produksi</span>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 via-emerald-50/30 to-white rounded-2xl border border-emerald-100 p-6 shadow-sm hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition duration-300 flex flex-col justify-between">
            <div>
                <p class="text-xs font-bold text-emerald-700/70 uppercase tracking-wider">Gross Merchandise Value</p>
                <h3 class="text-2xl font-bold text-emerald-600 mt-2 tracking-tight">Rp {{ number_format($total_gmv, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-4 pt-3 border-t border-emerald-100 flex items-center text-xs text-slate-500 font-medium">
                <span>Akumulasi Transaksi</span>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 via-emerald-50/30 to-white rounded-2xl border border-emerald-100 p-6 shadow-sm hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition duration-300 flex flex-col justify-between">
            <div>
                <p class="text-xs font-bold text-emerald-700/70 uppercase tracking-wider">Katalog Produk</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-2 tracking-tight">{{ number_format($total_produk, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-4 pt-3 border-t border-emerald-100 flex items-center text-xs text-indigo-600 font-semibold">
                <span>Komoditas Terdaftar</span>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 mt-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Grafik Distribusi</p>
                <h3 class="text-lg font-bold text-slate-800 mt-0.5">Penjualan Terbanyak per Petani</h3>
                <p class="text-xs text-slate-400">Peringkat 6 besar berdasarkan kuantitas pesanan yang masuk.</p>
            </div>
            <div class="self-start sm:self-auto inline-flex items-center gap-1.5 rounded-full bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 border border-slate-200">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Sinkronisasi Otomatis
            </div>
        </div>

        @if(empty($chart_petani))
            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-12 text-center text-sm text-slate-400">
                Belum ada data pembelian produk per petani saat ini.
            </div>
        @else
            <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4">
                <div class="relative w-full h-[320px]">
                    <canvas id="adminPetaniChart"></canvas>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const adminChart = document.getElementById('adminPetaniChart');
            if (!adminChart) return;

            // Mengurai array dengan aman tanpa memicu error parsing token pada engine Blade
            const labels = @json(array_column($chart_petani, 'name'));
            const values = @json(array_column($chart_petani, 'count'));

            new Chart(adminChart, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Penjualan',
                        data: values,
                        backgroundColor: '#10b981',
                        hoverBackgroundColor: '#059669',
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 32
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            padding: 12,
                            backgroundColor: '#1e293b',
                            titleFont: { size: 13, weight: '600' },
                            bodyFont: { size: 12 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, color: '#94a3b8' },
                            grid: { color: '#f1f5f9' }
                        },
                        x: {
                            ticks: { color: '#64748b', font: { weight: '500' } },
                            grid: { display: false }
                        }
                    }
                }
            });
        });
    </script>

@endsection