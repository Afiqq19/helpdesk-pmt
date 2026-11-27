@extends('layouts.app')

@section('title', 'Executive Dashboard - Manager PMT')
@section('page_title', 'Executive Overview')
@section('page_subtitle', 'Analitik kinerja penanganan kendala dan utilisasi teknisi real-time')

@section('content')
<!-- TOP KPI METRICS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    
    <!-- TOTAL TIKET -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition relative overflow-hidden group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Laporan</p>
                <h3 class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalTickets }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl border border-blue-100 shadow-inner group-hover:scale-105 transition-transform">
                <i class="fas fa-ticket"></i>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-blue-600 font-bold bg-blue-50 px-2 py-0.5 rounded-full text-[10px]">Semua Masalah</span>
            <span class="text-slate-400 text-[11px]">Akumulasi Total</span>
        </div>
    </div>

    <!-- TIKET SELESAI -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition relative overflow-hidden group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tiket Selesai</p>
                <h3 class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $completedTickets }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl border border-emerald-100 shadow-inner group-hover:scale-105 transition-transform">
                <i class="fas fa-circle-check"></i>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded-full text-[10px]">Approved SPV</span>
            <span class="text-slate-400 text-[11px]">Tuntas Penuh</span>
        </div>
    </div>

    <!-- TIKET BERJALAN -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition relative overflow-hidden group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sedang Diproses</p>
                <h3 class="text-3xl font-extrabold text-amber-600 mt-1">{{ $processTickets }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl border border-amber-100 shadow-inner group-hover:scale-105 transition-transform">
                <i class="fas fa-arrows-rotate"></i>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-amber-700 font-bold bg-amber-50 px-2 py-0.5 rounded-full text-[10px] animate-pulse">Monitoring</span>
            <span class="text-slate-400 text-[11px]">Dalam Penanganan</span>
        </div>
    </div>

    <!-- TINGKAT KEBERHASILAN -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition relative overflow-hidden group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tingkat Efektivitas</p>
                <h3 class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $successRate }}%</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl border border-indigo-100 shadow-inner group-hover:scale-105 transition-transform">
                <i class="fas fa-chart-pie"></i>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100">
            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-2 rounded-full" style="width: {{ $successRate }}%"></div>
            </div>
        </div>
    </div>

</div>

<!-- CHARTS GRID -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- TREN HARIAN (AREA CHART) -->
    <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-extrabold text-base text-slate-900 tracking-tight">Tren Laporan Kerusakan</h3>
                <p class="text-xs text-slate-400">Volume pengaduan harian dalam 7 hari terakhir</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/60">
                <i class="fas fa-chart-line mr-1"></i> Real-time
            </span>
        </div>
        
        <div id="trendChart" 
             data-dates="{{ json_encode($chartDate ?? []) }}" 
             data-counts="{{ json_encode($chartCount ?? []) }}"
             class="w-full h-80">
        </div>
    </div>

    <!-- TOP LOKASI (DONUT CHART) -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900 tracking-tight">Sebaran Titik Kerusakan</h3>
                    <p class="text-xs text-slate-400">5 lokasi dengan laporan terbanyak</p>
                </div>
            </div>
            <div id="locationChart" 
                 data-labels="{{ json_encode($locationLabels ?? []) }}"
                 data-series="{{ json_encode($locationData ?? []) }}"
                 class="w-full flex justify-center py-2">
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 text-center">
            <span class="text-[11px] text-slate-400">Data otomatis terdistribusi sesuai laporan masuk</span>
        </div>
    </div>

</div>

