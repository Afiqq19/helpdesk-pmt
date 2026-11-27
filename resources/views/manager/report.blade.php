@extends('layouts.app')

@section('title', 'Laporan & Arsip - Manager PMT')
@section('page_title', 'Laporan & Rekapitulasi Tiket')
@section('page_subtitle', 'Filter periode data dan export Berita Acara Pengerjaan (PDF)')

@section('content')
<!-- FILTER CARD -->
<div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/80 shadow-sm mb-6">
    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
        <i class="fas fa-sliders text-blue-600 text-sm"></i>
        <h4 class="font-bold text-xs uppercase tracking-wider text-slate-700">Filter Parameter Laporan</h4>
    </div>

    <form action="{{ route('manager.report') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Mulai Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status Tiket</label>
            <select name="status" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="all">Semua Status</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai (Approval)</option>
                <option value="process" {{ request('status') == 'process' ? 'selected' : '' }}>Dalam Proses</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center justify-center gap-1.5">
                <i class="fas fa-filter text-xs"></i>
                <span>Terapkan</span>
            </button>
            <a href="{{ route('manager.report.pdf', request()->all()) }}" target="_blank" class="py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition shadow-md shadow-rose-600/30 flex items-center justify-center gap-1.5 flex-shrink-0">
                <i class="fas fa-file-pdf text-xs"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </form>
</div>

