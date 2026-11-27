<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pekerjaan - {{ date('d-m-Y') }}</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <style>
        /* SETUP KERTAS A4 */
        @page { margin: 0px; size: A4; }
        
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            margin: 0; 
            padding: 40px; 
            color: #333;
            background-color: #fff;
            font-size: 10pt;
        }

        /* CONTAINER PER HALAMAN (PAGE BREAK) */
        .page-container {
            width: 100%;
            height: 90vh; 
            position: relative;
            page-break-after: always;
        }
        .page-container:last-child { page-break-after: auto; }

        /* HEADER */
        .header-table { width: 100%; border-bottom: 2px solid #1e3a8a; padding-bottom: 15px; margin-bottom: 25px; }
        .logo { height: 45px; }
        .company-title { font-size: 14pt; font-weight: bold; color: #1e3a8a; text-transform: uppercase; }
        .doc-title { font-size: 10pt; font-weight: bold; margin-top: 5px; color: #555; }

        /* TABEL INFO (GRID) */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .info-table td { padding: 6px 0; vertical-align: top; }
        .label { font-size: 8pt; color: #64748b; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .value { font-size: 10pt; color: #000; font-weight: bold; margin-top: 2px; }
        
        /* STATUS BOX */
        .status-box { 
            display: inline-block; padding: 5px 12px; border-radius: 4px; color: white; font-weight: bold; font-size: 9pt; 
        }
        .bg-green { background-color: #059669; }
        .bg-red { background-color: #dc2626; }

        /* FOTO BUKTI */
        .photo-section { 
            background-color: #f8fafc; 
            border: 1px solid #e2e8f0; 
            border-radius: 8px; 
            padding: 15px; 
            margin-bottom: 20px; 
        }
        .section-header { 
            font-size: 9pt; font-weight: bold; color: #1e3a8a; border-bottom: 1px solid #cbd5e1; padding-bottom: 5px; margin-bottom: 10px; 
        }
        
        .photo-grid { width: 100%; table-layout: fixed; }
        .photo-cell { width: 33%; padding: 5px; text-align: center; vertical-align: top; }
        
        /* SOLUSI GAMBAR TERPOTONG: object-fit: contain */
        .photo-frame {
            width: 100%;
            height: 160px; /* Tinggi Tetap */
            border: 1px solid #cbd5e1;
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .photo-img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* GAMBAR UTUH (Tidak Zoom/Crop) */
        }
        .photo-caption { font-size: 8pt; margin-top: 5px; color: #64748b; font-weight: bold; }

        /* CATATAN */
        .note-box {
            background-color: #fffbeb; 
            border: 1px solid #fcd34d; 
            border-left: 4px solid #f59e0b; 
            padding: 12px; 
            border-radius: 4px; 
            font-size: 10pt; 
            font-style: italic; 
            color: #78350f;
            margin-bottom: 40px;
        }

        /* FOOTER TTD */
        .footer-table { width: 100%; margin-top: 30px; }
        .ttd-box { text-align: center; width: 200px; float: right; }
        .sign-line { border-bottom: 1px solid #333; margin-top: 60px; margin-bottom: 5px; width: 100%; display: inline-block; }
    </style>
</head>
<body>

    @foreach($tickets as $ticket)
    <div class="page-container">
        
        <table class="header-table">
            <tr>
                <td style="width: 20%;"><img src="{{ public_path('images/pelindo_logo.png') }}" class="logo"></td>
                <td style="width: 60%; text-align: center;">
                    <div class="company-title">PELINDO TERMINAL PETIKEMAS</div>
                    <div class="doc-title">BERITA ACARA PERBAIKAN (WORK ORDER)</div>
                    <div style="font-size: 8pt; margin-top: 4px; color: #666;">NO TIKET: {{ $ticket->ticket_code }}</div>
                </td>
                <td style="width: 20%; text-align: right;"><img src="{{ public_path('images/prima_logo.png') }}" class="logo"></td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td style="width: 25%;">
                    <div class="label">Pelapor</div>
                    <div class="value">{{ $ticket->user->name ?? 'Guest' }}</div>
                </td>
                <td style="width: 45%;">
                    <div class="label">Judul Keluhan</div>
                    <div class="value">{{ $ticket->title }}</div>
                </td>
                <td style="width: 30%; text-align: right;">
                    <div class="label">Status Akhir</div>
                    <div style="margin-top: 3px;">
                        @if($ticket->status == 'approval')
                            <span class="status-box bg-green">SELESAI (APPROVED)</span>
                        @else
                            <span class="status-box bg-red">DITOLAK / REVISI</span>
                        @endif
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="label">Lokasi</div>
                    <div class="value">{{ $ticket->location }}</div>
                </td>
                <td>
                    <div class="label">Teknisi Bertugas</div>
                    <div class="value">{{ $ticket->technician->name ?? '-' }}</div>
                </td>
                <td style="text-align: right;">
                    <div class="label">Tanggal Pengerjaan</div>
                    <div class="value">
                        {{ $ticket->started_at ? \Carbon\Carbon::parse($ticket->started_at)->format('d F Y') : '-' }}
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="3" style="padding-top: 10px;">
                    <div class="label">Durasi & Waktu</div>
                    <div class="value" style="font-family: monospace; color: #333;">
                        @if($ticket->started_at && $ticket->finished_at)
                            Mulai: {{ \Carbon\Carbon::parse($ticket->started_at)->format('H:i') }} 
                            &nbsp;&rarr;&nbsp; 
                            Selesai: {{ \Carbon\Carbon::parse($ticket->finished_at)->format('H:i') }} WIB
                            &nbsp; (Total: {{ ceil(\Carbon\Carbon::parse($ticket->started_at)->floatDiffInMinutes($ticket->finished_at)) }} Menit)
                        @else
                            -
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        <div class="photo-section">
            <div class="section-header">DOKUMENTASI PEKERJAAN</div>
            <table class="photo-grid">
                <tr>
                    <td class="photo-cell">
                        <div class="photo-frame">
                            @if($ticket->image_before)
                                <img src="{{ public_path('storage/' . $ticket->image_before) }}" class="photo-img">
                            @else
                                <span style="color: #cbd5e1; font-size: 9pt;">Tidak Ada Foto</span>
                            @endif
                        </div>
                        <div class="photo-caption">KONDISI AWAL</div>
                    </td>

                    <td class="photo-cell">
                        <div class="photo-frame">
                            @if($ticket->image_start_work)
                                <img src="{{ public_path('storage/' . $ticket->image_start_work) }}" class="photo-img">
                            @else
                                <span style="color: #cbd5e1; font-size: 9pt;">-</span>
                            @endif
                        </div>
                        <div class="photo-caption">PROSES</div>
                    </td>

                    <td class="photo-cell">
                        <div class="photo-frame">
                            @if($ticket->image_after)
                                <img src="{{ public_path('storage/' . $ticket->image_after) }}" class="photo-img">
                            @else
                                <span style="color: #cbd5e1; font-size: 9pt;">Tidak Ada Foto</span>
                            @endif
                        </div>
                        <div class="photo-caption">HASIL AKHIR</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="label" style="margin-bottom: 5px;">CATATAN / SOLUSI TEKNIS:</div>
        <div class="note-box">
            "{{ $ticket->technician_note ?? 'Tidak ada catatan khusus dari teknisi.' }}"
        </div>

        <table class="footer-table">
            <tr>
                <td style="width: 60%;"></td> <td style="width: 40%; text-align: center;">
                    <div style="margin-bottom: 10px;">Medan, {{ date('d F Y') }}</div>
                    <div style="margin-bottom: 60px;">Mengetahui / Menyetujui,</div>
                    
                    <div style="font-weight: bold; text-decoration: underline;">{{ Auth::user()->name }}</div>
                    <div style="font-size: 9pt; color: #666;">Supervisor IT</div>
                </td>
            </tr>
        </table>

    </div>
    @endforeach

</body>
</html>