<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Dashboard - Pelindo</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .sidebar-gradient { background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); }
        .nav-item-active { background: linear-gradient(90deg, rgba(59,130,246,0.1) 0%, rgba(59,130,246,0) 100%); border-left: 4px solid #3b82f6; color: #3b82f6; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-800">

    <aside class="w-64 sidebar-gradient text-white flex flex-col shadow-2xl hidden md:flex transition-all duration-300 z-20">
        <div class="h-20 flex items-center px-6 border-b border-slate-700/50">
            <div class="flex items-center gap-3">
                <div class="bg-white p-2 rounded-lg shadow-lg shadow-white/30">
                    <img src="{{ asset('images/pelindo_logo.png') }}" class="h-8" alt="Logo">
                    <i class="fas fa-chart-line text-white text-lg hidden"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg tracking-wide leading-none">EXECUTIVE</h1>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest mt-1">Monitoring</p>
                </div>
            </div>
        </div>

        <div class="flex-1 py-6 space-y-2 overflow-y-auto">
            <p class="px-6 text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Main Menu</p>
            
            <a href="{{ route('manager.dashboard') }}" class="nav-item-active flex items-center px-6 py-3 text-sm font-medium transition-all group">
                <i class="fas fa-home w-6 group-hover:text-blue-400 transition-colors"></i> Dashboard
            </a>
            
            <a href="{{ route('manager.report') }}" class="flex items-center px-6 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all group border-l-4 border-transparent hover:border-slate-600">
                <i class="fas fa-file-invoice w-6 group-hover:text-blue-400 transition-colors"></i> Laporan
            </a>
        </div>

        <div class="p-4 border-t border-slate-700/50 bg-slate-900/50">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="flex items-center gap-3 text-sm text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all w-full px-4 py-3 rounded-lg group">
                    <i class="fas fa-sign-out-alt group-hover:-translate-x-1 transition-transform"></i> Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F1F5F9]">
        
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex justify-between items-center px-8 sticky top-0 z-10 shadow-sm">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Overview Kinerja</h2>
                <p class="text-xs text-slate-500 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    Live Data Update: {{ now()->format('d M Y') }}
                </p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-blue-600 font-bold uppercase tracking-wider bg-blue-50 px-2 py-0.5 rounded-full inline-block">Manager Operasional</p>
                </div>
                <div class="w-11 h-11 rounded-full p-0.5 bg-gradient-to-tr from-blue-500 to-purple-500 shadow-md">
                    <div class="w-full h-full rounded-full bg-white p-0.5 overflow-hidden">
                        @if(Auth::user()->avatar && Storage::disk('public')->exists(Auth::user()->avatar))
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0f172a&color=fff" class="w-full h-full object-cover">
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border-b-4 border-indigo-500 hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Tiket</p>
                            <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $totalTickets }}</h3>
                        </div>
                        <div class="bg-indigo-100 p-3 rounded-xl text-indigo-600 shadow-sm">
                            <i class="fas fa-ticket-alt text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-50 flex items-center gap-2 text-xs">
                        <span class="text-green-600 font-bold bg-green-50 px-2 py-0.5 rounded flex items-center gap-1">
                            <i class="fas fa-arrow-up"></i> Data
                        </span>
                        <span class="text-slate-400">Akumulasi Bulan Ini</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border-b-4 border-green-500 hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Selesai</p>
                            <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $completedTickets }}</h3>
                        </div>
                        <div class="bg-green-100 p-3 rounded-xl text-green-600 shadow-sm">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-50 flex items-center gap-2 text-xs">
                        <span class="text-green-600 font-bold">Approved</span>
                        <span class="text-slate-400">Sudah tuntas</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border-b-4 border-orange-500 hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Proses</p>
                            <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $processTickets }}</h3>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-xl text-orange-600 shadow-sm">
                            <i class="fas fa-tools text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-50 flex items-center gap-2 text-xs">
                        <span class="text-orange-600 font-bold animate-pulse">Berjalan</span>
                        <span class="text-slate-400">Perlu pantauan</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border-b-4 border-blue-500 hover:-translate-y-1 transition-transform duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Success Rate</p>
                            <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $successRate }}%</h3>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-xl text-blue-600 shadow-sm">
                            <i class="fas fa-chart-pie text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-50 flex items-center gap-2 text-xs">
                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                            <div class="bg-blue-500 h-1.5 rounded-full" style="width: <?php echo $successRate; ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Tren Laporan Masuk</h3>
                            <p class="text-xs text-slate-400">Data 7 hari terakhir</p>
                        </div>
                        </div>
                    
                    <div id="trendChart" 
                         data-dates="{{ json_encode($chartDate ?? []) }}" 
                         data-counts="{{ json_encode($chartCount ?? []) }}"
                         class="w-full h-80">
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-lg text-slate-800 mb-1">Top Lokasi Masalah</h3>
                        <p class="text-xs text-slate-400 mb-6">Distribusi tiket berdasarkan area</p>
                    </div>
                    
                    <div id="locationChart" 
                         data-labels="{{ json_encode($locationLabels ?? []) }}"
                         data-series="{{ json_encode($locationData ?? []) }}"
                         class="w-full flex justify-center">
                    </div>

                    <div class="mt-4 text-center">
                        <div class="inline-flex items-center gap-2 bg-slate-50 px-3 py-1 rounded-full border border-slate-100">
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                            <span class="text-xs text-slate-500">Area Kritis</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-slate-50 to-white">
                    <div>
                        <h3 class="font-bold text-slate-800 text-lg flex items-center gap-2">
                            <i class="fas fa-trophy text-yellow-500"></i> Top Performance Teknisi
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Peringkat berdasarkan tiket yang diselesaikan (Approved)</p>
                    </div>
                    <span class="bg-blue-50 text-blue-600 text-xs px-3 py-1 rounded-full font-bold border border-blue-100">Periode Ini</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-xs tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="p-4 pl-6 w-16">Rank</th>
                                <th class="p-4">Teknisi</th>
                                <th class="p-4">Role</th>
                                <th class="p-4 text-center">Tiket Selesai</th>
                                <th class="p-4 text-center w-1/4">Efektivitas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($topTechnicians as $index => $tech)
                            @php
                                $percentage = $totalTickets > 0 ? round(($tech->finished_count / $totalTickets) * 100) : 0;
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="p-4 pl-6 font-bold text-center">
                                    @if($index == 0) <div class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center mx-auto shadow-sm">🥇</div>
                                    @elseif($index == 1) <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center mx-auto shadow-sm">🥈</div>
                                    @elseif($index == 2) <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center mx-auto shadow-sm">🥉</div>
                                    @else <span class="text-slate-400">#{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                                            {{ substr($tech->name, 0, 2) }}
                                        </div>
                                        <span class="font-bold text-slate-700 group-hover:text-blue-600 transition">{{ $tech->name }}</span>
                                    </div>
                                </td>
                                <td class="p-4 text-xs">
                                    <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded border border-slate-200 uppercase font-bold text-[10px]">{{ $tech->role }}</span>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="font-bold text-slate-800 text-lg">{{ $tech->finished_count }}</span>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden shadow-inner">
                                            <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-2 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-blue-600">{{ $percentage }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script>
        var trendEl = document.getElementById('trendChart');
        var locEl = document.getElementById('locationChart');

        // Parse Data dari HTML Attribute
        var chartDate = JSON.parse(trendEl.getAttribute('data-dates'));
        var chartCount = JSON.parse(trendEl.getAttribute('data-counts'));
        var locLabels = JSON.parse(locEl.getAttribute('data-labels'));
        var locData = JSON.parse(locEl.getAttribute('data-series'));

        // Config Grafik Tren
        var optionsTrend = {
            series: [{ name: "Tiket Masuk", data: chartCount }],
            chart: { height: 320, type: 'area', toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif' },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: { categories: chartDate, axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { colors: '#94a3b8', fontSize: '12px' } } },
            yaxis: { labels: { style: { colors: '#94a3b8' } } },
            colors: ['#3b82f6'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 100] } },
            grid: { borderColor: '#f1f5f9', strokeDashArray: 4 }
        };
        if(trendEl) new ApexCharts(trendEl, optionsTrend).render();

        // Config Grafik Lokasi
        if (locData.length === 0) { locLabels = ['Tidak ada data']; locData = [1]; }
        var optionsLoc = {
            series: locData,
            labels: locLabels,
            chart: { type: 'donut', height: 320, fontFamily: 'Plus Jakarta Sans, sans-serif' },
            colors: ['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981', '#ef4444'],
            plotOptions: { pie: { donut: { size: '75%', labels: { show: true, total: { show: true, label: 'Total Tiket', color: '#94a3b8' } } } } },
            dataLabels: { enabled: false },
            stroke: { show: true, width: 2, colors: ['#fff'] },
            legend: { position: 'bottom' }
        };
        if(locEl) new ApexCharts(locEl, optionsLoc).render();
    </script>

</body>
</html>