<!-- DATA TABLE CONTAINER -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-700">Daftar Tiket Terfilter</h4>
        <span class="text-xs font-semibold text-slate-500">Total: {{ $tickets->count() }} Data</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5">Tiket & Kode</th>
                    <th class="px-5 py-3.5">Pelapor & Lokasi</th>
                    <th class="px-5 py-3.5">Teknisi Penanggung Jawab</th>
                    <th class="px-5 py-3.5 text-center">Status</th>
                    <th class="px-5 py-3.5 text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                @forelse($tickets as $ticket)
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
                        'img_before' => $ticket->image_before ? asset('storage/' . $ticket->image_before) : null,
                        'img_start_work' => $ticket->image_start_work ? asset('storage/' . $ticket->image_start_work) : null,
                        'img_after' => $ticket->image_after ? asset('storage/' . $ticket->image_after) : null,
                        'pdf_link' => route('manager.report.single.pdf', $ticket->id)
                    ];
                @endphp
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-5 py-3.5 text-slate-500 font-mono">
                        {{ $ticket->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="font-bold text-slate-900 block leading-tight">{{ $ticket->title }}</span>
                        <span class="font-mono text-[10px] text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100 inline-block mt-0.5">
                            {{ $ticket->ticket_code }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="font-semibold text-slate-800 block">{{ $ticket->user->name }}</span>
                        <span class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                            <i class="fas fa-location-dot text-rose-500 text-[10px]"></i> {{ $ticket->location }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        @if($ticket->technician)
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-[10px]">
                                    {{ substr($ticket->technician->name, 0, 2) }}
                                </div>
                                <span class="font-semibold text-slate-800">{{ $ticket->technician->name }}</span>
                            </div>
                        @else
                            <span class="text-slate-400 italic">Belum Ditugaskan</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        @if($ticket->status === 'approval')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Selesai
                            </span>
                        @elseif($ticket->status === 'waiting_approval')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                Menunggu Validasi
                            </span>
                        @elseif($ticket->status === 'in_progress')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                Dikerjakan
                            </span>
                        @elseif($ticket->status === 'rejected')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                Ditolak
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ strtoupper($ticket->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        <div class="inline-flex items-center gap-1.5">
                            <button type="button" 
                                    data-detail='@json($detailData)'
                                    onclick="openDetailModal(JSON.parse(this.getAttribute('data-detail')))" 
                                    class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition flex items-center justify-center border border-blue-200 shadow-sm" 
                                    title="Lihat Detail & Foto">
                                <i class="fas fa-eye text-xs"></i>
                            </button>
                            <a href="{{ route('manager.report.single.pdf', $ticket->id) }}" target="_blank" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition flex items-center justify-center border border-rose-200 shadow-sm" title="Cetak PDF BAP">
                                <i class="fas fa-print text-xs"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                        <i class="fas fa-inbox text-2xl mb-1 text-slate-300"></i>
                        <p class="font-medium text-xs">Tidak ada tiket yang ditemukan untuk filter ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- DETAIL MODAL -->
<div id="detailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
    <div class="relative bg-white w-full max-w-4xl rounded-3xl shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[90vh] z-10">
        
        <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-6 py-4 text-white flex justify-between items-center shadow-md">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center">
                    <i class="fas fa-ticket text-sm"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm leading-tight" id="modalTitle">-</h3>
                    <p class="text-[11px] text-blue-100 font-mono mt-0.5">KODE: <span id="modalCode" class="font-bold">-</span></p>
                </div>
            </div>
            <button onclick="closeModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-2 text-xs">
                    <div class="flex justify-between"><span class="text-slate-400">Pelapor:</span><strong id="modalUser" class="text-slate-800">-</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">Lokasi:</span><strong id="modalLocation" class="text-slate-800">-</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">Teknisi:</span><strong id="modalTech" class="text-blue-600">-</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">Waktu Buat:</span><span id="dateCreated" class="font-mono text-slate-700">-</span></div>
                </div>
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 text-xs">
                    <span class="text-slate-400 font-bold uppercase block mb-1">Deskripsi Kerusakan:</span>
                    <p id="modalDesc" class="text-slate-700 leading-relaxed italic bg-white p-2.5 rounded-xl border border-slate-200/60">-</p>
                </div>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-3 flex items-center gap-1.5">
                    <i class="fas fa-camera text-blue-600"></i> Dokumentasi Foto Pengerjaan
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="border border-slate-200 rounded-2xl p-2.5 bg-slate-50 text-center">
                        <span class="text-[10px] font-bold text-slate-500 uppercase block mb-1.5">1. Foto Awal (Laporan)</span>
                        <div class="aspect-video bg-white rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                            <img id="imgAwal" src="" class="w-full h-full object-cover hidden cursor-pointer" onclick="window.open(this.src)">
                            <div id="noImgAwal" class="text-slate-400 text-[11px]"><i class="fas fa-image text-xl block mb-1 opacity-30"></i> Tidak Ada</div>
                        </div>
                    </div>
                    <div class="border border-slate-200 rounded-2xl p-2.5 bg-slate-50 text-center">
                        <span class="text-[10px] font-bold text-slate-500 uppercase block mb-1.5">2. Foto Mulai Kerja</span>
                        <div class="aspect-video bg-white rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                            <img id="imgProses" src="" class="w-full h-full object-cover hidden cursor-pointer" onclick="window.open(this.src)">
                            <div id="noImgProses" class="text-slate-400 text-[11px]"><i class="fas fa-image text-xl block mb-1 opacity-30"></i> Tidak Ada</div>
                        </div>
                    </div>
                    <div class="border border-slate-200 rounded-2xl p-2.5 bg-slate-50 text-center">
                        <span class="text-[10px] font-bold text-slate-500 uppercase block mb-1.5">3. Foto Hasil Akhir</span>
                        <div class="aspect-video bg-white rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                            <img id="imgHasil" src="" class="w-full h-full object-cover hidden cursor-pointer" onclick="window.open(this.src)">
                            <div id="noImgHasil" class="text-slate-400 text-[11px]"><i class="fas fa-image text-xl block mb-1 opacity-30"></i> Tidak Ada</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-4 border-t border-slate-100 bg-white flex justify-end gap-2">
            <a id="btnPdfModal" href="#" target="_blank" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                <i class="fas fa-print"></i> Cetak BAP PDF
            </a>
            <button onclick="closeModal()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('detailModal');

    function openDetailModal(data) {
        document.getElementById('modalTitle').innerText = data.title;
        document.getElementById('modalCode').innerText = data.code;
        document.getElementById('modalUser').innerText = data.user;
        document.getElementById('modalTech').innerText = data.tech;
        document.getElementById('modalLocation').innerText = data.location;
        document.getElementById('modalDesc').innerText = data.desc;
        document.getElementById('dateCreated').innerText = data.date_created + ' WIB';
        document.getElementById('btnPdfModal').href = data.pdf_link;

        showImage('imgAwal', 'noImgAwal', data.img_before);
        showImage('imgProses', 'noImgProses', data.img_start_work);
        showImage('imgHasil', 'noImgHasil', data.img_after);

        modal.classList.remove('hidden');
    }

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
        modal.classList.add('hidden');
    }
</script>
@endpush
