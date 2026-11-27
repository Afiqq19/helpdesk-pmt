@extends('layouts.app')

@section('title', 'Dashboard Pelapor - Helpdesk PMT')
@section('page_title', 'Laporan Kendala Saya')
@section('page_subtitle', 'Laporkan kerusakan sarana, fasilitas, atau kendala IT dengan cepat')

@section('content')
<!-- HERO WELCOME & QUICK ACTION BANNER -->
<div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 text-white shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
    <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 space-y-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-sky-300 border border-white/15 backdrop-blur-md">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Pelayanan Pelabuhan 24/7
        </span>
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
            Halo, {{ explode(' ', Auth::user()->name)[0] }}! 👋
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 max-w-xl font-normal leading-relaxed">
            Menemukan kerusakan alat, fasilitas gedung, atau masalah jaringan di area kerja Anda? Buat tiket pelaporan dan pantau progres pengerjaannya secara langsung.
        </p>
    </div>

    <button type="button" onclick="openTicketModal()" class="relative z-10 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-extrabold text-xs shadow-lg shadow-orange-500/30 transition transform hover:-translate-y-0.5 active:scale-95 flex items-center gap-2.5 flex-shrink-0">
        <i class="fas fa-plus-circle text-sm"></i>
        <span>Buat Laporan Baru</span>
    </button>
</div>

<!-- STAT CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Laporan Saya</p>
            <h3 class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</h3>
            <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Akumulasi Semua Tiket</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center text-xl border border-slate-200">
            <i class="fas fa-ticket"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Dalam Penanganan</p>
            <h3 class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['open'] }}</h3>
            <span class="text-[10px] text-amber-700 font-semibold bg-amber-50 px-2 py-0.5 rounded-full inline-block mt-1">
                Sedang Diproses
            </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl border border-amber-100">
            <i class="fas fa-arrows-rotate"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Laporan Selesai</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['completed'] }}</h3>
            <span class="text-[10px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full inline-block mt-1">
                Approved & Tuntas
            </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl border border-emerald-100">
            <i class="fas fa-circle-check"></i>
        </div>
    </div>

</div>

