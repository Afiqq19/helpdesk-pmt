<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - Supervisor PMT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

    <nav class="bg-gradient-to-r from-indigo-900 via-blue-900 to-indigo-900 text-white p-5 shadow-xl sticky top-0 z-50">
        <div class="max-w-[95%] mx-auto flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="bg-white/10 p-2 rounded-lg">
                    <i class="fas fa-file-invoice text-2xl text-blue-300"></i>
                </div>
                <div>
                    <h1 class="font-bold text-xl tracking-tight">REKAP & LAPORAN KERJA</h1>
                    <p class="text-xs text-blue-200">Management & Audit System</p>
                </div>
            </div>
            <a href="{{ route('supervisor.dashboard') }}" class="flex items-center gap-2 bg-white/10 hover:bg-white/20 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all border border-white/20">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </div>
    </nav>

    <div class="max-w-[95%] mx-auto py-8 px-4">
        
        <div class="glass-card p-8 rounded-2xl shadow-xl border border-white mb-10 transition-all hover:shadow-2xl">
            <div class="flex items-center gap-3 mb-6 border-b border-slate-100 pb-4">
                <i class="fas fa-sliders-h text-indigo-600 text-lg"></i>
                <h3 class="font-bold text-slate-800 text-lg uppercase tracking-wider">Parameter Filter</h3>
            </div>
            
            <form action="{{ route('spv.history') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-8 items-end">
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-500 uppercase tracking-widest ml-1">Mulai Dari</label>
                    <div class="relative">
                        <i class="fas fa-calendar-alt absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="w-full border-slate-200 border pl-12 pr-4 py-3 rounded-xl shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none text-slate-700 font-medium">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-500 uppercase tracking-widest ml-1">Sampai Dengan</label>
                    <div class="relative">
                        <i class="fas fa-calendar-check absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="w-full border-slate-200 border pl-12 pr-4 py-3 rounded-xl shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none text-slate-700 font-medium">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-500 uppercase tracking-widest ml-1">Spesialis Teknisi</label>
                    <div class="relative">
                        <i class="fas fa-user-cog absolute left-4 top-3.5 text-slate-400"></i>
                        <select name="technician_id" class="w-full border-slate-200 border pl-12 pr-4 py-3 rounded-xl shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none appearance-none bg-white text-slate-700 font-medium cursor-pointer">
                            <option value="">Semua Teknisi PMT</option>
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}" {{ request('technician_id') == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-indigo-600 text-white py-3.5 rounded-xl hover:bg-indigo-700 font-bold shadow-lg shadow-indigo-200 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>
                    <a href="{{ route('spv.history') }}" class="px-6 bg-slate-100 text-slate-500 py-3.5 rounded-xl hover:bg-slate-200 font-bold transition-all border border-slate-200 flex items-center justify-center">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-100">
            <div class="p-8 bg-slate-50 border-b border-slate-200 flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h3 class="font-bold text-slate-800 text-xl flex items-center gap-3">
                        <span class="bg-indigo-600 w-2 h-6 rounded-full"></span>
                        Data Laporan Ditemukan
                    </h3>
                    <p class="text-slate-500 text-sm mt-1">Total: <span class="font-bold text-indigo-600">{{ $tickets->count() }}</span> entri laporan terdaftar</p>
                </div>
                
                @if($startDate && $endDate)
                <form action="{{ route('spv.pdf') }}" method="GET" target="_blank">
                    <input type="hidden" name="start_date" value="{{ $startDate }}">
                    <input type="hidden" name="end_date" value="{{ $endDate }}">
                    <button type="submit" class="bg-red-500 text-white px-8 py-3.5 rounded-2xl hover:bg-red-600 font-bold shadow-lg shadow-red-200 transition-all transform hover:scale-105 flex items-center gap-3">
                        <i class="fas fa-file-pdf text-xl"></i> Export ke PDF Resmi
                    </button>
                </form>
                @else
                <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 px-6 py-3 rounded-2xl text-amber-700 text-sm font-semibold italic animate-pulse">
                    <i class="fas fa-info-circle text-lg"></i> Tentukan rentang tanggal untuk mengunduh laporan PDF
                </div>
                @endif
            </div>

            <div class="overflow-x-auto overflow-y-auto max-h-[800px]">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-white shadow-sm z-10">
                        <tr class="text-slate-400 uppercase text-xs tracking-[0.15em] font-bold">
                            <th class="px-8 py-6 border-b">Detail Masalah</th>
                            <th class="px-8 py-6 border-b text-center">Waktu Eksekusi</th>
                            <th class="px-8 py-6 border-b">Catatan Teknis</th>
                            <th class="px-8 py-6 border-b">Dokumentasi Foto</th>
                            <th class="px-8 py-6 border-b text-center">Status Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($tickets as $ticket)
                        <tr class="hover:bg-slate-50/80 transition-all group">
                            <td class="px-8 py-8">
                                <div class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-lg font-mono font-bold text-xs inline-block mb-3 border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                    #{{ $ticket->ticket_code }}
                                </div>
                                <div class="font-bold text-slate-800 text-lg group-hover:text-indigo-600 transition-colors">{{ $ticket->title }}</div>
                                <div class="text-sm text-slate-500 mt-2 flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-red-500"></i> {{ $ticket->location }}
                                </div>
                            </td>

                            <td class="px-8 py-8">
                                <div class="w-56 mx-auto bg-white border border-slate-200 rounded-2xl p-4 shadow-sm group-hover:shadow-md transition-all">
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center">
                                            <span class="text-[10px] uppercase font-bold text-slate-400">Lapor</span>
                                            <span class="text-xs font-bold text-slate-700">{{ $ticket->created_at->format('d/m H:i') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-[10px] uppercase font-bold text-blue-400">Mulai</span>
                                            <span class="text-xs font-bold text-blue-600">{{ $ticket->started_at ? \Carbon\Carbon::parse($ticket->started_at)->format('H:i') : '-' }}</span>
                                        </div>
                                        <div class="flex justify-between items-center border-t border-slate-100 pt-3">
                                            <span class="text-[10px] uppercase font-bold text-green-400">Selesai</span>
                                            <span class="text-xs font-bold text-green-600">{{ $ticket->finished_at ? \Carbon\Carbon::parse($ticket->finished_at)->format('H:i') : '-' }}</span>
                                        </div>
                                    </div>
                                    @if($ticket->started_at && $ticket->finished_at)
                                    <div class="mt-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl text-center text-sm font-black border border-indigo-100">
                                        <i class="fas fa-hourglass-half mr-2"></i> {{ ceil(\Carbon\Carbon::parse($ticket->started_at)->floatDiffInMinutes(\Carbon\Carbon::parse($ticket->finished_at))) }} Menit
                                    </div>
                                    @endif
                                </div>
                            </td>

                            <td class="px-8 py-8">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-500">
                                        {{ substr($ticket->technician->name ?? 'T', 0, 1) }}
                                    </div>
                                    <div class="font-bold text-slate-800 text-base">{{ $ticket->technician->name ?? '-' }}</div>
                                </div>
                                <div class="p-4 bg-amber-50/50 border border-amber-100 rounded-2xl text-sm text-slate-600 italic leading-relaxed">
                                    <i class="fas fa-quote-left text-amber-300 mr-2"></i> {{ $ticket->technician_note ?? 'Tidak ada catatan teknis.' }}
                                </div>
                            </td>

                            <td class="px-8 py-8">
                                <div class="grid grid-cols-2 gap-3">
                                    @if($ticket->image_before)
                                    <button onclick="showImage('{{ asset('/storage/' . $ticket->image_before) }}', 'Kondisi Pelaporan')" class="group/img relative overflow-hidden rounded-xl border border-slate-200 h-14 bg-slate-50 flex items-center justify-center hover:border-blue-500 transition-all">
                                        <i class="fas fa-image text-blue-500 text-lg"></i>
                                        <span class="absolute bottom-0 inset-x-0 bg-blue-600 text-[8px] text-white font-bold uppercase text-center py-0.5 opacity-0 group-hover/img:opacity-100 transition-opacity">Awal</span>
                                    </button>
                                    @endif
                                    @if($ticket->image_start_work)
                                    <button onclick="showImage('{{ asset('/storage/' . $ticket->image_start_work) }}', 'Bukti Mulai Kerja')" class="group/img relative overflow-hidden rounded-xl border border-slate-200 h-14 bg-slate-50 flex items-center justify-center hover:border-indigo-500 transition-all">
                                        <i class="fas fa-camera text-indigo-500 text-lg"></i>
                                        <span class="absolute bottom-0 inset-x-0 bg-indigo-600 text-[8px] text-white font-bold uppercase text-center py-0.5 opacity-0 group-hover/img:opacity-100 transition-opacity">Mulai</span>
                                    </button>
                                    @endif
                                    @if($ticket->image_after)
                                    <button onclick="showImage('{{ asset('/storage/' . $ticket->image_after) }}', 'Hasil Selesai')" class="group/img relative overflow-hidden rounded-xl border border-slate-200 h-14 bg-slate-50 flex items-center justify-center hover:border-green-500 transition-all">
                                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                                        <span class="absolute bottom-0 inset-x-0 bg-green-600 text-[8px] text-white font-bold uppercase text-center py-0.5 opacity-0 group-hover/img:opacity-100 transition-opacity">Final</span>
                                    </button>
                                    @endif
                                    @if($ticket->image_sparepart)
                                    <button onclick="showImage('{{ asset('/storage/' . $ticket->image_sparepart) }}', 'Nota / Sparepart')" class="group/img relative overflow-hidden rounded-xl border border-slate-200 h-14 bg-slate-50 flex items-center justify-center hover:border-orange-500 transition-all">
                                        <i class="fas fa-receipt text-orange-500 text-lg"></i>
                                        <span class="absolute bottom-0 inset-x-0 bg-orange-600 text-[8px] text-white font-bold uppercase text-center py-0.5 opacity-0 group-hover/img:opacity-100 transition-opacity">Nota</span>
                                    </button>
                                    @endif
                                </div>
                            </td>

                            <td class="px-8 py-8 text-center">
                                @if($ticket->status == 'completed')
                                    <div class="bg-green-100 text-green-700 px-4 py-2 rounded-2xl text-xs font-black border border-green-200 inline-block shadow-sm">
                                        <i class="fas fa-check-double mr-1"></i> SELESAI
                                    </div>
                                @else
                                    <div class="bg-red-100 text-red-700 px-4 py-2 rounded-2xl text-xs font-black border border-red-200 inline-block shadow-sm">
                                        <i class="fas fa-times mr-1"></i> DITOLAK
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-32">
                                <div class="opacity-20 mb-4">
                                    <i class="fas fa-folder-open text-8xl"></i>
                                </div>
                                <h4 class="text-xl font-bold text-slate-400">Tidak Ada Data Yang Ditemukan</h4>
                                <p class="text-slate-400 text-sm">Sesuaikan filter tanggal untuk melihat data historis.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="imageModal" class="fixed inset-0 bg-slate-900/95 hidden z-[100] flex justify-center items-center p-6 backdrop-blur-md">
        <div class="bg-white rounded-[2rem] max-w-5xl w-full p-2 relative shadow-2xl overflow-hidden animate-zoom-in">
            <div class="flex justify-between items-center p-6 border-b border-slate-100">
                <h3 id="modalImageTitle" class="font-bold text-xl text-slate-800 flex items-center gap-2">
                    <i class="fas fa-search-plus text-indigo-600"></i> Preview Bukti
                </h3>
                <button onclick="closeImageModal()" class="w-12 h-12 flex items-center justify-center bg-slate-100 text-slate-400 hover:bg-red-500 hover:text-white rounded-full transition-all text-xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4 bg-slate-50 flex justify-center rounded-b-[1.8rem]">
                <img id="modalImageSrc" src="" class="max-h-[70vh] w-auto mx-auto object-contain rounded-xl shadow-2xl shadow-indigo-200" alt="Bukti">
            </div>
        </div>
    </div>

    <script>
        function showImage(src, title) {
            document.getElementById('modalImageSrc').src = src;
            document.getElementById('modalImageTitle').innerText = title;
            document.getElementById('imageModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Lock scroll
        }
        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.body.style.overflow = 'auto'; // Unlock scroll
        }

        // Close on Background Click
        window.onclick = function(event) {
            let modal = document.getElementById('imageModal');
            if (event.target == modal) {
                closeImageModal();
            }
        }
    </script>

    <style>
        @keyframes zoom-in {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .animate-zoom-in { animation: zoom-in 0.3s ease-out; }
    </style>
</body>
</html>