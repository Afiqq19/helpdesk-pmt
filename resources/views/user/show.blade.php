@extends('layouts.app')

@section('title', 'Detail Laporan ' . $ticket->ticket_code . ' - Helpdesk PMT')
@section('page_title', 'Detail Pengaduan Kerusakan')
@section('page_subtitle', 'Informasi progres penanganan, catatan supervisor, dan dokumentasi foto')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 transition shadow-sm">
            <i class="fas fa-arrow-left text-slate-400"></i>
            <span>Kembali ke Daftar Tiket</span>
        </a>

        @php
            $statusBadges = [
                'pending'          => ['label' => 'Menunggu Validasi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                'open'             => ['label' => 'Menunggu Teknisi', 'class' => 'bg-sky-50 text-sky-700 border-sky-200'],
                'in_progress'      => ['label' => 'Sedang Dikerjakan', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                'waiting_approval' => ['label' => 'Verifikasi SPV', 'class' => 'bg-purple-50 text-purple-700 border-purple-200'],
                'approval'         => ['label' => 'Selesai Tuntas', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                'rejected'         => ['label' => 'Revisi Diperlukan', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
            ];
            $currentStatus = $statusBadges[$ticket->status] ?? ['label' => strtoupper($ticket->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
        @endphp
        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-extrabold border {{ $currentStatus['class'] }}">
            {{ $currentStatus['label'] }}
        </span>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <!-- HEADER KODE TIKET -->
        <div class="bg-slate-50/70 p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nomor Tiket Pengaduan</span>
                <h1 class="text-2xl font-mono font-extrabold text-blue-600 tracking-tight">{{ $ticket->ticket_code }}</h1>
            </div>
            <div class="text-left sm:text-right text-xs text-slate-500 font-medium">
                <span>Waktu Dilaporkan:</span>
                <p class="font-bold text-slate-800 font-mono mt-0.5">{{ $ticket->created_at->format('d M Y - H:i') }} WIB</p>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            
            <div class="space-y-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Judul Kendala</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug">{{ $ticket->title }}</h2>
                <div class="flex items-center gap-2 text-xs text-slate-600 font-semibold pt-1">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 border border-slate-200/60">
                        <i class="fas fa-location-dot text-rose-500 text-xs"></i>
                        {{ $ticket->location }}
                    </span>
                </div>
            </div>

            <div class="space-y-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Deskripsi Lengkap</span>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/60 text-xs text-slate-700 leading-relaxed italic">
                    "{{ $ticket->description }}"
                </div>
            </div>

            <!-- FOTO DOKUMENTASI SEBELUM & SESUDAH -->
            @php
                $imgBefore = $ticket->image_before ? asset('storage/' . $ticket->image_before) : null;
                $imgAfter = $ticket->image_after ? asset('storage/' . $ticket->image_after) : null;
            @endphp
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-3">Dokumentasi Foto Pengerjaan</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    
                    <div class="border border-slate-200 rounded-2xl p-3 bg-slate-50 text-center">
                        <span class="text-xs font-bold text-slate-600 uppercase block mb-2">Foto Kondisi Awal (Pelapor)</span>
                        <div class="aspect-video bg-white rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                            @if($imgBefore)
                                <img src="{{ $imgBefore }}" class="w-full h-full object-cover cursor-pointer hover:scale-105 transition" onclick="window.open(this.src)">
                            @else
                                <div class="text-slate-400 text-xs"><i class="fas fa-image text-2xl mb-1 opacity-30"></i> Tidak ada foto</div>
                            @endif
                        </div>
                    </div>

                    <div class="border border-slate-200 rounded-2xl p-3 bg-slate-50 text-center">
                        <span class="text-xs font-bold text-slate-600 uppercase block mb-2">Foto Hasil Akhir (Teknisi)</span>
                        <div class="aspect-video bg-white rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                            @if($imgAfter)
                                <img src="{{ $imgAfter }}" class="w-full h-full object-cover cursor-pointer hover:scale-105 transition" onclick="window.open(this.src)">
                            @else
                                <div class="text-slate-400 text-xs"><i class="fas fa-image text-2xl mb-1 opacity-30"></i> Menunggu Pengerjaan Selesai</div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            @if($ticket->supervisor_note)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs">
                <span class="font-bold text-amber-900 block mb-1">Catatan Pengawas / Supervisor:</span>
                <p class="text-amber-800 leading-relaxed">{{ $ticket->supervisor_note }}</p>
            </div>
            @endif

        </div>

    </div>

</div>
@endsection