<!-- TICKET LIST TABLE -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-700">Daftar Pengaduan Anda</h4>
        <span class="text-xs font-semibold text-slate-400">Terakhir diperbarui</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">Kode & Waktu</th>
                    <th class="px-5 py-3.5">Judul Kendala</th>
                    <th class="px-5 py-3.5">Lokasi Sarana</th>
                    <th class="px-5 py-3.5 text-center">Status</th>
                    <th class="px-5 py-3.5 text-center">Bukti Foto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                @forelse($tickets as $ticket)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-5 py-4 w-40">
                        <span class="font-mono text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg border border-blue-100 inline-block mb-1">
                            {{ $ticket->ticket_code }}
                        </span>
                        <div class="text-[11px] text-slate-400 font-mono">
                            {{ $ticket->created_at->format('d M Y, H:i') }} WIB
                        </div>
                    </td>

                    <td class="px-5 py-4">
                        <h4 class="font-bold text-slate-900 text-sm mb-0.5 leading-snug">{{ $ticket->title }}</h4>
                        <p class="text-[11px] text-slate-500 line-clamp-1 italic">{{ $ticket->description }}</p>
                    </td>

                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold border border-slate-200/60">
                            <i class="fas fa-location-dot text-rose-500 text-[10px]"></i>
                            {{ $ticket->location }}
                        </span>
                    </td>

                    <td class="px-5 py-4 text-center">
                        @php
                            $statusPills = [
                                'pending'          => ['label' => 'Menunggu Validasi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                'open'             => ['label' => 'Menunggu Teknisi', 'class' => 'bg-sky-50 text-sky-700 border-sky-200'],
                                'in_progress'      => ['label' => 'Sedang Dikerjakan', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                'waiting_approval' => ['label' => 'Verifikasi SPV', 'class' => 'bg-purple-50 text-purple-700 border-purple-200'],
                                'approval'         => ['label' => 'Selesai Tuntas', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                'rejected'         => ['label' => 'Revisi Diperlukan', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                            ];
                            $pill = $statusPills[$ticket->status] ?? ['label' => strtoupper($ticket->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold border {{ $pill['class'] }}">
                            {{ $pill['label'] }}
                        </span>
                    </td>

                    <td class="px-5 py-4 text-center">
                        @if($ticket->image_before)
                            <a href="{{ asset('storage/' . $ticket->image_before) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 text-[11px] font-bold border border-blue-200 transition">
                                <i class="fas fa-image text-xs"></i>
                                <span>Lihat Foto</span>
                            </a>
                        @else
                            <span class="text-slate-300">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                        <i class="fas fa-clipboard-list text-3xl mb-2 text-slate-300"></i>
                        <p class="font-medium text-xs">Anda belum pernah membuat laporan kerusakan.</p>
                        <button type="button" onclick="openTicketModal()" class="mt-3 px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 transition">
                            Buat Laporan Pertama
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $tickets->links() }}
    </div>
</div>

<!-- MODAL BUAT LAPORAN BARU -->
<div id="ticketModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeTicketModal()"></div>
    <div class="relative bg-white w-full max-w-xl rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-10 max-h-[90vh] flex flex-col">
        
        <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 px-6 py-4 text-white flex justify-between items-center shadow-md flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center">
                    <i class="fas fa-plus-circle text-base"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-sm">Formulir Laporan Kendala</h3>
                    <p class="text-[11px] text-blue-100">Laporkan kerusakan sarana operasional pelabuhan</p>
                </div>
            </div>
            <button onclick="closeTicketModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form action="{{ route('user.ticket.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Kendala / Kerusakan</label>
                <input type="text" name="title" required placeholder="Contoh: AC Ruang Server Mati / Jaringan Wi-Fi Terputus" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Gedung / Area Pelabuhan</label>
                    <select name="location_main" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Pilih Area...</option>
                        <option value="Gedung MO">Gedung MO</option>
                        <option value="Gedung ROS">Gedung ROS</option>
                        <option value="PREGATE">PREGATE</option>
                        <option value="MAINGATE">MAINGATE</option>
                        <option value="Area Dermaga">Area Dermaga</option>
                        <option value="Ruang Server">Ruang Server</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Detail Ruangan / Posisi</label>
                    <input type="text" name="location_detail" required placeholder="Contoh: R. Rapat Lt. 2, Meja No. 4" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi Lengkap Masalah</label>
                <textarea name="description" rows="3" required placeholder="Jelaskan secara detail gejala kerusakan atau masalah yang dialami..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Foto Bukti Kerusakan (Wajib)</label>
                <div class="border-2 border-dashed border-slate-300 hover:border-blue-500 rounded-2xl p-5 text-center cursor-pointer bg-slate-50 transition relative">
                    <input type="file" name="image_before" required accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" onchange="previewUserTicketImage(event)">
                    <div id="ticketImgPlaceholder" class="text-slate-400 space-y-1">
                        <i class="fas fa-camera text-2xl text-blue-500"></i>
                        <p class="text-xs font-bold text-slate-700">Ambil Foto / Pilih File</p>
                        <p class="text-[10px] text-slate-400">Format: JPG, PNG (Maks 5MB)</p>
                    </div>
                    <img id="ticketImgPreview" class="hidden max-h-40 mx-auto rounded-xl object-contain shadow-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeTicketModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/30 transition">Kirim Pengaduan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openTicketModal() {
        document.getElementById('ticketModal').classList.remove('hidden');
    }
    function closeTicketModal() {
        document.getElementById('ticketModal').classList.add('hidden');
    }

    function previewUserTicketImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('ticketImgPlaceholder').classList.add('hidden');
                const preview = document.getElementById('ticketImgPreview');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
