<!DOCTYPE html>
<html>
<head>
    <title>Berita Acara - {{ $ticket->ticket_code }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .logo { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .title { font-size: 14px; margin-top: 5px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #333; padding: 8px; vertical-align: top; }
        .label { background-color: #f0f0f0; font-weight: bold; width: 150px; }
        .photos { width: 100%; text-align: center; margin-top: 10px; }
        .photo-box { display: inline-block; width: 30%; margin: 1%; border: 1px solid #ccc; padding: 5px; vertical-align: top; }
        .photo-box img { width: 100%; height: auto; max-height: 150px; object-fit: contain; }
        .photo-label { display: block; margin-top: 5px; font-weight: bold; font-size: 10px; }
        .signature { margin-top: 40px; width: 100%; }
        .sign-box { width: 33%; float: left; text-align: center; }
        .sign-name { margin-top: 60px; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">PT. PELABUHAN INDONESIA (PERSERO)</div>
        <div class="title">BERITA ACARA PERBAIKAN PERANGKAT TI</div>
        <div>Nomor Tiket: {{ $ticket->ticket_code }}</div>
    </div>

    <table>
        <tr>
            <td class="label">Tanggal Lapor</td>
            <td>{{ $ticket->created_at->format('d F Y H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="label">Pelapor</td>
            <td>{{ $ticket->user->name }}</td>
        </tr>
        <tr>
            <td class="label">Lokasi</td>
            <td>{{ $ticket->location }}</td>
        </tr>
        <tr>
            <td class="label">Permasalahan</td>
            <td>
                <strong>{{ $ticket->title }}</strong><br>
                {{ $ticket->description }}
            </td>
        </tr>
        <tr>
            <td class="label">Teknisi</td>
            <td>{{ $ticket->technician->name ?? 'Belum Ditentukan' }}</td>
        </tr>
        <tr>
            <td class="label">Status Akhir</td>
            <td style="text-transform: uppercase;">{{ $ticket->status }}</td>
        </tr>
    </table>

    <div class="photos">
        <div class="photo-box">
            @if($ticket->image_before)
                <img src="{{ public_path('storage/' . str_replace('public/', '', $ticket->image_before)) }}">
            @else
                <div style="height: 100px; padding-top: 40px;">Tidak Ada Foto</div>
            @endif
            <span class="photo-label">1. KONDISI AWAL</span>
        </div>

        <div class="photo-box">
            @if($ticket->image_start_work)
                <img src="{{ public_path('storage/' . str_replace('public/', '', $ticket->image_start_work)) }}">
            @else
                <div style="height: 100px; padding-top: 40px;">Tidak Ada Foto</div>
            @endif
            <span class="photo-label">2. PROSES PENGERJAAN</span>
        </div>

        <div class="photo-box">
            @if($ticket->image_after)
                <img src="{{ public_path('storage/' . str_replace('public/', '', $ticket->image_after)) }}">
            @else
                <div style="height: 100px; padding-top: 40px;">Tidak Ada Foto</div>
            @endif
            <span class="photo-label">3. HASIL AKHIR</span>
        </div>
    </div>

    <div class="signature">
        <div class="sign-box">
            Mengetahui,<br>Pelapor
            <div class="sign-name">{{ $ticket->user->name }}</div>
        </div>
        <div class="sign-box">
            Dikerjakan Oleh,<br>Teknisi
            <div class="sign-name">{{ $ticket->technician->name ?? '....................' }}</div>
        </div>
        <div class="sign-box">
            Disetujui Oleh,<br>Supervisor
            <div class="sign-name">__________________</div>
        </div>
    </div>

</body>
</html>