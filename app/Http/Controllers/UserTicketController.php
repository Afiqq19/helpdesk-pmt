<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http; // Untuk Telegram
use Illuminate\Support\Facades\Mail; // Untuk Email
use App\Mail\NewTicketNotification; // Pastikan Mailable sudah ada (opsional)

class UserTicketController extends Controller
{
    // === 1. HALAMAN DASHBOARD USER ===
    public function index()
    {
        $user = Auth::user();

        // Ambil tiket milik user sendiri, urutkan dari terbaru
        $tickets = Ticket::where('user_id', $user->id)
                         ->latest()
                         ->paginate(5);

        // Hitung Statistik Sederhana
        $stats = [
            'total' => Ticket::where('user_id', $user->id)->count(),
            'open'  => Ticket::where('user_id', $user->id)
                             ->whereIn('status', ['pending', 'open', 'in_progress', 'waiting_approval'])
                             ->count(),
            'completed' => Ticket::where('user_id', $user->id)
                                 ->where('status', 'approval')
                                 ->count(),
        ];

        return view('user.dashboard', compact('tickets', 'stats'));
    }

    // === 2. SIMPAN TIKET BARU ===
    public function store(Request $request)
    {
        // A. Validasi Input
        $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'location_main'   => 'required|string',
            'location_detail' => 'required|string',
            'image_before'    => 'required|image|mimes:jpeg,png,jpg|max:5120', // Maks 5MB
        ]);

        // B. Generate Kode Tiket (Format: TIK-YYYYMMDD-00X)
        $today = now()->format('Ymd');
        $lastTicket = Ticket::whereDate('created_at', today())->latest()->first();
        $sequence = $lastTicket ? (int)substr($lastTicket->ticket_code, -3) + 1 : 1;
        $ticketCode = 'TIK-' . $today . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);

        // C. Upload Foto
        $imagePath = null;
        if ($request->hasFile('image_before')) {
            $imagePath = $request->file('image_before')->store('tickets/before', 'public');
        }

        // D. Simpan ke Database
        $ticket = Ticket::create([
            'user_id'     => Auth::id(),
            'ticket_code' => $ticketCode,
            'title'       => $request->title,
            'description' => $request->description,
            'location'    => $request->location_main . ' - ' . $request->location_detail,
            'status'      => 'pending', // Status awal: Menunggu Validasi SPV
            'image_before'=> $imagePath,
        ]);

        // E. KIRIM NOTIFIKASI KE SUPERVISOR (Email & Telegram)
        $this->notifySupervisors($ticket);

        return redirect()->back()->with('success', 'Laporan berhasil dikirim! Kode: ' . $ticketCode);
    }

    // === 3. FUNGSI NOTIFIKASI ===
    private function notifySupervisors($ticket)
    {
        // Ambil semua user dengan role Supervisor
        $supervisors = User::where('role', 'supervisor')->get();

        foreach ($supervisors as $spv) {
            // 1. Kirim Telegram (Jika SPV punya Chat ID)
            if ($spv->telegram_chat_id) {
                $message = "🚨 *TIKET BARU MASUK*\n\n" .
                           "👤 *Pelapor:* " . $ticket->user->name . "\n" .
                           "🏷 *Judul:* " . $ticket->title . "\n" .
                           "📍 *Lokasi:* " . $ticket->location . "\n\n" .
                           "Mohon segera login untuk validasi.";
                
                $this->sendTelegram($spv->telegram_chat_id, $message);
            }

            // 2. Kirim Email (Opsional, bungkus try-catch agar tidak error jika mail server down)
            try {
                // Mail::to($spv->email)->send(new NewTicketNotification($ticket));
            } catch (\Exception $e) {
                // Log::error("Gagal kirim email ke SPV: " . $e->getMessage());
            }
        }
    }

    private function sendTelegram($chatId, $message)
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $url = "https://api.telegram.org/bot{$token}/sendMessage";
        
        try {
            Http::post($url, [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ]);
        } catch (\Exception $e) {
            // Silent fail (jangan sampai user gagal lapor cuma gara-gara telegram error)
        }
    }
}