<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Teknisi - Pelindo</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Tab Styles */
        .tab-btn { transition: all 0.2s; position: relative; }
        .tab-active { color: #2563eb; background-color: #eff6ff; border-bottom: 2px solid #2563eb; }
        .tab-inactive { color: #64748b; }
        .tab-inactive:hover { color: #334155; background-color: #f8fafc; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">

    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/pelindo_logo.png') }}" class="h-8 w-auto" alt="Logo">
                    <div class="hidden md:block h-6 w-px bg-slate-200"></div>
                    <div>
                        <h1 class="font-bold text-slate-800 text-lg leading-tight tracking-tight">HELPDESK PMT</h1>
                        <p class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold">Field Technician</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-bold text-slate-700">{{ Auth::user()->name }}</p>
                        <div class="flex items-center justify-end gap-1.5">
                            <span class="relative flex h-2 w-2">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                            <span class="text-[10px] text-green-600 font-bold bg-green-50 px-1.5 rounded">ONLINE</span>
                        </div>
                    </div>

            <div class="relative group cursor-pointer h-full flex items-center"> <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 p-0.5 overflow-hidden shadow-sm hover:shadow-md transition">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover rounded-full">
                    @else
                        <div class="w-full h-full bg-indigo-600 flex items-center justify-center text-white font-bold rounded-full">
                            {{ substr(Auth::user()->name, 0, 2) }}
                        </div>
                    @endif
                </div>

                <div class="absolute right-0 top-full mt-0 w-48 bg-white rounded-xl shadow-xl py-2 hidden group-hover:block z-50 border border-slate-100 transform origin-top-right transition-all pt-2"> 
                    
                    <div class="bg-white rounded-xl overflow-hidden shadow-xl border border-slate-100">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition flex items-center gap-2">
                            <i class="fas fa-user-cog"></i> Profil Saya
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-2">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    </div>

                </div>
            </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="flex flex-col md:flex-row justify-between items-end gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Selamat Bertugas, <span class="text-indigo-600">{{ explode(' ', Auth::user()->name)[0] }}</span>! 🛠️
                </h2>
                <p class="text-slate-500 text-sm mt-1">Pantau tiket masuk dan selesaikan pekerjaan dengan teliti.</p>
            </div>
            <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-200">
                <div class="bg-indigo-50 p-2 rounded-lg text-indigo-600">
                    <i class="far fa-clock"></i>
                </div>
                <div>
                    <p class="text-[12px] text-slate-500 font-bold uppercase tracking-wider">Waktu Server</p>
                    <p id="realtimeClock" class="text-lg font-bold text-blue-900 font-mono">--:-- WIB</p>
                        <script>
                            function updateClock() {
                                const now = new Date();
                                // Ambil jam & menit, tambahkan '0' di depan jika angka < 10
                                const hours = String(now.getHours()).padStart(2, '0');
                                const minutes = String(now.getMinutes()).padStart(2, '0');
                                const seconds = String(now.getSeconds()).padStart(2, '0'); // Opsional jika mau detik
                                
                                // Update teks di HTML
                                document.getElementById('realtimeClock').innerText = `${hours}:${minutes}:${seconds} WIB`;
                            }

                            // Jalankan fungsi updateClock setiap 1000ms (1 detik)
                            setInterval(updateClock, 1000);
                            
                            // Jalankan sekali saat halaman pertama kali dibuka (biar gak nunggu 1 detik)
                            updateClock();
                        </script>
                </div>
            </div>
        </div>

        @if(isset($rejectedCount) && $rejectedCount > 0)
            <div class="mb-6 bg-red-50 border border-red-100 rounded-xl p-4 flex items-center justify-between shadow-sm animate-pulse">
                <div class="flex items-center gap-4">
                    <div class="bg-red-100 p-3 rounded-full text-red-500">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-red-700">Perhatian: {{ $rejectedCount }} Tiket Perlu Revisi!</h3>
                        <p class="text-xs text-red-600">Supervisor menolak laporan Anda. Mohon segera diperbaiki.</p>
                    </div>
                </div>
                <button onclick="filterTab('process')" class="bg-white border border-red-200 text-red-600 px-4 py-2 rounded-lg text-xs font-bold hover:bg-red-50 transition shadow-sm">
                    Cek Revisi
                </button>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-700 p-4 rounded-xl shadow-sm flex items-center gap-3">
                <i class="fas fa-check-circle text-xl"></i> {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div onclick="filterTab('open')" class="cursor-pointer bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-indigo-200 transition group relative overflow-hidden">
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Tiket Tersedia</p>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $stats['open'] }}</h3>
                    </div>
                    <div class="bg-indigo-50 text-indigo-600 p-3 rounded-xl group-hover:bg-indigo-600 group-hover:text-white transition">
                        <i class="fas fa-bullhorn text-lg"></i>
                    </div>
                </div>
            </div>

            <div onclick="filterTab('process')" class="cursor-pointer bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-blue-200 transition group relative overflow-hidden">
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Sedang Dikerjakan</p>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $stats['my_process'] }}</h3>
                    </div>
                    <div class="bg-blue-50 text-blue-600 p-3 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition">
                        <i class="fas fa-tools text-lg"></i>
                    </div>
                </div>
            </div>

            <div onclick="filterTab('history')" class="cursor-pointer bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-emerald-200 transition group relative overflow-hidden">
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Selesai Bulan Ini</p>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $stats['my_completed'] }}</h3>
                    </div>
                    <div class="bg-emerald-50 text-emerald-600 p-3 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition">
                        <i class="fas fa-check-circle text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            
            <div class="flex border-b border-slate-100 bg-slate-50/50 overflow-x-auto">
                <button onclick="filterTab('all')" id="tab-all" class="tab-active tab-btn flex-1 py-4 px-6 text-sm font-bold text-center focus:outline-none">
                    Semua
                </button>
                <button onclick="filterTab('open')" id="tab-open" class="tab-inactive tab-btn flex-1 py-4 px-6 text-sm font-bold text-center focus:outline-none">
                    Tugas Baru
                </button>
                <button onclick="filterTab('process')" id="tab-process" class="tab-inactive tab-btn flex-1 py-4 px-6 text-sm font-bold text-center focus:outline-none relative">
                    Proses Saya
                    @if(isset($rejectedCount) && $rejectedCount > 0)
                        <span class="ml-2 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">{{ $rejectedCount }}</span>
                    @endif
                </button>
                <button onclick="filterTab('history')" id="tab-history" class="tab-inactive tab-btn flex-1 py-4 px-6 text-sm font-bold text-center focus:outline-none">
                    Riwayat
                </button>
            </div>

            <div class="p-4 border-b border-slate-100 bg-white">
                <div class="relative max-w-md">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="searchInput" onkeyup="filterSearch()" placeholder="Cari kode tiket, lokasi, atau masalah..." 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-sm bg-slate-50 focus:bg-white transition">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600" id="ticketTable">
                    <thead class="text-xs text-slate-400 uppercase bg-slate-50/80 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4 font-bold">Tiket</th>
                            <th class="px-6 py-4 font-bold">Detail Masalah</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 font-bold text-center">Foto</th>
                            <th class="px-6 py-4 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($tickets as $ticket)
                        @php
                            $filterCategory = 'history'; 
                            if ($ticket->status == 'open') $filterCategory = 'open';
                            elseif (in_array($ticket->status, ['in_progress', 'waiting_approval', 'rejected'])) $filterCategory = 'process';
                        @endphp

                        <tr class="ticket-row hover:bg-slate-50/80 transition duration-200" data-filter="{{ $filterCategory }}">
                            
                            <td class="px-6 py-4 align-top w-40">
                                <div class="flex flex-col gap-1">
                                    <span class="font-mono text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded w-max border border-indigo-100">
                                        {{ $ticket->ticket_code }}
                                    </span>
                                    <span class="text-xs text-slate-400 mt-1 flex items-center gap-1">
                                        <i class="far fa-calendar-alt"></i> {{ $ticket->created_at->format('d/m/y') }}
                                    </span>
                                    <span class="text-xs text-slate-500 font-bold flex items-center gap-1">
                                        <i class="far fa-clock"></i> {{ $ticket->created_at->format('H:i') }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 align-top">
                                <p class="text-slate-800 font-bold text-base mb-1">{{ $ticket->title }}</p>
                                
                                {{-- Alert Revisi --}}
                                @if($ticket->status == 'rejected' && $ticket->rejection_note)
                                    <div class="bg-red-50 border border-red-100 p-2 rounded-lg mb-2">
                                        <p class="text-[10px] font-bold text-red-600 uppercase mb-0.5">Catatan Revisi:</p>
                                        <p class="text-xs text-red-500 italic">"{{ $ticket->rejection_note }}"</p>
                                    </div>
                                @endif

                                <div class="flex items-center gap-1 text-xs text-slate-500 mb-2">
                                    <i class="fas fa-map-marker-alt text-red-400"></i>
                                    <span class="font-medium">{{ $ticket->location }}</span>
                                </div>
                                <p class="text-xs text-slate-500 bg-slate-50 p-2 rounded border border-slate-100 italic">
                                    "{{ Str::limit($ticket->description, 80) }}"
                                </p>
                            </td>

                            <td class="px-6 py-4 align-top">
                                @if($ticket->status == 'open')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Baru
                                    </span>
                                @elseif($ticket->status == 'in_progress')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span> Proses
                                    </span>
                                @elseif($ticket->status == 'waiting_approval')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-600 border border-purple-100">
                                        <i class="fas fa-hourglass-half"></i> Cek Supervisor
                                    </span>
                                @elseif($ticket->status == 'rejected')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-100">
                                        <i class="fas fa-times-circle"></i> Revisi
                                    </span>
                                @elseif($ticket->status == 'approval')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        <i class="fas fa-check-circle"></i> Selesai
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 align-top w-32">
                                <div class="flex flex-col gap-2">
                                    @if($ticket->image_before)
                                        <button onclick="showImage('{{ asset('/storage/' . $ticket->image_before) }}', 'Laporan User')" 
                                            class="w-full text-xs border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 py-1.5 rounded flex items-center justify-center gap-1 transition">
                                            <i class="fas fa-camera"></i> User
                                        </button>
                                    @endif
                                    @if($ticket->image_start_work)
                                        <button onclick="showImage('{{ asset('/storage/' . $ticket->image_start_work) }}', 'Foto Mulai')" 
                                            class="w-full text-xs border border-blue-100 bg-blue-50 hover:bg-blue-100 text-blue-600 py-1.5 rounded flex items-center justify-center gap-1 transition">
                                            <i class="fas fa-play"></i> Awal
                                        </button>
                                    @endif
                                    @if($ticket->image_after)
                                        <button onclick="showImage('{{ asset('/storage/' . $ticket->image_after) }}', 'Foto Selesai')" 
                                            class="w-full text-xs border border-emerald-100 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 py-1.5 rounded flex items-center justify-center gap-1 transition">
                                            <i class="fas fa-check"></i> Akhir
                                        </button>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4 align-middle text-center w-40">
                                @if($ticket->status == 'open')
                                    <button onclick="openStartModal('{{ $ticket->id }}', '{{ $ticket->title }}')" 
                                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-sm shadow-indigo-200 transition transform hover:-translate-y-0.5">
                                        AMBIL TIKET
                                    </button>
                                @elseif($ticket->status == 'in_progress' && $ticket->technician_id == Auth::id())
                                    <button onclick="openFinishModal('{{ $ticket->id }}', '{{ $ticket->title }}')" 
                                        class="w-full bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-sm shadow-emerald-200 transition transform hover:-translate-y-0.5">
                                        LAPOR SELESAI
                                    </button>
                                @elseif($ticket->status == 'rejected')
                                    <button onclick="openFinishModal('{{ $ticket->id }}', '{{ $ticket->title }}')" 
                                        class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-sm shadow-red-200 transition transform hover:-translate-y-0.5">
                                        <i class="fas fa-redo"></i> PERBAIKI
                                    </button>
                                @elseif($ticket->status == 'waiting_approval')
                                    <span class="text-xs text-slate-400 italic">Waiting Approval...</span>
                                @else
                                    <span class="text-xs text-emerald-600 font-bold"><i class="fas fa-check-double"></i> Closed</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-12">
                                <div class="flex flex-col items-center justify-center text-slate-300">
                                    <i class="fas fa-inbox text-5xl mb-3"></i>
                                    <p class="text-sm font-medium text-slate-400">Belum ada tiket di kategori ini.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="imageModal" class="fixed inset-0 bg-slate-900/80 hidden z-[60] flex justify-center items-center p-4 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl">
            <div class="flex justify-between items-center px-6 py-4 border-b border-slate-100 bg-slate-50">
                <h3 id="modalImageTitle" class="font-bold text-slate-800">Preview Gambar</h3>
                <button onclick="closeImageModal()" class="text-slate-400 hover:text-red-500 text-2xl transition">&times;</button>
            </div>
            <div class="p-4 bg-slate-100 flex justify-center items-center h-[70vh]">
                <img id="modalImageSrc" src="" class="max-h-full max-w-full object-contain rounded shadow-lg" alt="Bukti">
            </div>
        </div>
    </div>

    <div id="startModal" class="fixed inset-0 bg-slate-900/50 hidden z-50 flex justify-center items-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl transform transition-all scale-100">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Mulai Pengerjaan</h3>
                    <p class="text-xs text-slate-500">Upload foto kondisi awal di lokasi.</p>
                </div>
                <button onclick="closeStartModal()" class="text-slate-400 hover:text-slate-600 transition"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form id="startForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-6">
                    <label class="block text-slate-600 text-xs font-bold mb-2 uppercase">Foto Bukti Awal (Wajib)</label>
                    <div class="relative border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 hover:bg-slate-100 transition p-4 text-center">
                        <input type="file" name="image_start_work" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <div class="text-slate-400">
                            <i class="fas fa-camera text-2xl mb-2"></i>
                            <p class="text-xs">Klik untuk ambil foto / upload</p>
                        </div>
                    </div>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 transition">
                    Mulai Kerjakan
                </button>
            </form>
        </div>
    </div>

    <div id="finishModal" class="fixed inset-0 bg-slate-900/50 hidden z-50 flex justify-center items-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Lapor Selesai</h3>
                    <p class="text-xs text-slate-500">Lengkapi bukti pekerjaan selesai.</p>
                </div>
                <button onclick="closeFinishModal()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form id="finishForm" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-slate-600 text-xs font-bold mb-2 uppercase">Foto Hasil (Wajib)</label>
                    <input type="file" name="image_after" required class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-200 rounded-lg p-2">
                </div>
                
                <div>
                    <label class="block text-slate-600 text-xs font-bold mb-2 uppercase">Catatan Perbaikan</label>
                    <textarea name="technician_note" rows="3" required class="w-full border border-slate-200 p-3 rounded-xl bg-slate-50 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="Deskripsikan apa yang diperbaiki..."></textarea>
                </div>
                
                <div>
                    <label class="block text-slate-600 text-xs font-bold mb-2 uppercase">Foto Nota / Sparepart (Opsional)</label>
                    <input type="file" name="image_sparepart" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 border border-slate-200 rounded-lg p-2">
                </div>
                
                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-xl text-sm font-bold shadow-lg shadow-emerald-200 transition mt-2">
                    Kirim Laporan
                </button>
            </form>
        </div>
    </div>

    <script>
        // 1. Notifikasi Revisi (SweetAlert)
        var rejectedCount = Number("{{ $rejectedCount ?? 0 }}");
        if (rejectedCount > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: 'Ada ' + rejectedCount + ' tiket ditolak Supervisor. Mohon cek tab "Proses Saya".',
                confirmButtonText: 'Lihat Tiket',
                confirmButtonColor: '#ef4444'
            }).then((result) => {
                if (result.isConfirmed) {
                    filterTab('process');
                }
            });
        }

        // 2. Logic Tab
        function filterTab(category) {
            // Reset Style Semua Tombol
            ['all', 'open', 'process', 'history'].forEach(id => {
                let btn = document.getElementById('tab-' + id);
                if(btn) {
                    btn.classList.remove('tab-active');
                    btn.classList.add('tab-inactive');
                }
            });

            // Set Style Tombol Aktif
            let activeBtn = document.getElementById('tab-' + category);
            if(activeBtn) {
                activeBtn.classList.remove('tab-inactive');
                activeBtn.classList.add('tab-active');
            }

            // Filter Baris Tabel
            const rows = document.querySelectorAll('.ticket-row');
            rows.forEach(row => {
                if (category === 'all') {
                    row.style.display = '';
                } else {
                    row.style.display = (row.getAttribute('data-filter') === category) ? '' : 'none';
                }
            });
        }

        // 3. Logic Search
        function filterSearch() {
            var input = document.getElementById("searchInput");
            var filter = input.value.toUpperCase();
            var rows = document.querySelectorAll(".ticket-row");

            rows.forEach(row => {
                var text = row.innerText.toUpperCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        }

        // 4. Logic Modal
        function showImage(src, title) {
            document.getElementById('modalImageSrc').src = src;
            document.getElementById('modalImageTitle').innerText = title;
            document.getElementById('imageModal').classList.remove('hidden');
        }
        function closeImageModal() { document.getElementById('imageModal').classList.add('hidden'); }

        function openStartModal(id, title) {
            let url = "{{ route('ticket.take', ':id') }}".replace(':id', id);
            document.getElementById('startForm').action = url;
            document.getElementById('startModal').classList.remove('hidden');
        }
        function closeStartModal() { document.getElementById('startModal').classList.add('hidden'); }

        function openFinishModal(id, title) {
            let url = "{{ route('ticket.finish', ':id') }}".replace(':id', id);
            document.getElementById('finishForm').action = url;
            document.getElementById('finishModal').classList.remove('hidden');
        }
        function closeFinishModal() { document.getElementById('finishModal').classList.add('hidden'); }
    </script>
</body>
</html>