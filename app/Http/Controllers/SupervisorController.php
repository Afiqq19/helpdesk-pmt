<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http; // <--- INI WAJIB ADA

class SupervisorController extends Controller
{
    // === DASHBOARD UTAMA ===
    public function index()
    {
        // 1. Tiket Baru (Pending) -> Butuh Validasi
        $newTickets = Ticket::where('status', 'pending')
                            ->with('user')
                            ->latest()
                            ->get();

        // 2. Tiket Sedang Dikerjakan (Open/In Progress) -> AGAR TIDAK HILANG
        $activeTickets = Ticket::whereIn('status', ['open', 'in_progress'])
                                ->with(['user', 'technician'])
                                ->latest()
                                ->get();

        // 3. Tiket Menunggu Approval (Selesai Dikerjakan Teknisi)
        $pendingTickets = Ticket::where('status', 'waiting_approval')
                                ->with(['user', 'technician']) 
                                ->latest()
                                ->get();

        // 4. Riwayat (Selesai/Ditolak)
        $historyTickets = Ticket::whereIn('status', ['approval', 'rejected'])
                                ->with(['user', 'technician'])
                                ->latest()
                                ->get();

        // 5. Top Teknisi
        $topTechnicians = User::where('role', 'technician')
            ->withCount(['handledTickets as finished_tickets_count' => function ($query) {
                // Pastikan relasi di Model User namanya 'handledTickets' (sesuai diskusi 1:N)
                $query->where('status', 'approval')
                      ->whereMonth('updated_at', now()->month);
            }])
            ->orderByDesc('finished_tickets_count')
            ->take(3)
            ->get();

        // Kirim SEMUA variabel ke View
        return view('supervisor.dashboard', compact(
            'newTickets', 
            'activeTickets', 
            'pendingTickets', 
            'historyTickets', 
            'topTechnicians'
        ));
    }

    // === VALIDASI LAPORAN ===
    public function validateTicket($id)
    {
        $ticket = Ticket::findOrFail($id);
        
        // Update status jadi OPEN (Siap diambil teknisi)
        $ticket->status = 'open'; 
        $ticket->save();

        // 2. Kirim Notifikasi ke GRUP TELEGRAM TEKNISI
        $groupId = env('TELEGRAM_GROUP_ID'); // Pastikan ini ada di .env

        if ($groupId) {
            $linkWebsite = route('technician.dashboard'); // Link ke Dashboard Teknisi
            
            // Format Pesan Markdown
            $message = "🚨 *TIKET BARU TERSEDIA!* 🚨\n\n" .
                       "🆔 *Kode Tiket:* " . $ticket->ticket_code . "\n" .
                       "📌 *Judul:* " . $ticket->title . "\n" .
                       "📍 *Lokasi:* " . $ticket->location . "\n" .
                       "⚠️ *Kendala:* " . $ticket->description . "\n" .
                       "👤 *Pelapor:* " . $ticket->user->name . "\n" .
                       "📞 *Nomor WA:* " . $ticket->user->phone . "\n\n" .
                       "👇 *Segera Ambil Tiket Disini:*\n" .
                       "[👉 KLIK UNTUK AMBIL TIKET]($linkWebsite)";

            $this->sendTelegramGroup($groupId, $message);
        }

        return redirect()->back()->with('success', 'Tiket divalidasi! Masuk ke daftar pengerjaan.');
    }

    // Fungsi Khusus Kirim ke Grup
    private function sendTelegramGroup($chatId, $message)
    {
        $token = env('TELEGRAM_BOT_TOKEN'); // Pastikan token bot benar
        $url = "https://api.telegram.org/bot{$token}/sendMessage";
        
        try {
            Http::post($url, [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
                'disable_web_page_preview' => true 
            ]);
        } catch (\Exception $e) {
            // Error diam, biar aplikasi gak crash kalau telegram down
        }
    }

    // === APPROVE ===
    public function approve($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update(['status' => 'approval', 'finished_at' => now()]); 
        return redirect()->back()->with('success', 'Laporan diterima! Tiket dinyatakan SELESAI.');
    }

    // === REJECT ===
    public function reject(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'status' => 'rejected',
            'rejection_note' => $request->note ?? 'Perbaikan belum sesuai standar.'
        ]); 
        return redirect()->back()->with('error', 'Laporan ditolak. Dikembalikan ke Teknisi.');
    }

    // === CETAK PDF (PREVIEW) ===
    public function exportPdf(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $query = Ticket::with(['user', 'technician'])
            ->whereIn('status', ['approval', 'rejected']);

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                $startDate . ' 00:00:00', 
                $endDate . ' 23:59:59'
            ]);
        }

        $tickets = $query->latest()->get();

        $pdf = Pdf::loadView('supervisor.report_pdf', [
            'tickets' => $tickets,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);

        return $pdf->stream('Laporan-Helpdesk-PMT-' . date('Ymd') . '.pdf');
    }
}