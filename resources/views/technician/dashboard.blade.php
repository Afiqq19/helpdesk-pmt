@extends('layouts.app')

@section('title', 'Dashboard Teknisi - Helpdesk PMT')
@section('page_title', 'Tugas & Pengerjaan Lapangan')
@section('page_subtitle', 'Ambil tiket baru, dokumentasikan perbaikan, dan laporkan penyelesaian')

@section('content')
<!-- REVISION WARNING BANNER (JIKA ADA REVISI DARI SPV) -->
@if(isset($rejectedCount) && $rejectedCount > 0)
    <div class="p-5 rounded-3xl bg-rose-50 border border-rose-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 animate-pulse">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-rose-500 text-white flex items-center justify-center text-lg shadow-md shadow-rose-500/30">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-sm text-rose-900 leading-tight">Perhatian: Ada {{ $rejectedCount }} Tiket Perlu Revisi!</h4>
                <p class="text-xs text-rose-700 mt-0.5">Supervisor meminta perbaikan pengerjaan. Mohon periksa catatan pada tab "Sedang Diproses".</p>
            </div>
        </div>
        <button onclick="filterTab('process')" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-sm">
            Lihat Tiket Revisi
        </button>
    </div>
@endif

<!-- STAT CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    
    <div onclick="filterTab('open')" class="cursor-pointer bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-blue-300 transition group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tiket Tersedia</p>
                <h3 class="text-3xl font-extrabold text-blue-600 mt-1">{{ $stats['open'] }}</h3>
                <span class="text-[10px] text-blue-600 font-semibold bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-2">
                    Belum Diambil
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl border border-blue-100 group-hover:bg-blue-600 group-hover:text-white transition">
                <i class="fas fa-bullhorn"></i>
            </div>
        </div>
    </div>

    <div onclick="filterTab('process')" class="cursor-pointer bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-300 transition group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sedang Dikerjakan</p>
                <h3 class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['my_process'] }}</h3>
                <span class="text-[10px] text-amber-700 font-semibold bg-amber-50 px-2 py-0.5 rounded-full inline-block mt-2">
                    Tugas Aktif Saya
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl border border-amber-100 group-hover:bg-amber-600 group-hover:text-white transition">
                <i class="fas fa-screwdriver-wrench"></i>
            </div>
        </div>
    </div>

    <div onclick="filterTab('history')" class="cursor-pointer bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-300 transition group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Selesai Bulan Ini</p>
                <h3 class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['my_completed'] }}</h3>
                <span class="text-[10px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-2">
                    Tuntas Terverifikasi
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl border border-emerald-100 group-hover:bg-emerald-600 group-hover:text-white transition">
                <i class="fas fa-circle-check"></i>
            </div>
        </div>
    </div>

</div>

