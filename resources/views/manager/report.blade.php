<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Export - Manager</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        .sidebar-gradient { background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); }
        .nav-item-active { background: linear-gradient(90deg, rgba(59,130,246,0.1) 0%, rgba(59,130,246,0) 100%); border-left: 4px solid #3b82f6; color: #3b82f6; }
        
        /* Timeline CSS */
        .timeline-item { position: relative; padding-left: 24px; padding-bottom: 24px; border-left: 2px dashed #e2e8f0; }
        .timeline-item:last-child { border-left: none; }
        .timeline-dot { position: absolute; left: -6px; top: 0; width: 10px; height: 10px; border-radius: 50%; background: #cbd5e1; border: 2px solid #fff; box-shadow: 0 0 0 2px #cbd5e1; }
        .timeline-dot.active { background: #3b82f6; box-shadow: 0 0 0 4px #dbeafe; }
        .timeline-dot.success { background: #10b981; box-shadow: 0 0 0 4px #d1fae5; }

        /* Modal Animation */
        #detailModal { transition: opacity 0.3s ease; }
        #detailModal.hidden { opacity: 0; pointer-events: none; }
        #detailModal:not(.hidden) { opacity: 1; pointer-events: auto; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-800">

    <aside class="w-64 sidebar-gradient text-white flex flex-col shadow-2xl hidden md:flex z-20">
        <div class="h-20 flex items-center px-6 border-b border-slate-700/50">
            <h1 class="font-bold text-lg tracking-wide">EXECUTIVE</h1>
        </div>
        <div class="flex-1 py-6 space-y-2">
            <a href="{{ route('manager.dashboard') }}" class="flex items-center px-6 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <i class="fas fa-home w-6 mr-3"></i> Dashboard
            </a>
            <a href="{{ route('manager.report') }}" class="nav-item-active flex items-center px-6 py-3 text-sm font-medium transition">
                <i class="fas fa-file-invoice w-6 mr-3"></i> Laporan
            </a>
        </div>
        <div class="p-4 border-t border-slate-700/50">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="flex items-center gap-3 text-sm text-slate-400 hover:text-red-400 w-full px-4 py-3 rounded-lg transition hover:bg-slate-800">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F1F5F9]">
        <main class="flex-1 overflow-y-auto p-8">
            <h2 class="text-2xl font-bold text-slate-800 mb-6">Laporan & Arsip Tiket</h2>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-6">
                <form action="{{ route('manager.report') }}" method="GET" class="flex gap-4 items-end">
                    <div class="flex-1"><label class="block text-xs font-bold text-slate-500 mb-1">Dari Tanggal</label><input type="date" name="start_date" value="{{ $startDate }}" class="w-full border rounded-lg p-2 text-sm"></div>
                    <div class="flex-1"><label class="block text-xs font-bold text-slate-500 mb-1">Sampai Tanggal</label><input type="date" name="end_date" value="{{ $endDate }}" class="w-full border rounded-lg p-2 text-sm"></div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-slate-500 mb-1">Status</label>
                        <select name="status" class="w-full border rounded-lg p-2 text-sm bg-white">
                            <option value="all">Semua</option>
                            <option value="completed">Selesai</option>
                            <option value="process">Proses</option>
                        </select>
                    </div>
                    <button class="bg-slate-800 text-white px-5 py-2 rounded-lg text-sm font-bold shadow hover:bg-slate-900">Filter</button>
                    <a href="{{ route('manager.report.pdf', request()->all()) }}" class="bg-red-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-red-700 transition flex items-center shadow">
                        <i class="fas fa-file-pdf mr-2"></i> Export All
                    </a>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                        <tr>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Tiket</th>
                            <th class="p-4">Pelapor</th>
                            <th class="p-4">Teknisi</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($tickets as $ticket)
                        
                        {{-- LOGIKA SUPERVISOR: RAW ASSET STORAGE --}}
                        @php
                            $detailData = [
                                'title' => $ticket->title,
                                'code' => $ticket->ticket_code,
                                'user' => $ticket->user->name,
                                'tech' => $ticket->technician->name ?? '-',
                                'location' => $ticket->location,
                                'desc' => $ticket->description,
                                'date_created' => $ticket->created_at->translatedFormat('d M Y H:i'),
                                'status' => $ticket->status,
                                'tech_id' => $ticket->technician_id,
                                
                                // === LOGIC SAMA PERSIS SUPERVISOR ===
                                'img_before' => $ticket->image_before ? asset('storage/' . $ticket->image_before) : null,
                                'img_start_work' => $ticket->image_start_work ? asset('storage/' . $ticket->image_start_work) : null,
                                'img_after' => $ticket->image_after ? asset('storage/' . $ticket->image_after) : null,
                                // =====================================
                                
                                'pdf_link' => route('manager.report.single.pdf', $ticket->id)
                            ];
                        @endphp

                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4">{{ $ticket->created_at->format('d/m/Y') }}</td>
                            <td class="p-4 font-bold">{{ $ticket->title }}<br><span class="text-xs font-normal text-slate-400">{{ $ticket->ticket_code }}</span></td>
                            <td class="p-4">{{ $ticket->user->name }}</td>
                            <td class="p-4">{{ $ticket->technician->name ?? '-' }}</td>
                            <td class="p-4 text-center">
                                <span class="px-2 py-1 rounded text-xs font-bold {{ $ticket->status == 'approval' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $ticket->status }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button 
                                        type="button"
                                        data-detail="{{ json_encode($detailData) }}"
                                        onclick="openDetailModal(JSON.parse(this.getAttribute('data-detail')))" 
                                        class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-200 transition border border-blue-100" 
                                        title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-400">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="detailModal" class="fixed inset-0 z-50 flex justify-center items-center hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal()"></div>
        <div class="modal-content bg-white w-full max-w-5xl rounded-2xl shadow-2xl flex flex-col max-h-[90vh] overflow-hidden relative z-10 mx-4">
            
            <div class="p-6 border-b flex justify-between items-center bg-white sticky top-0 z-20">
                <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-ticket-alt text-blue-600"></i> Detail Tiket
                </h3>
                <button onclick="closeModal()" class="text-slate-400 hover:text-red-500 text-2xl">&times;</button>
            </div>

            <div class="p-6 overflow-y-auto bg-[#F8FAFC]">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="lg:col-span-1 space-y-4">
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                            <h4 class="font-bold text-slate-800 text-sm mb-3 border-b pb-2">INFO TIKET</h4>
                            <div class="space-y-3 text-sm text-slate-600">
                                <div><span class="text-slate-400 block text-xs font-bold uppercase">Judul</span> <span class="font-bold text-slate-800" id="modalTitle">-</span></div>
                                <div><span class="text-slate-400 block text-xs font-bold uppercase">Kode</span> <span class="font-mono bg-slate-100 px-2 py-0.5 rounded text-xs" id="modalCode">-</span></div>
                                <div><span class="text-slate-400 block text-xs font-bold uppercase">Pelapor</span> <span class="font-medium" id="modalUser">-</span></div>
                                <div><span class="text-slate-400 block text-xs font-bold uppercase">Lokasi</span> <span class="font-medium" id="modalLocation">-</span></div>
                                <div><span class="text-slate-400 block text-xs font-bold uppercase">Deskripsi</span> <p class="bg-slate-50 p-2 rounded mt-1 border border-slate-100" id="modalDesc">-</p></div>
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                            <h4 class="font-bold text-slate-800 text-sm mb-3 border-b pb-2">STATUS</h4>
                            <div class="pl-2 space-y-0">
                                <div class="timeline-item">
                                    <div class="timeline-dot active"></div>
                                    <p class="text-xs font-bold text-slate-700">Tiket Dibuat</p>
                                    <p class="text-[10px] text-slate-400" id="dateCreated">-</p>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot" id="dotTech"></div>
                                    <p class="text-xs font-bold text-slate-700">Teknisi: <span id="modalTech" class="text-blue-600">-</span></p>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot" id="dotDone"></div>
                                    <p class="text-xs font-bold text-slate-700">Selesai Dikerjakan</p>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot" id="dotApprove"></div>
                                    <p class="text-xs font-bold text-slate-700">Approved Supervisor</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm h-full">
                            <h4 class="font-bold text-slate-800 text-sm mb-4 border-b pb-2">DOKUMENTASI FOTO</h4>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs font-bold text-slate-500 mb-2">1. Foto Awal (Laporan)</p>
                                    <div class="aspect-video bg-slate-100 rounded-lg overflow-hidden border border-slate-200 relative flex items-center justify-center group">
                                        <img id="imgAwal" src="" class="w-full h-full object-cover hidden cursor-zoom-in hover:scale-105 transition duration-500" onclick="window.open(this.src)">
                                        <div id="noImgAwal" class="text-slate-400 text-xs flex flex-col items-center">
                                            <i class="fas fa-image text-3xl mb-1 opacity-30"></i> Kosong
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <p class="text-xs font-bold text-slate-500 mb-2">2. Foto Proses Pengerjaan</p>
                                    <div class="aspect-video bg-slate-100 rounded-lg overflow-hidden border border-slate-200 relative flex items-center justify-center group">
                                        <img id="imgProses" src="" class="w-full h-full object-cover hidden cursor-zoom-in hover:scale-105 transition duration-500" onclick="window.open(this.src)">
                                        <div id="noImgProses" class="text-slate-400 text-xs flex flex-col items-center">
                                            <i class="fas fa-image text-2xl mb-1 opacity-30"></i> Kosong
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <p class="text-xs font-bold text-slate-500 mb-2">3. Foto Hasil Akhir</p>
                                    <div class="aspect-video bg-slate-100 rounded-lg overflow-hidden border border-slate-200 relative flex items-center justify-center group">
                                        <img id="imgHasil" src="" class="w-full h-full object-cover hidden cursor-zoom-in hover:scale-105 transition duration-500" onclick="window.open(this.src)">
                                        <div id="noImgHasil" class="text-slate-400 text-xs flex flex-col items-center">
                                            <i class="fas fa-image text-2xl mb-1 opacity-50"></i> Kosong
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="p-4 border-t bg-white flex justify-end gap-2">
                <a id="btnPdfModal" href="#" target="_blank" class="px-6 py-2 bg-red-600 text-white rounded-lg font-bold text-sm hover:bg-red-700 transition shadow-lg shadow-red-500/30">
                    <i class="fas fa-print mr-1"></i> Cetak PDF
                </a>
                <button onclick="closeModal()" class="px-6 py-2 bg-slate-800 text-white rounded-lg font-bold text-sm hover:bg-slate-900 transition shadow-lg shadow-slate-500/30">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('detailModal');
        const modalContent = modal.querySelector('.modal-content');

        function openDetailModal(data) {
            // 1. Isi Teks
            document.getElementById('modalTitle').innerText = data.title;
            document.getElementById('modalCode').innerText = data.code;
            document.getElementById('modalUser').innerText = data.user;
            document.getElementById('modalTech').innerText = data.tech;
            document.getElementById('modalLocation').innerText = data.location;
            document.getElementById('modalDesc').innerText = data.desc;
            document.getElementById('dateCreated').innerText = data.date_created + ' WIB';

            // 2. Link PDF
            document.getElementById('btnPdfModal').href = data.pdf_link;

            // 3. Logic Gambar
            showImage('imgAwal', 'noImgAwal', data.img_before);
            showImage('imgProses', 'noImgProses', data.img_start_work);
            showImage('imgHasil', 'noImgHasil', data.img_after);

            // 4. Logic Timeline
            resetTimeline();
            if (data.tech_id) document.getElementById('dotTech').classList.add('active');
            
            if (data.status === 'waiting_approval' || data.status === 'approval') {
                document.getElementById('dotTech').classList.add('active');
                document.getElementById('dotDone').classList.add('active');
            }
            
            if (data.status === 'approval') {
                document.getElementById('dotTech').classList.remove('active'); document.getElementById('dotTech').classList.add('success');
                document.getElementById('dotDone').classList.remove('active'); document.getElementById('dotDone').classList.add('success');
                document.getElementById('dotApprove').classList.add('success');
            }

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modalContent.classList.remove('scale-95');
                modalContent.classList.add('scale-100');
            }, 10);
        }

        // Helper Gambar
        function showImage(imgId, noImgId, url) {
            const imgEl = document.getElementById(imgId);
            const noImgEl = document.getElementById(noImgId);

            if (url) { 
                imgEl.src = url;
                imgEl.classList.remove('hidden');
                noImgEl.classList.add('hidden');
            } else {
                imgEl.classList.add('hidden');
                noImgEl.classList.remove('hidden');
            }
        }

        function closeModal() {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function resetTimeline() {
            ['dotTech', 'dotDone', 'dotApprove'].forEach(id => {
                const el = document.getElementById(id);
                el.classList.remove('active', 'success');
            });
        }
    </script>

</body>
</html>