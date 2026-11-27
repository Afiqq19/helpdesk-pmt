<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        // PERBAIKAN: Ganti 'reporter_id' jadi 'user_id'
        $tickets = Ticket::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('user.dashboard', compact('tickets'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'description' => 'required',
            'image_before' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simpan foto ke folder storage/app/public/tickets
        $path = $request->file('image_before')->store('tickets', 'public');

        Ticket::create([
            'ticket_code' => 'TIC-' . strtoupper(Str::random(6)),
            'title' => $request->title,
            'location' => $request->location,
            'description' => $request->description,
            'image_before' => $path,
            
            // PERBAIKAN: Ganti 'reporter_id' jadi 'user_id' agar masuk ke database
            'user_id' => Auth::id(),
            
            'status' => 'open',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Laporan berhasil terkirim!');
    }

    public function show(Ticket $ticket)
    {
        // PERBAIKAN: Cek 'user_id' bukan 'reporter_id'
        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak: Ini bukan laporan Anda.');
        }

        return view('user.show', compact('ticket'));
    }
}