<!-- TOP PERFORMANCE TEKNISI LEADERBOARD -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-3">
        <div>
            <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                <i class="fas fa-award text-amber-500"></i> Peringkat Kinerja Teknisi
            </h3>
            <p class="text-xs text-slate-400 mt-0.5">Urutan berdasarkan total tiket yang telah tuntas & disetujui (Approved)</p>
        </div>
        <a href="{{ route('manager.report') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 transition">
            <i class="fas fa-file-lines text-xs text-slate-400"></i>
            <span>Buka Laporan Penuh</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-6 py-3.5 w-20 text-center">Peringkat</th>
                    <th class="px-6 py-3.5">Nama Teknisi</th>
                    <th class="px-6 py-3.5">Unit Penugasan</th>
                    <th class="px-6 py-3.5 text-center">Tiket Selesai</th>
                    <th class="px-6 py-3.5 w-1/4">Kontribusi Tim</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($topTechnicians as $index => $tech)
                @php
                    $percentage = $totalTickets > 0 ? round(($tech->finished_count / $totalTickets) * 100) : 0;
                @endphp
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4 text-center font-bold">
                        @if($index == 0)
                            <span class="w-7 h-7 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mx-auto text-xs shadow-xs font-extrabold">🥇</span>
                        @elseif($index == 1)
                            <span class="w-7 h-7 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center mx-auto text-xs shadow-xs font-extrabold">🥈</span>
                        @elseif($index == 2)
                            <span class="w-7 h-7 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center mx-auto text-xs shadow-xs font-extrabold">🥉</span>
                        @else
                            <span class="text-slate-400 font-bold">#{{ $index + 1 }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-sky-500 to-blue-600 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                                {{ substr($tech->name, 0, 2) }}
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 block">{{ $tech->name }}</span>
                                <span class="text-[11px] text-slate-400">{{ $tech->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/60">
                            {{ $tech->unit ?? 'Teknisi Lapangan' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-base font-extrabold text-slate-900 font-mono">{{ $tech->finished_count }}</span>
                        <span class="text-[10px] text-slate-400 block">Tiket</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-blue-600 w-9 text-right font-mono">{{ $percentage }}%</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                        <i class="fas fa-toolbox text-2xl mb-2 text-slate-300"></i>
                        <p class="text-xs font-medium">Belum ada data pengerjaan teknisi pada periode ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    var trendEl = document.getElementById('trendChart');
    var locEl = document.getElementById('locationChart');

    if (trendEl) {
        var chartDate = JSON.parse(trendEl.getAttribute('data-dates') || '[]');
        var chartCount = JSON.parse(trendEl.getAttribute('data-counts') || '[]');

        var optionsTrend = {
            series: [{ name: "Tiket Masuk", data: chartCount }],
            chart: { height: 320, type: 'area', toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif' },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: { categories: chartDate, axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { colors: '#94a3b8', fontSize: '11px', fontWeight: 600 } } },
            yaxis: { labels: { style: { colors: '#94a3b8', fontSize: '11px' } } },
            colors: ['#2563EB'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.05, stops: [0, 100] } },
            grid: { borderColor: '#F1F5F9', strokeDashArray: 4 }
        };
        new ApexCharts(trendEl, optionsTrend).render();
    }

    if (locEl) {
        var locLabels = JSON.parse(locEl.getAttribute('data-labels') || '[]');
        var locData = JSON.parse(locEl.getAttribute('data-series') || '[]');
        if (locData.length === 0) { locLabels = ['Belum ada data']; locData = [1]; }

        var optionsLoc = {
            series: locData,
            labels: locLabels,
            chart: { type: 'donut', height: 280, fontFamily: 'Plus Jakarta Sans, sans-serif' },
            colors: ['#2563EB', '#8B5CF6', '#F59E0B', '#10B981', '#EF4444'],
            plotOptions: { 
                pie: { 
                    donut: { 
                        size: '72%', 
                        labels: { 
                            show: true, 
                            total: { 
                                show: true, 
                                label: 'Total Tiket', 
                                color: '#94A3B8',
                                fontSize: '12px',
                                fontWeight: 600
                            } 
                        } 
                    } 
                } 
            },
            dataLabels: { enabled: false },
            stroke: { show: true, width: 2, colors: ['#fff'] },
            legend: { position: 'bottom', fontSize: '11px' }
        };
        new ApexCharts(locEl, optionsLoc).render();
    }
</script>
@endpush
