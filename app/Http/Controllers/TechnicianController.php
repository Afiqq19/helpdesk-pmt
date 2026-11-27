<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TechnicianController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. QUERY UTAMA: Ambil Daftar Tiket untuk TABEL
        // Tampilkan tiket 'open' (Belum diambil) ATAU tiket milik teknisi ini (apapun statusnya)
        $tickets = Ticket::where('status', 'open')
            ->orWhere('technician_id', $user->id)
            ->latest()
            ->get();

        // 2. HITUNG STATISTIK (Untuk KARTU Dashboard)
        $stats = [
            // Tiket yang belum diambil siapapun (Status: Open)
            'open' => Ticket::where('status', 'open')->count(),
            
            // Tiket yang SEDANG dikerjakan (In Progress, Waiting Approval, Rejected)
            'my_process' => Ticket::where('technician_id', $user->id)
                                  ->whereIn('status', ['in_progress', 'waiting_approval', 'rejected'])
                                  ->count(),
            
            // Tiket SELESAI bulan ini (Status: Approval)
            'my_completed' => Ticket::where('technician_id', $user->id)
                                    ->where('status', 'approval') // <-- PERBAIKAN DI SINI
                                    ->whereMonth('updated_at', now()->month)
                                    ->count(),
        ];

        // 3. TAMBAHAN: Cek Tiket Ditolak (Untuk Notifikasi Merah)
        $rejectedCount = Ticket::where('technician_id', $user->id)
                               ->where('status', 'rejected')
                               ->count();

        return view('technician.dashboard', compact('tickets', 'stats', 'rejectedCount'));
    }

    // FUNGSI 1: AMBIL TIKET (Start Work)
    public function startWork(Request $request, $id)
    {
        $request->validate([
            'image_start_work' => 'required|image|max:5120', 
        ]);

        $ticket = Ticket::findOrFail($id);
        
        // Cek dulu apakah tiket masih open
        if ($ticket->status != 'open') {
            return redirect()->back()->with('error', 'Tiket ini sudah diambil orang lain atau status berubah!');
        }

        $pathStart = $request->file('image_start_work')->store('tickets', 'public');

        $ticket->update([
            'status' => 'in_progress',       
            'technician_id' => Auth::id(),   
            'image_start_work' => $pathStart,
            'started_at' => now(),           
        ]);

        return redirect()->back()->with('success', 'Tiket berhasil diambil! Selamat bekerja.');
    }

    // FUNGSI 2: LAPOR SELESAI (Finish Work)
    public function finishWork(Request $request, $id)
    {
        $request->validate([
            'image_after' => 'required|image|max:5120',
            'technician_note' => 'required|string',
            'image_sparepart' => 'nullable|image|max:5120',
        ]);

        $ticket = Ticket::findOrFail($id);

        // Validasi Pemilik Tiket
        if ($ticket->technician_id != Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak menyelesaikan tiket ini.');
        }

        $pathAfter = $request->file('image_after')->store('tickets', 'public');
        
        $pathSparepart = null;
        if ($request->hasFile('image_sparepart')) {
            $pathSparepart = $request->file('image_sparepart')->store('tickets', 'public');
        }

        $ticket->update([
            'status' => 'waiting_approval',  // Kirim ke SPV
            'image_after' => $pathAfter,
            'technician_note' => $request->technician_note,
            'image_sparepart' => $pathSparepart,
            'finished_at' => now(),          
        ]);

        return redirect()->back()->with('success', 'Laporan dikirim! Menunggu persetujuan Supervisor.');
    }
}