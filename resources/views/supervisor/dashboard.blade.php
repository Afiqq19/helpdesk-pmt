@extends('layouts.app')

@section('title', 'Supervisor Control - Helpdesk PMT')
@section('page_title', 'Validasi & Pengawasan Lapangan')
@section('page_subtitle', 'Audit tiket masuk, verifikasi hasil pengerjaan teknisi, dan persetujuan tuntas')

@section('content')
<!-- TOP KPI METRICS & ACTIONS -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div class="flex items-center gap-2">
        <span class="text-xs font-semibold text-slate-500">Pusat Kendali Pengawasan Operasional</span>
    </div>
    <div class="flex gap-2.5 w-full sm:w-auto">
        <a href="{{ route('spv.history') }}" class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 transition shadow-sm flex items-center justify-center gap-2">
            <i class="fas fa-clock-rotate-left text-slate-400"></i>
            <span>Riwayat Audit</span>
        </a>
        <a href="{{ route('spv.export_pdf') }}" target="_blank" class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-md shadow-rose-600/30 flex items-center justify-center gap-2">
            <i class="fas fa-file-pdf"></i>
            <span>Export Rekap PDF</span>
        </a>
    </div>
</div>

<!-- STAT CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    
    <!-- TIKET BARU (PENDING) -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tiket Baru Masuk</p>
            <h3 class="text-3xl font-extrabold text-blue-600 mt-1">{{ $newTickets->count() }}</h3>
            <span class="text-[10px] text-blue-600 font-semibold bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-2">
                {{ $newTickets->count() > 0 ? 'Perlu Divalidasi' : 'Antrian Bersih' }}
            </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl border border-blue-100">
            <i class="fas fa-inbox"></i>
        </div>
    </div>

    <!-- MONITORING AKTIF -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sedang Dikerjakan</p>
            <h3 class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $activeTickets->count() }}</h3>
            <span class="text-[10px] text-indigo-600 font-semibold bg-indigo-50 px-2 py-0.5 rounded-full inline-block mt-2">
                Teknisi Lapangan
            </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl border border-indigo-100">
            <i class="fas fa-screwdriver-wrench"></i>
        </div>
    </div>

    <!-- BUTUH APPROVAL -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between {{ $pendingTickets->count() > 0 ? 'ring-2 ring-amber-400' : '' }}">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Menunggu Approval</p>
            <h3 class="text-3xl font-extrabold text-amber-600 mt-1">{{ $pendingTickets->count() }}</h3>
            <span class="text-[10px] text-amber-700 font-bold bg-amber-50 px-2 py-0.5 rounded-full inline-block mt-2 {{ $pendingTickets->count() > 0 ? 'animate-pulse' : '' }}">
                {{ $pendingTickets->count() > 0 ? 'Wajib Review Segera' : 'Tidak Ada Antrian' }}
            </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl border border-amber-100">
            <i class="fas fa-hourglass-half"></i>
        </div>
    </div>

    <!-- SELESAI BULAN INI -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tiket Selesai Tuntas</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $historyTickets->where('status', 'approval')->count() }}</h3>
            <span class="text-[10px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-2">
                Status Approved
            </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl border border-emerald-100">
            <i class="fas fa-circle-check"></i>
        </div>
    </div>

</div>

