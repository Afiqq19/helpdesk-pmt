<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ManagerController extends Controller
{
    // ==========================================
    // 1. HALAMAN DASHBOARD (HOMEPAGE MANAGER)
    // ==========================================
    // INI YANG KEMARIN KOSONG, SEKARANG SUDAH DIISI
    public function index()
    {
        // A. DATA KARTU STATISTIK
        $totalTickets = Ticket::count();
        $completedTickets = Ticket::where('status', 'approval')->count();
        // Hitung yang sedang proses (open, in_progress, waiting_approval)
        $processTickets = Ticket::whereIn('status', ['open', 'in_progress', 'waiting_approval'])->count();
        
        // Hitung Persentase Keberhasilan (Cegah error pembagian nol)
        $successRate = $totalTickets > 0 ? round(($completedTickets / $totalTickets) * 100) : 0;

        // B. DATA GRAFIK TREN HARIAN (7 HARI TERAKHIR)
        $chartDate = [];
        $chartCount = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartDate[] = $date->format('d M'); // Contoh: 22 Jan
            $chartCount[] = Ticket::whereDate('created_at', $date->format('Y-m-d'))->count();
        }

        // C. DATA GRAFIK LOKASI (TOP 5)
        $topLocations = Ticket::select('location', DB::raw('count(*) as total'))
            ->groupBy('location')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
        
        $locationLabels = $topLocations->pluck('location')->toArray();
        $locationData = $topLocations->pluck('total')->toArray();

        if (empty($locationLabels)) {
            $locationLabels = ['Belum ada data'];
            $locationData = [0];
        }

        // D. DATA LEADERBOARD TEKNISI
        $topTechnicians = User::where('role', 'technician')
            ->withCount(['tickets as finished_count' => function ($query) {
                $query->where('status', 'approval');
            }])
            ->orderByDesc('finished_count')
            ->limit(5)
            ->get();

        // PENTING: Kirim variabel ke View Dashboard
        return view('manager.dashboard', compact(
            'totalTickets', 
            'completedTickets', 
            'processTickets', 
            'successRate',
            'chartDate',
            'chartCount',
            'locationLabels',
            'locationData',
            'topTechnicians'
        ));
    }

    // ==========================================
    // 2. HALAMAN LAPORAN (REPORT)
    // ==========================================
    public function report(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $status = $request->input('status', 'all');

        $query = Ticket::with(['user', 'technician'])
                       ->whereDate('created_at', '>=', $startDate)
                       ->whereDate('created_at', '<=', $endDate);

        if ($status == 'completed') {
            $query->where('status', 'approval');
        } elseif ($status == 'process') {
            $query->whereIn('status', ['open', 'in_progress', 'waiting_approval', 'rejected']);
        }

        $tickets = $query->latest()->get();

        return view('manager.report', compact('tickets', 'startDate', 'endDate', 'status'));
    }

    // ==========================================
    // 3. EXPORT PDF (SEMUA DATA)
    // ==========================================
    public function exportPdf(Request $request)
    {
        // === PERBAIKAN: TAMBAHKAN DEFAULT DATE ===
        // Agar tidak error "Illegal operator", jika kosong kita isi otomatis awal & akhir bulan ini
        $startDate = $request->input('start_date') ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->input('end_date') ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $status = $request->input('status', 'all');

        $query = Ticket::with(['user', 'technician'])
                       ->whereDate('created_at', '>=', $startDate)
                       ->whereDate('created_at', '<=', $endDate);

        if ($status == 'completed') {
            $query->where('status', 'approval');
        } elseif ($status == 'process') {
            $query->whereIn('status', ['open', 'in_progress', 'waiting_approval']);
        }

        $tickets = $query->get();

        $pdf = Pdf::loadView('manager.pdf_template', compact('tickets', 'startDate', 'endDate'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Tiket-PMT.pdf');
    }

    // ==========================================
    // 4. EXPORT PDF SATUAN (DETAIL)
    // ==========================================
    public function exportSinglePdf($id)
    {
        $ticket = Ticket::with(['user', 'technician'])->findOrFail($id);
        
        // Pastikan view 'manager.pdf_single' ada
        $pdf = Pdf::loadView('manager.pdf_single', compact('ticket'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Tiket-' . $ticket->ticket_code . '.pdf');
    }
}