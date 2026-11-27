<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Wajib untuk upload foto
use Illuminate\Support\Str; // Wajib untuk generate kode acak

class UserController extends Controller
{
    // TAMPILKAN DASHBOARD USER
    public function index()
    {
        // 1. Ambil tiket milik user (Pakai paginate agar halaman tidak berat)
        $tickets = Ticket::where('user_id', Auth::id())
                        ->latest()
                        ->paginate(5); // Menampilkan 5 tiket per halaman

        // 2. Hitung Statistik Ringkas (Untuk kartu di atas dashboard)
        $stats = [
            'total'     => Ticket::where('user_id', Auth::id())->count(),
            // Status 'open', 'in_progress', 'waiting_approval' dianggap masih proses
            'open'      => Ticket::where('user_id', Auth::id())->whereIn('status', ['open', 'in_progress', 'waiting_approval'])->count(),
            'completed' => Ticket::where('user_id', Auth::id())->where('status', 'approval')->count(),
        ];

        // Kirim data $tickets dan $stats ke tampilan
        return view('user.dashboard', compact('tickets', 'stats'));
    }

    // SIMPAN TIKET BARU (DENGAN LOKASI DETAIL)
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'title'           => 'required|string|max:255',
            'location_main'   => 'required|string', // Validasi dropdown gedung
            'location_detail' => 'required|string', // Validasi input teks detail
            'description'     => 'required|string',
            'image_before'    => 'required|image|mimes:jpeg,png,jpg|max:5120', // Maks 5MB
        ]);

        // 2. Proses Upload Foto
        $imagePath = null;
        if ($request->hasFile('image_before')) {
            // Simpan foto ke folder: storage/app/public/tickets
            $imagePath = $request->file('image_before')->store('tickets', 'public');
        }

        // 3. GABUNGKAN LOKASI (Logic Baru)
        // Menggabungkan "Gedung A" dan "Ruang Rapat" menjadi satu string
        // Contoh hasil: "Gedung MO - Lantai 1 - Ruang Rapat Meja 5"
        $fullLocation = $request->location_main . ' - ' . $request->location_detail;

        // 4. Generate Kode Tiket Unik (Contoh: TIK-XY8Z9)
        $ticketCode = 'TIK-' . strtoupper(Str::random(5));

        // 5. Simpan ke Database
        Ticket::create([
            'ticket_code'  => $ticketCode,
            'user_id'      => Auth::id(), // ID User yang sedang login
            'title'        => $request->title,
            'location'     => $fullLocation, // Simpan lokasi yang sudah digabung
            'description'  => $request->description,
            'image_before' => $imagePath,
            'status'       => 'pending', // Status awal selalu OPEN
        ]);

        // 6. Kembali ke halaman dashboard dengan pesan sukses
        return redirect()->back()->with('success', 'Laporan berhasil dikirim! Kode Tiket: ' . $ticketCode);
    }
}