<!-- SECTION 1: MENUNGGU PERSETUJUAN (PRIORITAS UTAMA SPV) -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden mb-8">
    <div class="p-5 border-b border-slate-100 bg-amber-50/40 flex justify-between items-center">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-bold">
                <i class="fas fa-stamp"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 leading-tight">Verifikasi & Approval Pengerjaan</h3>
                <p class="text-[11px] text-slate-400">Pekerjaan teknisi yang telah selesai dan membutuhkan persetujuan supervisor</p>
            </div>
        </div>
        @if($pendingTickets->count() > 0)
            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-500 text-white shadow-sm shadow-amber-500/30 animate-pulse">
                {{ $pendingTickets->count() }} TIKET
            </span>
        @endif
    </div>

    @if($pendingTickets->isEmpty())
        <div class="p-10 text-center text-slate-400">
            <i class="fas fa-circle-check text-3xl mb-2 text-emerald-400"></i>
            <p class="text-xs font-bold text-slate-700">Semua pekerjaan teknisi sudah divalidasi!</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada laporan yang tertunda approval saat ini.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Detail Tiket</th>
                        <th class="px-5 py-3.5">Laporan & Catatan Teknisi</th>
                        <th class="px-5 py-3.5">Bukti Foto</th>
                        <th class="px-5 py-3.5 text-center">Keputusan Supervisor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @foreach($pendingTickets as $ticket)
                    <tr class="hover:bg-amber-50/20 transition-colors">
                        <td class="px-5 py-4 align-top">
                            <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200">
                                {{ $ticket->ticket_code }}
                            </span>
                            <h4 class="font-bold text-slate-900 text-sm mt-1.5">{{ $ticket->title }}</h4>
                            <p class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1">
                                <i class="fas fa-location-dot text-rose-500"></i> {{ $ticket->location }}
                            </p>
                        </td>

                        <td class="px-5 py-4 align-top">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="font-bold text-slate-800">{{ $ticket->technician->name ?? '-' }}</span>
                                @if(optional($ticket->technician)->phone)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $ticket->technician->phone) }}" target="_blank" class="text-emerald-600 hover:text-emerald-700">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="bg-slate-50 border border-slate-200/80 p-2.5 rounded-xl text-[11px] text-slate-600 italic">
                                "{{ $ticket->technician_note ?? 'Tidak ada catatan teknisi.' }}"
                            </div>
                        </td>

                        <td class="px-5 py-4 align-top">
                            <div class="flex items-center gap-2">
                                @if($ticket->image_before)
                                    <button type="button" onclick="showImageModal('{{ asset('storage/' . $ticket->image_before) }}', 'Kondisi Awal (Pelapor)')" class="w-14 h-14 rounded-xl overflow-hidden border border-slate-200 relative group shadow-sm flex-shrink-0">
                                        <img src="{{ asset('storage/' . $ticket->image_before) }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-slate-900/60 text-white text-[9px] font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                            Awal
                                        </div>
                                    </button>
                                @endif
                                @if($ticket->image_after)
                                    <button type="button" onclick="showImageModal('{{ asset('storage/' . $ticket->image_after) }}', 'Hasil Akhir (Teknisi)')" class="w-14 h-14 rounded-xl overflow-hidden border border-emerald-300 relative group shadow-sm flex-shrink-0">
                                        <img src="{{ asset('storage/' . $ticket->image_after) }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-slate-900/60 text-white text-[9px] font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                            Akhir
                                        </div>
                                    </button>
                                @endif
                            </div>
                        </td>

                        <td class="px-5 py-4 align-middle text-center">
                            <div class="inline-flex flex-col sm:flex-row gap-2">
                                <form id="approve-form-{{ $ticket->id }}" action="{{ route('spv.approve', $ticket->id) }}" method="POST">
                                    @csrf
                                    <button type="button" onclick="confirmApprove('approve-form-{{ $ticket->id }}')" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-md shadow-emerald-600/30 flex items-center gap-1.5">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>

                                <button type="button" onclick="confirmRejectModal('{{ $ticket->id }}')" class="px-3.5 py-2 rounded-xl bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-bold transition flex items-center gap-1.5">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                                <form id="reject-form-{{ $ticket->id }}" action="{{ route('spv.reject', $ticket->id) }}" method="POST" class="hidden">
                                    @csrf
                                    <input type="hidden" name="note" id="reject-note-{{ $ticket->id }}">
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