<!-- MAIN TICKETS TABLE WITH SEGMENTED TABS -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
    
    <!-- SEGMENTED TABS HEADER -->
    <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-slate-50/50">
        
        <div class="inline-flex p-1 bg-slate-200/70 rounded-2xl w-full sm:w-auto text-xs font-bold">
            <button type="button" onclick="filterTab('all')" id="tab-all" class="px-4 py-2 rounded-xl bg-white text-slate-900 shadow-sm transition">
                Semua Tiket
            </button>
            <button type="button" onclick="filterTab('open')" id="tab-open" class="px-4 py-2 rounded-xl text-slate-600 hover:text-slate-900 transition">
                Tiket Tersedia ({{ $stats['open'] }})
            </button>
            <button type="button" onclick="filterTab('process')" id="tab-process" class="px-4 py-2 rounded-xl text-slate-600 hover:text-slate-900 transition relative">
                Sedang Dikerjakan ({{ $stats['my_process'] }})
                @if(isset($rejectedCount) && $rejectedCount > 0)
                    <span class="ml-1 px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[9px]">{{ $rejectedCount }}!</span>
                @endif
            </button>
            <button type="button" onclick="filterTab('history')" id="tab-history" class="px-4 py-2 rounded-xl text-slate-600 hover:text-slate-900 transition">
                Riwayat Selesai
            </button>
        </div>

        <!-- SEARCH INPUT -->
        <div class="w-full md:w-72 relative">
            <i class="fas fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
            <input type="text" id="searchInput" onkeyup="filterSearch()" placeholder="Cari tiket, lokasi..." class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500 outline-none shadow-sm transition">
        </div>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">Kode Tiket</th>
                    <th class="px-5 py-3.5">Detail Kendala & Lokasi</th>
                    <th class="px-5 py-3.5">Status Pengerjaan</th>
                    <th class="px-5 py-3.5 text-center">Dokumentasi</th>
                    <th class="px-5 py-3.5 text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                @forelse($tickets as $ticket)
                @php
                    $filterCategory = 'history'; 
                    if ($ticket->status == 'open') $filterCategory = 'open';
                    elseif (in_array($ticket->status, ['in_progress', 'waiting_approval', 'rejected'])) $filterCategory = 'process';
                @endphp

                <tr class="ticket-row hover:bg-slate-50/80 transition-colors" data-filter="{{ $filterCategory }}">
                    
                    <td class="px-5 py-4 align-top w-40">
                        <span class="font-mono text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg border border-blue-100 inline-block mb-1">
                            {{ $ticket->ticket_code }}
                        </span>
                        <div class="text-[11px] text-slate-400 space-y-0.5 mt-1 font-mono">
                            <div><i class="far fa-calendar text-[10px] mr-1"></i>{{ $ticket->created_at->format('d/m/Y') }}</div>
                            <div><i class="far fa-clock text-[10px] mr-1"></i>{{ $ticket->created_at->format('H:i') }} WIB</div>
                        </div>
                    </td>

                    <td class="px-5 py-4 align-top">
                        <h4 class="font-bold text-slate-900 text-sm mb-1 leading-snug">{{ $ticket->title }}</h4>
                        
                        @if($ticket->status == 'rejected' && $ticket->rejection_note)
                            <div class="bg-rose-50 border border-rose-200/80 p-2.5 rounded-xl mb-2">
                                <span class="text-[10px] font-extrabold text-rose-700 uppercase flex items-center gap-1">
                                    <i class="fas fa-triangle-exclamation"></i> Catatan Revisi Supervisor:
                                </span>
                                <p class="text-xs text-rose-600 italic mt-0.5">"{{ $ticket->rejection_note }}"</p>
                            </div>
                        @endif

                        <div class="flex items-center gap-1.5 text-xs text-slate-600 mb-1.5">
                            <i class="fas fa-location-dot text-rose-500 text-xs"></i>
                            <span class="font-semibold">{{ $ticket->location }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 bg-slate-50 p-2 rounded-xl border border-slate-200/60 leading-relaxed italic">
                            "{{ Str::limit($ticket->description, 90) }}"
                        </p>
                    </td>

                    <td class="px-5 py-4 align-top">
                        @if($ticket->status == 'open')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Siap Dikerjakan
                            </span>
                        @elseif($ticket->status == 'in_progress')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span> Sedang Dikerjakan
                            </span>
                        @elseif($ticket->status == 'waiting_approval')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                <i class="fas fa-hourglass-half"></i> Menunggu SPV
                            </span>
                        @elseif($ticket->status == 'rejected')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 animate-pulse">
                                <i class="fas fa-rotate-left"></i> Perlu Revisi
                            </span>
                        @elseif($ticket->status == 'approval')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <i class="fas fa-circle-check"></i> Selesai
                            </span>
                        @endif
                    </td>

                    <td class="px-5 py-4 align-top text-center w-32">
                        <div class="flex flex-col gap-1.5">
                            @if($ticket->image_before)
                                <button type="button" onclick="showImageModal('{{ asset('storage/' . $ticket->image_before) }}', 'Foto Laporan User')" class="px-2 py-1 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-700 text-[10px] font-bold flex items-center justify-center gap-1 transition">
                                    <i class="fas fa-camera text-slate-400"></i> User
                                </button>
                            @endif
                            @if($ticket->image_start_work)
                                <button type="button" onclick="showImageModal('{{ asset('storage/' . $ticket->image_start_work) }}', 'Foto Mulai Kerja')" class="px-2 py-1 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold flex items-center justify-center gap-1 transition">
                                    <i class="fas fa-play text-blue-500"></i> Awal
                                </button>
                            @endif
                            @if($ticket->image_after)
                                <button type="button" onclick="showImageModal('{{ asset('storage/' . $ticket->image_after) }}', 'Foto Hasil Perbaikan')" class="px-2 py-1 rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-bold flex items-center justify-center gap-1 transition">
                                    <i class="fas fa-check text-emerald-500"></i> Akhir
                                </button>
                            @endif
                        </div>
                    </td>

                    <td class="px-5 py-4 align-middle text-center w-40">
                        @if($ticket->status == 'open')
                            <button onclick="openStartModal('{{ $ticket->id }}', '{{ $ticket->title }}')" class="w-full px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold shadow-md shadow-blue-500/20 transition transform active:scale-95 flex items-center justify-center gap-1.5">
                                <i class="fas fa-play text-[10px]"></i> Ambil Tiket
                            </button>
                        @elseif($ticket->status == 'in_progress' && $ticket->technician_id == Auth::id())
                            <button onclick="openFinishModal('{{ $ticket->id }}', '{{ $ticket->title }}')" class="w-full px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold shadow-md shadow-emerald-500/20 transition transform active:scale-95 flex items-center justify-center gap-1.5">
                                <i class="fas fa-check text-xs"></i> Lapor Selesai
                            </button>
                        @elseif($ticket->status == 'rejected')
                            <button onclick="openFinishModal('{{ $ticket->id }}', '{{ $ticket->title }}')" class="w-full px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-500/20 transition transform active:scale-95 flex items-center justify-center gap-1.5">
                                <i class="fas fa-rotate-left text-xs"></i> Perbaiki & Kirim
                            </button>
                        @elseif($ticket->status == 'waiting_approval')
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-400 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200">
                                <i class="fas fa-clock"></i> Review SPV
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-100">
                                <i class="fas fa-check-double"></i> Closed
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                        <i class="fas fa-inbox text-3xl mb-2 text-slate-300"></i>
                        <p class="font-medium text-xs">Belum ada tiket untuk kategori yang dipilih.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL MULAI PENGERJAAN -->
<div id="startModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeStartModal()"></div>
    <div class="relative bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-10">
        <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-6 py-4 text-white flex justify-between items-center shadow-md">
            <div>
                <h3 class="font-bold text-sm">Mulai Pengerjaan Tiket</h3>
                <p class="text-[11px] text-blue-100">Upload foto awal di lokasi kerusakan</p>
            </div>
            <button onclick="closeStartModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="startForm" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Kondisi Awal (Wajib)</label>
                <div class="border-2 border-dashed border-slate-300 hover:border-blue-500 rounded-2xl p-6 text-center cursor-pointer bg-slate-50 transition relative">
                    <input type="file" name="image_start_work" required accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" onchange="previewStartImage(event)">
                    <div id="startImgPlaceholder" class="text-slate-400 space-y-1">
                        <i class="fas fa-camera text-3xl text-blue-500"></i>
                        <p class="text-xs font-bold text-slate-700">Pilih Foto / Jepret Kamera</p>
                        <p class="text-[10px] text-slate-400">Format JPG, PNG (Maks 5MB)</p>
                    </div>
                    <img id="startImgPreview" class="hidden max-h-48 mx-auto rounded-xl object-contain shadow-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeStartModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/30">Mulai Bekerja</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL LAPOR SELESAI -->
<div id="finishModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeFinishModal()"></div>
    <div class="relative bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-10">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-4 text-white flex justify-between items-center shadow-md">
            <div>
                <h3 class="font-bold text-sm">Lapor Pekerjaan Selesai</h3>
                <p class="text-[11px] text-emerald-100">Kirim dokumentasi hasil perbaikan ke Supervisor</p>
            </div>
            <button onclick="closeFinishModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="finishForm" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto Hasil Akhir (Wajib)</label>
                <input type="file" name="image_after" required accept="image/*" class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-200 rounded-xl p-2 bg-slate-50">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Catatan Teknis / Solusi Perbaikan</label>
                <textarea name="technician_note" rows="3" required placeholder="Jelaskan tindakan perbaikan yang telah dilakukan..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Foto Nota / Sparepart (Opsional)</label>
                <input type="file" name="image_sparepart" accept="image/*" class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 border border-slate-200 rounded-xl p-2 bg-slate-50">
            </div>

            <div class="flex justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeFinishModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/30">Kirim ke Supervisor</button>
            </div>
        </form>
    </div>
</div>

<!-- IMAGE PREVIEW MODAL -->
<div id="imageModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" onclick="closeImageModal()"></div>
    <div class="relative bg-white rounded-3xl p-4 max-w-2xl w-full z-10 shadow-2xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-100 mb-3">
            <h4 id="modalImageTitle" class="font-bold text-xs uppercase text-slate-700">Preview Foto</h4>
            <button onclick="closeImageModal()" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="rounded-2xl overflow-hidden bg-slate-950 flex items-center justify-center max-h-[70vh]">
            <img id="modalImageSrc" src="" class="max-w-full max-h-[70vh] object-contain">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filterTab(category) {
        ['all', 'open', 'process', 'history'].forEach(id => {
            let btn = document.getElementById('tab-' + id);
            if(btn) {
                btn.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btn.classList.add('text-slate-600');
            }
        });

        let activeBtn = document.getElementById('tab-' + category);
        if(activeBtn) {
            activeBtn.classList.remove('text-slate-600');
            activeBtn.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
        }

        const rows = document.querySelectorAll('.ticket-row');
        rows.forEach(row => {
            if (category === 'all') {
                row.style.display = '';
            } else {
                row.style.display = (row.getAttribute('data-filter') === category) ? '' : 'none';
            }
        });
    }

    function filterSearch() {
        var filter = document.getElementById("searchInput").value.toUpperCase();
        var rows = document.querySelectorAll(".ticket-row");
        rows.forEach(row => {
            var text = row.innerText.toUpperCase();
            row.style.display = text.includes(filter) ? "" : "none";
        });
    }

    function showImageModal(src, title) {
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

    function previewStartImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('startImgPlaceholder').classList.add('hidden');
                const preview = document.getElementById('startImgPreview');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
