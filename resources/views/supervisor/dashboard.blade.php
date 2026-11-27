<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard - PMT</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        .header-gradient { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        
        .group:hover .group-hover\:block { display: block; animation: fadeIn 0.2s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        .animate-spin-slow { animation: spin 3s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .timeline-step { z-index: 10; transition: all 0.3s; }
        .timeline-line { position: absolute; top: 50%; transform: translateY(-50%); height: 3px; width: 100%; z-index: 0; transition: all 0.3s; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen pb-10 text-slate-800">

    <nav class="header-gradient text-white shadow-xl sticky top-0 z-40 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-4">
                    <div class="bg-white/10 p-2.5 rounded-xl border border-white/10 backdrop-blur-sm shadow-lg">
                        <img src="{{ asset('images/pelindo_logo.png') }}" class="h-9 w-auto" alt="Logo">
                    </div>
                    <div>
                        <h1 class="font-bold text-xl tracking-tight leading-none text-white">SUPERVISOR PANEL</h1>
                        <p class="text-[10px] text-slate-300 uppercase tracking-widest font-medium opacity-90">Control & Audit Center</p>
                    </div>
                </div>
                
                <div class="relative group cursor-pointer py-2">
                    <div class="flex items-center gap-4 bg-white/5 hover:bg-white/10 px-4 py-2 rounded-full transition border border-white/5">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-semibold text-white">{{ Auth::user()->name ?? 'Supervisor' }}</p>
                            <div class="flex items-center justify-end gap-1.5">
                                <span class="relative flex h-2 w-2">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                </span>
                                <p class="text-[10px] text-emerald-300 font-bold tracking-wide">ONLINE</p>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-full border-2 border-white/20 p-0.5 overflow-hidden shadow-md bg-white/10">
                            @if(Auth::user()->avatar && Storage::disk('public')->exists(Auth::user()->avatar))
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover rounded-full">
                            @else
                                <div class="w-full h-full bg-indigo-600 flex items-center justify-center text-white font-bold rounded-full text-sm">
                                    {{ substr(Auth::user()->name ?? 'SP', 0, 2) }}
                                </div>
                            @endif
                        </div>
                        <i class="fas fa-chevron-down text-slate-400 text-xs"></i>
                    </div>

                    <div class="absolute right-0 mt-2 w-60 bg-white rounded-xl shadow-2xl py-2 hidden group-hover:block z-50 border border-slate-100 transform origin-top-right transition-all">
                        <a href="{{ route('profile.edit') }}" class="block px-5 py-3 text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition flex items-center gap-3">
                            <i class="fas fa-user-circle text-lg w-5 text-slate-400"></i> <span>Profil Saya</span>
                        </a>
                        <div class="border-t border-slate-50 my-1"></div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="button" onclick="confirmLogout()" class="w-full text-left px-5 py-3 text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-3">
                                <i class="fas fa-sign-out-alt text-lg w-5"></i> <span>Keluar Aplikasi</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        
        @if(session('success')) <div id="flash-success" data-message="{{ session('success') }}"></div> @endif
        @if(session('error')) <div id="flash-error" data-message="{{ session('error') }}"></div> @endif

        <div class="flex flex-col md:flex-row justify-between items-end gap-6">
            <div>
                <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Dashboard Monitoring</h2>
                <p class="text-slate-500 mt-1.5 text-sm">Selamat datang, pantau kinerja tim dan validasi tiket hari ini.</p>
            </div>
            <div>
                <a href="{{ route('spv.export_pdf') }}" target="_blank" class="group bg-white border border-slate-200 text-slate-700 px-6 py-3 rounded-xl shadow-sm hover:shadow-lg hover:border-indigo-200 hover:text-indigo-600 transition-all font-bold flex items-center gap-2.5 text-sm">
                    <i class="fas fa-file-pdf text-lg group-hover:scale-110 transition-transform text-red-500"></i>
                    <span>Export Laporan PDF</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="space-y-8 lg:col-span-2">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 card-hover relative overflow-hidden group">
                        <div class="absolute right-0 top-0 w-32 h-32 bg-amber-50 rounded-full -mr-10 -mt-10 transition-transform group-hover:scale-110"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="bg-amber-100 p-2 rounded-lg text-amber-600 shadow-sm"><i class="fas fa-hourglass-half"></i></div>
                                <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Menunggu Approval</p>
                            </div>
                            <h3 class="text-4xl font-extrabold text-slate-800">{{ $pendingTickets->count() }}</h3>
                            <span class="text-xs font-semibold {{ $pendingTickets->count() > 0 ? 'text-amber-600' : 'text-slate-400' }} mt-2 block flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full {{ $pendingTickets->count() > 0 ? 'bg-amber-500 animate-pulse' : 'bg-slate-300' }}"></span>
                                {{ $pendingTickets->count() > 0 ? 'Butuh Respon Segera' : 'Tidak ada antrian' }}
                            </span>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 card-hover relative overflow-hidden group">
                        <div class="absolute right-0 top-0 w-32 h-32 bg-emerald-50 rounded-full -mr-10 -mt-10 transition-transform group-hover:scale-110"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="bg-emerald-100 p-2 rounded-lg text-emerald-600 shadow-sm"><i class="fas fa-check-circle"></i></div>
                                <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Tiket Selesai</p>
                            </div>
                            <h3 class="text-4xl font-extrabold text-slate-800">{{ $historyTickets->where('status', 'approval')->count() }}</h3>
                            <span class="text-xs font-semibold text-emerald-600 mt-2 block">• Total Akumulasi</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:border-blue-200 transition">
                        <div>
                            <p class="text-xs text-blue-600 font-bold uppercase mb-1">Tiket Baru Masuk</p>
                            <h4 class="text-2xl font-bold text-slate-800">{{ $newTickets->count() }}</h4>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500 group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fas fa-inbox text-xl"></i>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:border-indigo-200 transition">
                        <div>
                            <p class="text-xs text-indigo-600 font-bold uppercase mb-1">Sedang Dikerjakan</p>
                            <h4 class="text-2xl font-bold text-slate-800">{{ $activeTickets->count() }}</h4>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-500 group-hover:bg-indigo-600 group-hover:text-white transition">
                            <i class="fas fa-tools text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 h-full card-hover">
                    <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2.5"><i class="fas fa-trophy text-yellow-500 text-lg"></i> Top Teknisi</h3>
                        <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-1 rounded font-bold uppercase tracking-wide">Bulan Ini</span>
                    </div>
                    <div class="space-y-5">
                        @forelse($topTechnicians as $index => $tech)
                        <div class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-full {{ $index == 0 ? 'bg-yellow-100 text-yellow-700 ring-2 ring-yellow-200' : ($index == 1 ? 'bg-slate-100 text-slate-700' : 'bg-orange-100 text-orange-700') }} flex items-center justify-center font-bold text-sm shadow-sm">
                                {{ substr($tech->name, 0, 2) }}
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 transition">{{ $tech->name }}</h4>
                                <p class="text-[10px] text-slate-400 uppercase font-semibold tracking-wide">{{ $tech->role }}</p>
                            </div>
                            <div class="text-right">
                                <span class="block font-bold text-indigo-600 text-sm">{{ $tech->finished_tickets_count }} Tiket</span>
                                <span class="text-[10px] text-slate-400">Selesai</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8"><p class="text-slate-400 text-xs">Belum ada data kinerja.</p></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden card-hover">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <h3 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                    <div class="w-1 h-6 bg-blue-600 rounded-full mr-2"></div>
                    Permintaan Masuk <span class="text-slate-400 font-normal text-sm ml-1">(Butuh Validasi)</span>
                </h3>
                @if($newTickets->count() > 0)
                    <span class="bg-blue-600 text-white text-xs px-3 py-1 rounded-full font-bold shadow-md shadow-blue-200 animate-pulse">{{ $newTickets->count() }} BARU</span>
                @endif
            </div>

            @if($newTickets->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4"><i class="fas fa-check text-slate-300 text-2xl"></i></div>
                    <p class="text-slate-500 text-sm font-medium">Tidak ada tiket baru yang perlu divalidasi saat ini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-slate-500 uppercase text-xs font-bold border-b border-slate-100">
                            <tr>
                                <th class="p-5 pl-6">Pelapor</th>
                                <th class="p-5">Keluhan</th>
                                <th class="p-5">Lokasi</th>
                                <th class="p-5 text-center">Bukti</th> <th class="p-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($newTickets as $ticket)
                            <tr class="hover:bg-slate-50 transition group">
                                <td class="p-5 pl-6 font-bold text-slate-700">
                                    {{ $ticket->user->name ?? 'Guest' }}
                                    <span class="block text-[10px] text-slate-400 font-normal mt-0.5">{{ $ticket->created_at->diffForHumans() }}</span>
                                    
                                    @if($ticket->user && $ticket->user->phone)
                                        <a href="https://wa.me/{{ $ticket->user->phone }}" target="_blank" class="text-[11px] text-emerald-600 hover:underline flex items-center gap-1 mt-1 bg-emerald-50 px-2 py-0.5 rounded w-max">
                                            <i class="fab fa-whatsapp"></i> {{ $ticket->user->phone }}
                                        </a>
                                    @endif
                                </td>
                                <td class="p-5"><span class="block font-bold text-slate-800">{{ $ticket->title }}</span><span class="text-xs text-slate-500">{{ Str::limit($ticket->description, 60) }}</span></td>
                                <td class="p-5"><span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs border border-slate-200 font-medium">{{ $ticket->location }}</span></td>
                                
                                <td class="p-5 text-center">
                                    @if($ticket->image_before)
                                        <button onclick="showImage('{{ asset('/storage/' . $ticket->image_before) }}', 'Bukti Laporan User')" class="text-indigo-500 hover:text-indigo-700 transition bg-indigo-50 hover:bg-indigo-100 p-2 rounded-lg">
                                            <i class="fas fa-image text-lg"></i>
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>

                                <td class="p-5 text-center">
                                    <form action="{{ route('spv.validate', $ticket->id) }}" method="POST">@csrf<button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-xs font-bold shadow-md shadow-indigo-200 transition transform group-hover:scale-105">Validasi & Teruskan <i class="fas fa-arrow-right ml-1"></i></button></form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-indigo-100 overflow-hidden card-hover">
            <div class="p-6 border-b border-gray-100 bg-indigo-50/30 flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-tools text-indigo-500"></i> Monitoring Pengerjaan (Live)
                </h3>
                <span class="text-xs bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full font-bold">
                    {{ $activeTickets->count() }} Sedang Proses
                </span>
            </div>

            @if($activeTickets->isEmpty())
                <div class="p-8 text-center text-gray-400 text-sm">
                    Belum ada tiket yang sedang dikerjakan teknisi.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-white text-gray-500 uppercase text-xs font-bold border-b border-gray-100">
                            <tr>
                                <th class="p-4">Tiket</th>
                                <th class="p-4">Teknisi Bertugas</th>
                                <th class="p-4">Status Saat Ini</th>
                                <th class="p-4 text-center">Timeline & Durasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($activeTickets as $active)
                            <tr class="hover:bg-indigo-50/10 transition">
                                <td class="p-4">
                                    <span class="block font-bold text-gray-800">{{ $active->title }}</span>
                                    <span class="text-[10px] text-gray-400">{{ $active->ticket_code }}</span>
                                </td>
                                
                                <td class="p-4">
                                    @if($active->technician)
                                        <div class="leading-tight">
                                            <span class="font-bold text-gray-700 block">{{ $active->technician->name }}</span>
                                            <a href="https://wa.me/{{ $active->technician->phone ?? '' }}" target="_blank" class="text-[11px] text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1 mt-1">
                                                <i class="fab fa-whatsapp"></i> {{ $active->technician->phone ?? '-' }}
                                            </a>
                                        </div>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-700 text-[10px] px-2 py-1 rounded font-bold">Menunggu Diambil</span>
                                    @endif
                                </td>
                                
                                <td class="p-4">
                                    @if($active->status == 'open')
                                        <span class="text-blue-600 font-bold text-xs">Open (Tersedia)</span>
                                    @else
                                        <span class="text-orange-600 font-bold text-xs animate-pulse">Sedang Dikerjakan</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="w-full max-w-[180px] mx-auto">
                                        <div class="flex justify-between text-[9px] text-gray-400 mb-1 uppercase tracking-wide font-bold">
                                            <span>Lapor</span>
                                            <span>Mulai</span>
                                        </div>
                                        <div class="relative h-1.5 bg-gray-200 rounded-full overflow-hidden mb-1">
                                            <div class="absolute top-0 left-0 h-full bg-blue-500 w-full animate-pulse shadow-[0_0_10px_rgba(59,130,246,0.6)]"></div> 
                                        </div>
                                        <div class="flex justify-between text-[10px] font-mono font-bold text-gray-600">
                                            <span>{{ $active->created_at->format('H:i') }}</span>
                                            <span class="text-blue-600">{{ $active->started_at ? \Carbon\Carbon::parse($active->started_at)->format('H:i') : '-' }}</span>
                                        </div>
                                        <div class="text-center mt-2">
                                            <span class="text-[10px] text-indigo-700 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-full font-bold inline-flex items-center gap-1">
                                                <i class="fas fa-stopwatch animate-spin-slow"></i> 
                                                {{ $active->started_at ? \Carbon\Carbon::parse($active->started_at)->diffForHumans(null, true) . ' berjalan' : 'Menunggu' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden card-hover">
            <div class="p-6 border-b border-amber-50 bg-amber-50/30 flex justify-between items-center">
                <h3 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                    <div class="w-1 h-6 bg-amber-500 rounded-full mr-2"></div>
                    Verifikasi Hasil (QC)
                </h3>
                @if($pendingTickets->count() > 0)
                    <span class="bg-amber-100 text-amber-700 text-xs px-3 py-1 rounded-full font-bold border border-amber-200 shadow-sm animate-pulse">
                        {{ $pendingTickets->count() }} PERLU DICEK
                    </span>
                @endif
            </div>

            @if($pendingTickets->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-double text-emerald-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Semua Bersih!</h3>
                    <p class="text-slate-500 text-sm">Tidak ada pekerjaan teknisi yang menunggu persetujuan.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-bold border-b border-slate-100">
                            <tr>
                                <th class="p-5 pl-6 w-1/3">Detail Tiket</th> 
                                <th class="p-5 w-1/4">Laporan Teknisi</th>
                                <th class="p-5">Bukti Visual</th>
                                <th class="p-5 text-center">Keputusan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($pendingTickets as $ticket)
                            <tr class="hover:bg-amber-50/20 transition">
                                <td class="p-5 pl-6 align-top">
                                    <span class="bg-slate-100 text-slate-600 text-[10px] font-mono font-bold px-2 py-1 rounded border border-slate-200">{{ $ticket->ticket_code }}</span>
                                    <h4 class="font-bold text-slate-800 text-base mt-2">{{ $ticket->title }}</h4>
                                    <div class="text-xs text-slate-500 flex items-center gap-2 mt-2">
                                        <span class="flex items-center gap-1"><i class="fas fa-map-marker-alt text-red-400"></i> {{ $ticket->location }}</span>
                                    </div>
                                </td>

                                <td class="p-5 align-top">
                                    <div class="mb-3">
                                        <p class="text-[10px] text-slate-400 font-bold mb-1 uppercase tracking-wide">Dikerjakan Oleh:</p>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-700">{{ $ticket->technician->name ?? '-' }}</span>
                                            <a href="https://wa.me/{{ $ticket->technician->phone ?? '' }}" target="_blank" class="text-emerald-500 hover:text-emerald-600 bg-emerald-50 p-1 rounded-md">
                                                <i class="fab fa-whatsapp"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="bg-slate-50 border border-slate-200 p-3 rounded-lg text-slate-600 text-xs italic relative">
                                        <i class="fas fa-quote-left absolute -top-2 -left-1 text-slate-300 bg-white px-1"></i>
                                        {{ $ticket->technician_note ?? 'Tidak ada catatan.' }}
                                    </div>
                                </td>

                                <td class="p-5 align-top">
                                    <div class="flex gap-2">
                                        @if($ticket->image_before)
                                            <button onclick="showImage('{{ asset('/storage/' . $ticket->image_before) }}', 'Kondisi Awal')" class="group relative w-16 h-16 rounded-lg overflow-hidden border border-slate-200 shadow-sm hover:ring-2 hover:ring-indigo-400 transition">
                                                <img src="{{ asset('/storage/' . $ticket->image_before) }}" class="w-full h-full object-cover">
                                                <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                                    <span class="text-[8px] text-white font-bold uppercase tracking-wider">Awal</span>
                                                </div>
                                            </button>
                                        @endif
                                        @if($ticket->image_after)
                                            <button onclick="showImage('{{ asset('/storage/' . $ticket->image_after) }}', 'Hasil Akhir')" class="group relative w-16 h-16 rounded-lg overflow-hidden border border-emerald-200 shadow-sm hover:ring-2 hover:ring-emerald-400 transition">
                                                <img src="{{ asset('/storage/' . $ticket->image_after) }}" class="w-full h-full object-cover">
                                                <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                                    <span class="text-[8px] text-white font-bold uppercase tracking-wider">Akhir</span>
                                                </div>
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                <td class="p-5 align-middle text-center">
                                    <div class="flex flex-col gap-2.5">
                                        <form id="approve-form-{{ $ticket->id }}" action="{{ route('spv.approve', $ticket->id) }}" method="POST">
                                            @csrf
                                            <button type="button" onclick="confirmApprove('approve-form-{{ $ticket->id }}')" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg text-xs font-bold shadow-md shadow-emerald-200 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-1.5">
                                                <i class="fas fa-check"></i> TERIMA
                                            </button>
                                        </form>

                                        <form id="reject-form-{{ $ticket->id }}" action="{{ route('spv.reject', $ticket->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="note" id="reject-note-{{ $ticket->id }}">
                                            <button type="button" onclick="confirmReject('{{ $ticket->id }}')" class="w-full bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5">
                                                <i class="fas fa-times"></i> TOLAK
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="mt-8">
            <div class="flex justify-between items-center mb-4 pl-3 border-l-4 border-slate-800">
                <h3 class="text-lg font-bold text-slate-700">Riwayat Pemeriksaan</h3>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xs uppercase font-bold tracking-wider">
                        <tr>
                            <th class="p-4 pl-6 text-left">Tanggal</th>
                            <th class="p-4 text-left">Tiket</th>
                            <th class="p-4 text-left">Teknisi</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Info</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($historyTickets as $history)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 pl-6 text-slate-500 font-mono text-xs">{{ \Carbon\Carbon::parse($history->updated_at)->format('d M Y') }}</td>
                            <td class="p-4">
                                <span class="font-bold text-slate-800 block">{{ $history->title }}</span>
                                <span class="text-xs text-slate-400 font-mono bg-slate-100 px-1.5 rounded">{{ $history->ticket_code }}</span>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-600 border border-slate-200">
                                        {{ substr(optional($history->technician)->name ?? 'X', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="text-slate-700 text-xs font-bold block">{{ optional($history->technician)->name ?? '-' }}</span>
                                        <span class="text-[10px] text-slate-400 flex items-center gap-1">
                                            <i class="fas fa-phone-alt text-[8px]"></i> {{ optional($history->technician)->phone ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-center">
                                @if($history->status == 'approval') 
                                    <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-3 py-1 rounded-full border border-emerald-100">APPROVED</span>
                                @elseif($history->status == 'rejected')
                                    <span class="bg-rose-50 text-rose-700 text-[10px] font-bold px-3 py-1 rounded-full border border-rose-100">REJECTED</span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-3 py-1 rounded-full border border-slate-200">{{ strtoupper($history->status) }}</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @php
                                    $detailData = [
                                        "title" => $history->title,
                                        "code" => $history->ticket_code,
                                        "location" => $history->location,
                                        "status" => $history->status,
                                        "note" => $history->technician_note ?? "Tidak ada catatan.",
                                        "tech_name" => optional($history->technician)->name ?? "-",
                                        "tech_phone" => optional($history->technician)->phone ?? "-", 
                                        "reporter_name" => optional($history->user)->name ?? "Guest",
                                        "created_at" => $history->created_at ? \Carbon\Carbon::parse($history->created_at)->format("d M H:i") : "-",
                                        "started_at" => $history->started_at ? \Carbon\Carbon::parse($history->started_at)->format("d M H:i") : "-",
                                        "finished_at" => $history->finished_at ? \Carbon\Carbon::parse($history->finished_at)->format("d M H:i") : "-",
                                        "img_before" => $history->image_before ? asset("storage/" . $history->image_before) : null,
                                        "img_start_work" => $history->image_start_work ? asset("storage/" . $history->image_start_work) : null,
                                        "img_after" => $history->image_after ? asset("storage/" . $history->image_after) : null
                                    ];
                                @endphp
                                <button onclick="showDetail(JSON.parse(this.getAttribute('data-detail')))" data-detail="{{ json_encode($detailData) }}" class="text-slate-400 hover:text-indigo-600 transition bg-slate-50 hover:bg-indigo-50 p-2 rounded-lg">
                                    <i class="fas fa-info-circle text-lg"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div> 

    <div id="detailModal" class="fixed inset-0 z-50 flex justify-center items-center hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeDetailModal()"></div>
        <div class="relative bg-white w-full max-w-5xl rounded-2xl shadow-2xl flex flex-col max-h-[90vh] overflow-hidden m-4 transform transition-all scale-100">
            <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-white sticky top-0 z-20">
                <div><h3 class="text-xl font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-ticket-alt text-indigo-600"></i> Detail Tiket</h3><p class="text-xs text-slate-500 mt-1">Informasi lengkap pengerjaan tiket helpdesk.</p></div>
                <button onclick="closeDetailModal()" class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition flex items-center justify-center"><i class="fas fa-times text-lg"></i></button>
            </div>
            <div class="p-8 overflow-y-auto bg-slate-50/50">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                            <div class="flex justify-between items-start mb-4"><div><span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tiket ID</span><p class="font-mono font-bold text-indigo-600 text-lg" id="detailCode">-</p></div><div id="detailStatus"></div></div>
                            <div class="space-y-3"><div><p class="text-xs text-slate-400 font-bold uppercase mb-1">Judul Masalah</p><p class="text-sm font-semibold text-slate-800 leading-snug" id="detailTitle">-</p></div><div><p class="text-xs text-slate-400 font-bold uppercase mb-1">Lokasi</p><p class="text-sm font-medium text-slate-700 flex items-center gap-2"><i class="fas fa-map-marker-alt text-rose-500"></i> <span id="detailLocation">-</span></p></div><div><p class="text-xs text-slate-400 font-bold uppercase mb-1">Pelapor</p><p class="text-sm font-medium text-slate-700" id="detailReporter">-</p></div></div>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                            <h4 class="font-bold text-slate-800 text-sm mb-4 border-b border-slate-100 pb-2 flex items-center gap-2"><i class="fas fa-user-cog text-slate-400"></i> Teknisi Bertugas</h4>
                            <div class="flex items-center gap-3 mb-3"><div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold"><i class="fas fa-user"></i></div><div><p class="text-sm font-bold text-slate-800" id="detailTechName">-</p><p class="text-xs text-slate-500 flex items-center gap-1"><i class="fab fa-whatsapp text-green-500"></i> <span id="detailTechPhone">-</span></p></div></div>
                            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100"><p class="text-[10px] text-slate-400 font-bold uppercase mb-1">Catatan Pengerjaan</p><p class="text-xs text-slate-600 italic" id="detailNote">-</p></div>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                            <h4 class="font-bold text-slate-800 text-sm mb-4 border-b border-slate-100 pb-2">Timeline</h4>
                            <div class="relative flex justify-between items-center text-center px-2">
                                <div class="absolute top-3 left-0 w-full h-1 bg-slate-100 z-0"></div><div class="absolute top-3 left-0 w-1/2 h-1 z-0 transition-all duration-500" id="line1"></div><div class="absolute top-3 left-1/2 w-1/2 h-1 z-0 transition-all duration-500" id="line2"></div>
                                <div class="relative z-10 flex flex-col items-center gap-2"><div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 border-2" id="step1">1</div><div><p class="text-[10px] font-bold text-slate-600">Lapor</p><p class="text-[9px] text-slate-400" id="timelineCreated">-</p></div></div>
                                <div class="relative z-10 flex flex-col items-center gap-2"><div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 border-2" id="step2">2</div><div><p class="text-[10px] font-bold text-slate-600">Mulai</p><p class="text-[9px] text-slate-400" id="timelineStarted">-</p></div></div>
                                <div class="relative z-10 flex flex-col items-center gap-2"><div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 border-2" id="step3">3</div><div><p class="text-[10px] font-bold text-slate-600">Selesai</p><p class="text-[9px] text-slate-400" id="timelineFinished">-</p></div></div>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between text-xs text-slate-500"><span>Mulai: <strong class="text-slate-700" id="detailTimeStart">-</strong></span><span>Selesai: <strong class="text-slate-700" id="detailTimeEnd">-</strong></span></div>
                        </div>
                    </div>
                    <div class="lg:col-span-2 flex flex-col h-full">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex-1">
                            <h4 class="font-bold text-slate-800 text-sm mb-6 border-b border-slate-100 pb-2 flex items-center gap-2"><i class="fas fa-camera text-slate-400"></i> Dokumentasi Foto</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 h-full">
                                <div class="space-y-2"><p class="text-xs font-bold text-slate-500 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-slate-400"></span> 1. Kondisi Awal</p><div class="aspect-video bg-slate-100 rounded-xl overflow-hidden border border-slate-200 relative group cursor-pointer shadow-inner"><img id="detailImgUser" src="" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 hidden" onclick="viewFullImage(this.src, 'Kondisi Awal')"><div id="noImgUser" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400"><i class="fas fa-image text-3xl mb-2 opacity-30"></i><span class="text-xs">Tidak ada foto</span></div></div></div>
                                <div class="space-y-2"><p class="text-xs font-bold text-slate-500 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-indigo-500"></span> 2. Proses</p><div class="aspect-video bg-slate-100 rounded-xl overflow-hidden border border-slate-200 relative group cursor-pointer shadow-inner"><img id="detailImgProcess" src="" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 hidden" onclick="viewFullImage(this.src, 'Proses Pengerjaan')"><div id="noImgProcess" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400"><i class="fas fa-tools text-3xl mb-2 opacity-30"></i><span class="text-xs">Tidak ada foto</span></div></div></div>
                                <div class="space-y-2 sm:col-span-2"><p class="text-xs font-bold text-slate-500 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> 3. Hasil Akhir</p><div class="aspect-video bg-slate-100 rounded-xl overflow-hidden border border-slate-200 relative group cursor-pointer shadow-inner h-64"><img id="detailImgAfter" src="" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 hidden" onclick="viewFullImage(this.src, 'Hasil Akhir')"><div id="noImgAfter" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400"><i class="fas fa-check-circle text-4xl mb-2 opacity-30"></i><span class="text-xs">Tidak ada foto</span></div></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-6 border-t border-slate-100 bg-slate-50 rounded-b-2xl flex justify-end"><button onclick="closeDetailModal()" class="px-6 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl font-bold text-sm transition shadow-lg shadow-slate-300">Tutup Detail</button></div>
        </div>
    </div>

    <div id="imageModal" class="fixed inset-0 bg-slate-900/95 hidden z-[60] flex justify-center items-center p-4 backdrop-blur-md transition-opacity">
        <div class="bg-white/10 p-1 rounded-2xl shadow-2xl relative max-w-5xl w-full">
            <button onclick="closeImageModal()" class="absolute -top-12 right-0 text-white hover:text-rose-400 text-3xl transition"><i class="fas fa-times"></i></button>
            <div class="bg-black/50 rounded-xl overflow-hidden flex justify-center items-center h-[85vh]"><img id="modalImageSrc" src="" class="max-h-full max-w-full object-contain" alt="Bukti Fullscreen"></div>
            <div class="absolute bottom-4 left-0 w-full text-center pointer-events-none"><span id="modalImageTitle" class="bg-black/60 text-white px-4 py-2 rounded-full text-sm font-bold backdrop-blur-md">Preview Foto</span></div>
        </div>
    </div>

    <script>
        function showDetail(data) {
            document.getElementById('detailTitle').innerText = data.title;
            document.getElementById('detailCode').innerText = data.code;
            document.getElementById('detailLocation').innerText = data.location;
            document.getElementById('detailNote').innerText = data.note;
            document.getElementById('detailReporter').innerText = data.reporter_name;
            document.getElementById('detailTechName').innerText = data.tech_name;
            document.getElementById('detailTechPhone').innerText = data.tech_phone;
            document.getElementById('detailTimeStart').innerText = data.started_at;
            document.getElementById('detailTimeEnd').innerText = data.finished_at;
            document.getElementById('timelineCreated').innerText = data.created_at;
            document.getElementById('timelineStarted').innerText = data.started_at !== '-' ? data.started_at : 'Belum';
            document.getElementById('timelineFinished').innerText = data.finished_at !== '-' ? data.finished_at : 'Belum';
            
            updateTimelineVisuals(data.started_at, data.finished_at);

            const statusBadge = document.getElementById('detailStatus');
            if(data.status === 'approval') {
                statusBadge.className = "bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-xs font-bold border border-emerald-200 flex items-center gap-1";
                statusBadge.innerHTML = "<i class='fas fa-check-circle'></i> SELESAI (APPROVED)";
            } else {
                statusBadge.className = "bg-rose-100 text-rose-700 px-4 py-1.5 rounded-full text-xs font-bold border border-rose-200 flex items-center gap-1";
                statusBadge.innerHTML = "<i class='fas fa-times-circle'></i> DITOLAK / MENUNGGU";
            }

            setImage('detailImgUser', 'noImgUser', data.img_before);
            setImage('detailImgProcess', 'noImgProcess', data.img_start_work);
            setImage('detailImgAfter', 'noImgAfter', data.img_after);

            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            setTimeout(() => { modal.firstElementChild.classList.remove('opacity-0'); modal.lastElementChild.classList.remove('scale-95', 'opacity-0'); }, 10);
        }

        function setImage(imgId, noImgId, src) {
            const img = document.getElementById(imgId);
            const noImg = document.getElementById(noImgId);
            if(src) { img.src = src; img.classList.remove('hidden'); noImg.classList.add('hidden'); } else { img.classList.add('hidden'); noImg.classList.remove('hidden'); }
        }

        function updateTimelineVisuals(started, finished) {
            ['step1', 'step2', 'step3'].forEach(id => { document.getElementById(id).classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600', 'bg-emerald-600', 'border-emerald-600'); document.getElementById(id).classList.add('bg-white', 'text-slate-300', 'border-slate-200'); });
            ['line1', 'line2'].forEach(id => { document.getElementById(id).classList.remove('bg-indigo-600', 'bg-emerald-600'); document.getElementById(id).classList.add('bg-slate-200'); });

            const s1 = document.getElementById('step1'); s1.classList.remove('bg-white', 'text-slate-300', 'border-slate-200'); s1.classList.add('bg-indigo-600', 'text-white', 'border-indigo-600');

            if(started !== '-') {
                document.getElementById('line1').classList.remove('bg-slate-200'); document.getElementById('line1').classList.add('bg-indigo-600');
                const s2 = document.getElementById('step2'); s2.classList.remove('bg-white', 'text-slate-300', 'border-slate-200'); s2.classList.add('bg-indigo-600', 'text-white', 'border-indigo-600');
            }
            if(finished !== '-') {
                document.getElementById('line2').classList.remove('bg-slate-200'); document.getElementById('line2').classList.add('bg-indigo-600');
                const s3 = document.getElementById('step3'); s3.classList.remove('bg-white', 'text-slate-300', 'border-slate-200'); s3.classList.add('bg-emerald-600', 'text-white', 'border-emerald-600'); 
            }
        }

        function closeDetailModal() { 
            const modal = document.getElementById('detailModal');
            modal.firstElementChild.classList.add('opacity-0');
            modal.lastElementChild.classList.add('scale-95', 'opacity-0');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }

        function viewFullImage(src, title) {
            document.getElementById('modalImageSrc').src = src;
            document.getElementById('modalImageTitle').innerText = title;
            document.getElementById('imageModal').classList.remove('hidden');
        }
        function showImage(src, title) {
            document.getElementById('modalImageSrc').src = src;
            document.getElementById('modalImageTitle').innerText = title;
            document.getElementById('imageModal').classList.remove('hidden');
        }
        function closeImageModal() { document.getElementById('imageModal').classList.add('hidden'); }

        const flashSuccess = document.getElementById('flash-success'); if(flashSuccess){ Swal.fire({ icon: 'success', title: 'Berhasil!', text: flashSuccess.getAttribute('data-message'), timer: 2000, showConfirmButton: false }); }
        const flashError = document.getElementById('flash-error'); if(flashError){ Swal.fire({ icon: 'error', title: 'Gagal!', text: flashError.getAttribute('data-message'), timer: 2000, showConfirmButton: false }); }

        function confirmLogout() { Swal.fire({ title: 'Keluar Aplikasi?', text: "Sesi Anda akan diakhiri.", icon: 'question', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#64748b', confirmButtonText: 'Ya, Keluar', cancelButtonText: 'Batal' }).then((result) => { if (result.isConfirmed) document.getElementById('logout-form').submit(); }) }
        function confirmApprove(formId) { Swal.fire({ title: 'Terima Pekerjaan?', text: "Pastikan hasil kerja sudah sesuai standar.", icon: 'warning', showCancelButton: true, confirmButtonColor: '#10b981', cancelButtonColor: '#64748b', confirmButtonText: 'Ya, Terima', cancelButtonText: 'Periksa Lagi' }).then((result) => { if (result.isConfirmed) document.getElementById(formId).submit(); }) }
        async function confirmReject(ticketId) { const { value: note } = await Swal.fire({ title: 'Tolak & Revisi', input: 'textarea', inputLabel: 'Alasan Penolakan', inputPlaceholder: 'Tuliskan apa yang perlu diperbaiki...', icon: 'error', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#64748b', confirmButtonText: 'Kirim Revisi', cancelButtonText: 'Batal', inputValidator: (value) => { if (!value) return 'Alasan wajib diisi!' } }); if (note) { document.getElementById('reject-note-' + ticketId).value = note; document.getElementById('reject-form-' + ticketId).submit(); } }
    </script>
</body>
</html>