<!-- SECTION 2: PERMINTAAN BARU MASUK (VALIDASI) -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden mb-8">
    <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">
                <i class="fas fa-inbox"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 leading-tight">Permintaan Baru (Butuh Validasi)</h3>
                <p class="text-[11px] text-slate-400">Verifikasi kelayakan tiket dari pelapor sebelum diteruskan ke teknisi</p>
            </div>
        </div>
        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/60">
            {{ $newTickets->count() }} Baru
        </span>
    </div>

    @if($newTickets->isEmpty())
        <div class="p-8 text-center text-slate-400 text-xs font-medium">
            Tidak ada tiket baru yang menunggu validasi.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3">Pelapor</th>
                        <th class="px-5 py-3">Keluhan Masalah</th>
                        <th class="px-5 py-3">Lokasi</th>
                        <th class="px-5 py-3 text-center">Foto</th>
                        <th class="px-5 py-3 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($newTickets as $ticket)
                    <tr class="hover:bg-blue-50/20 transition-colors">
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-slate-900 block">{{ $ticket->user->name ?? 'Pegawai' }}</span>
                            <span class="text-[10px] text-slate-400">{{ $ticket->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-slate-800 block">{{ $ticket->title }}</span>
                            <span class="text-[11px] text-slate-500">{{ Str::limit($ticket->description, 50) }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-semibold">
                                {{ $ticket->location }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            @if($ticket->image_before)
                                <button type="button" onclick="showImageModal('{{ asset('storage/' . $ticket->image_before) }}', 'Bukti Laporan')" class="text-blue-600 hover:text-blue-800 bg-blue-50 p-2 rounded-lg transition">
                                    <i class="fas fa-image text-sm"></i>
                                </button>
                            @else
                                <span class="text-slate-300">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <form action="{{ route('spv.validate', $ticket->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
                                    Validasi & Teruskan <i class="fas fa-arrow-right text-[10px] ml-1"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- SECTION 3: TIKET AKTIF DALAM PENGERJAAN -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden mb-8">
    <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">
                <i class="fas fa-arrows-rotate"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 leading-tight">Monitoring Tiket Aktif (Live)</h3>
                <p class="text-[11px] text-slate-400">Pekerjaan yang sedang dalam proses perbaikan di lapangan</p>
            </div>
        </div>
        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
            {{ $activeTickets->count() }} Sedang Berjalan
        </span>
    </div>

    @if($activeTickets->isEmpty())
        <div class="p-8 text-center text-slate-400 text-xs font-medium">
            Tidak ada pekerjaan teknisi yang sedang berjalan.
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3">Tiket</th>
                        <th class="px-5 py-3">Lokasi</th>
                        <th class="px-5 py-3">Teknisi Bertugas</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($activeTickets as $ticket)
                    @php
                        $detailData = [
                            "title" => $ticket->title,
                            "code" => $ticket->ticket_code,
                            "location" => $ticket->location,
                            "status" => $ticket->status,
                            "note" => $ticket->technician_note ?? "Sedang dikerjakan.",
                            "tech_name" => optional($ticket->technician)->name ?? "-",
                            "tech_phone" => optional($ticket->technician)->phone ?? "-", 
                            "reporter_name" => optional($ticket->user)->name ?? "Guest",
                            "created_at" => $ticket->created_at ? $ticket->created_at->format("d M H:i") : "-",
                            "started_at" => $ticket->started_at ? \Carbon\Carbon::parse($ticket->started_at)->format("d M H:i") : "-",
                            "finished_at" => $ticket->finished_at ? \Carbon\Carbon::parse($ticket->finished_at)->format("d M H:i") : "-",
                            "img_before" => $ticket->image_before ? asset('storage/' . $ticket->image_before) : null,
                            "img_start_work" => $ticket->image_start_work ? asset('storage/' . $ticket->image_start_work) : null,
                            "img_after" => $ticket->image_after ? asset('storage/' . $ticket->image_after) : null,
                        ];
                    @endphp
                    <tr class="hover:bg-indigo-50/20 transition-colors">
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-slate-900 block">{{ $ticket->title }}</span>
                            <span class="font-mono text-[10px] text-slate-400">{{ $ticket->ticket_code }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="text-slate-600 font-semibold">{{ $ticket->location }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-indigo-700">{{ $ticket->technician->name ?? 'Belum Diambil' }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            @if($ticket->status === 'in_progress')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    IN PROGRESS
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    OPEN (TERSEDIA)
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <button type="button" 
                                    data-detail='@json($detailData)'
                                    onclick="openSpvDetailModal(JSON.parse(this.getAttribute('data-detail')))" 
                                    class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-600 transition flex items-center justify-center">
                                <i class="fas fa-eye text-xs"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- IMAGE PREVIEW MODAL -->
<div id="imagePreviewModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" onclick="closeImageModal()"></div>
    <div class="relative bg-white rounded-3xl p-4 max-w-2xl w-full z-10 shadow-2xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-100 mb-3">
            <h4 id="previewTitle" class="font-bold text-xs uppercase text-slate-700">Foto</h4>
            <button onclick="closeImageModal()" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="rounded-2xl overflow-hidden bg-slate-950 flex items-center justify-center max-h-[70vh]">
            <img id="previewImageSrc" src="" class="max-w-full max-h-[70vh] object-contain">
        </div>
    </div>
</div>

<!-- INCLUDE DETAIL MODAL PARTIAL -->
@include('supervisor.partials.detail_modal')

@endsection

@push('scripts')
<script>
    function showImageModal(src, title) {
        document.getElementById('previewTitle').innerText = title || 'Dokumentasi Foto';
        document.getElementById('previewImageSrc').src = src;
        document.getElementById('imagePreviewModal').classList.remove('hidden');
    }
    function closeImageModal() {
        document.getElementById('imagePreviewModal').classList.add('hidden');
    }

    function confirmApprove(formId) {
        Swal.fire({
            title: 'Setujui Hasil Pekerjaan?',
            text: 'Tiket akan ditandai selesai (Approved) dan laporan ditutup.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748B',
            confirmButtonText: '<i class="fas fa-check mr-1"></i> Ya, Setujui!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-3xl shadow-2xl' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }

    function confirmRejectModal(ticketId) {
        Swal.fire({
            title: 'Tolak Hasil Pengerjaan?',
            text: 'Masukkan alasan atau instruksi perbaikan untuk teknisi:',
            input: 'textarea',
            inputPlaceholder: 'Tuliskan catatan perbaikan di sini...',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#E11D48',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Tolak & Kembalikan',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-3xl shadow-2xl' },
            inputValidator: (value) => {
                if (!value || !value.trim()) {
                    return 'Alasan penolakan wajib diisi agar teknisi tahu apa yang harus diperbaiki!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('reject-note-' + ticketId).value = result.value;
                document.getElementById('reject-form-' + ticketId).submit();
            }
        });
    }

    function openSpvDetailModal(data) {
        if (typeof openDetailModal === 'function') {
            openDetailModal(data);
        } else {
            const detailModal = document.getElementById('detailModal');
            if (detailModal) {
                document.getElementById('detailCode').innerText = data.code || '-';
                document.getElementById('detailTitle').innerText = data.title || '-';
                document.getElementById('detailLocation').innerText = data.location || '-';
                document.getElementById('detailReporter').innerText = data.reporter_name || '-';
                document.getElementById('detailStatus').innerText = (data.status || '').toUpperCase();
                detailModal.classList.remove('hidden');
            }
        }
    }
</script>
@endpush
