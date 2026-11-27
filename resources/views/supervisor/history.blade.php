@extends('layouts.app')

@section('title', 'Riwayat & Audit Tiket - Supervisor PMT')
@section('page_title', 'Riwayat Laporan & Audit Kerja')
@section('page_subtitle', 'Rekapitulasi pengerjaan teknisi, durasi penanganan, dan arsip dokumen')

@section('content')
<!-- FILTER CARD -->
<div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/80 shadow-sm mb-6">
    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
        <i class="fas fa-filter text-indigo-600 text-sm"></i>
        <h4 class="font-bold text-xs uppercase tracking-wider text-slate-700">Filter Riwayat & Audit</h4>
    </div>

    <form action="{{ route('spv.history') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Mulai Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Spesialis Teknisi</label>
            <select name="technician_id" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="">Semua Teknisi PMT</option>
                @foreach($technicians as $tech)
                    <option value="{{ $tech->id }}" {{ request('technician_id') == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition shadow-md shadow-indigo-600/30 flex items-center justify-center gap-1.5">
                <i class="fas fa-magnifying-glass text-xs"></i>
                <span>Cari</span>
            </button>
            <a href="{{ route('spv.export_pdf', request()->all()) }}" target="_blank" class="py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition shadow-md shadow-rose-600/30 flex items-center justify-center gap-1.5 flex-shrink-0">
                <i class="fas fa-file-pdf text-xs"></i>
                <span>PDF</span>
            </a>
        </div>
    </form>
</div>

<!-- DATA TABLE CONTAINER -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-700">Daftar Arsip & Riwayat Pengerjaan</h4>
        <span class="text-xs font-semibold text-slate-500">Total: {{ $tickets->count() }} Data</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">Detail Masalah</th>
                    <th class="px-5 py-3.5">Waktu Eksekusi</th>
                    <th class="px-5 py-3.5">Teknisi Bertugas</th>
                    <th class="px-5 py-3.5">Catatan Teknis</th>
                    <th class="px-5 py-3.5 text-center">Status Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                @forelse($tickets as $ticket)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-5 py-3.5">
                        <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-100 inline-block mb-1">
                            #{{ $ticket->ticket_code }}
                        </span>
                        <span class="font-bold text-slate-900 block leading-tight text-xs">{{ $ticket->title }}</span>
                        <span class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                            <i class="fas fa-location-dot text-rose-500 text-[10px]"></i> {{ $ticket->location }}
                        </span>
                    </td>

                    <td class="px-5 py-3.5">
                        <div class="space-y-1 text-[11px]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">Lapor:</span>
                                <span class="font-bold text-slate-700">{{ $ticket->created_at->format('d/m H:i') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-blue-500">Mulai:</span>
                                <span class="font-bold text-blue-600">{{ $ticket->started_at ? \Carbon\Carbon::parse($ticket->started_at)->format('H:i') : '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-emerald-500">Selesai:</span>
                                <span class="font-bold text-emerald-600">{{ $ticket->finished_at ? \Carbon\Carbon::parse($ticket->finished_at)->format('H:i') : '-' }}</span>
                            </div>
                        </div>
                    </td>

                    <td class="px-5 py-3.5">
                        @if($ticket->technician)
                            <span class="font-bold text-slate-800 block">{{ $ticket->technician->name }}</span>
                            <span class="text-[10px] text-slate-400">{{ $ticket->technician->unit ?? 'Teknisi' }}</span>
                        @else
                            <span class="text-slate-400 italic">-</span>
                        @endif
                    </td>

                    <td class="px-5 py-3.5">
                        <p class="text-[11px] text-slate-600 italic bg-slate-50 p-2 rounded-lg border border-slate-200/60 max-w-xs truncate">
                            {{ $ticket->technician_note ?? 'Tidak ada catatan khusus.' }}
                        </p>
                    </td>

                    <td class="px-5 py-3.5 text-center">
                        @if($ticket->status === 'approval')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                APPROVED
                            </span>
                        @elseif($ticket->status === 'rejected')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                REJECTED
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ strtoupper($ticket->status) }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                        <i class="fas fa-clock-rotate-left text-2xl mb-1 text-slate-300"></i>
                        <p class="font-medium text-xs">Belum ada riwayat laporan yang cocok.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
