<!DOCTYPE html>
<html>
<head>
    <title>Laporan Tiket PMT</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 16pt; color: #1e3a8a; }
        .header p { margin: 5px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ddd; }
        th { background-color: #f3f4f6; padding: 10px; text-align: left; font-size: 9pt; }
        td { padding: 8px; font-size: 9pt; vertical-align: top; }
        .status-done { color: green; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 9pt; color: #555; }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN HELPDESK & PEMELIHARAAN</h1>
        <p>Terminal Petikemas - Control & Audit Center</p>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 12%">Tanggal</th>
                <th style="width: 15%">Kode Tiket</th>
                <th style="width: 25%">Permasalahan</th>
                <th style="width: 15%">Pelapor</th>
                <th style="width: 15%">Teknisi</th>
                <th style="width: 13%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $index => $ticket)
            <tr>
                <td style="text-align: center">{{ $index + 1 }}</td>
                <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                <td><b>{{ $ticket->ticket_code }}</b></td>
                <td>
                    {{ $ticket->title }}<br>
                    <small style="color: #666">Lokasi: {{ $ticket->location }}</small>
                </td>
                <td>{{ $ticket->user->name }}</td>
                <td>{{ $ticket->technician->name ?? '-' }}</td>
                <td>
                    @if($ticket->status == 'approval')
                        <span class="status-done">SELESAI</span>
                    @else
                        {{ strtoupper($ticket->status) }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</p>
        <p>Oleh: {{ Auth::user()->name }} (Manager)</p>
    </div>

</body>
</html>