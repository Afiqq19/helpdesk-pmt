<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMT Helpdesk | PT. Prima Multi Terminal</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-bg {
            background: linear-gradient(135deg, rgba(7, 19, 39, 0.92) 0%, rgba(15, 23, 42, 0.90) 100%),
                        url("{{ asset('images/background_pelindo.png') }}");
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col justify-between hero-bg antialiased">

    <!-- TOP HEADER / BRAND BAR -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center z-10">
        <div class="flex items-center gap-3">
            <div class="bg-white/10 p-2 rounded-2xl backdrop-blur-md border border-white/15 shadow-md">
                <img src="{{ asset('images/pelindo_logo.png') }}" class="h-8 brightness-0 invert" alt="Pelindo Logo">
            </div>
            <div>
                <span class="font-extrabold text-lg text-white tracking-tight">PMT <span class="text-orange-400">HELPDESK</span></span>
                <p class="text-[10px] text-slate-300 font-semibold uppercase tracking-wider">PT. Prima Multi Terminal</p>
            </div>
        </div>

        <div>
            @if(Auth::check())
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-blue-600/30 transition transform hover:-translate-y-0.5">
                    <i class="fas fa-gauge-high"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-xs font-extrabold px-6 py-2.5 rounded-xl shadow-lg shadow-orange-500/30 transition transform hover:-translate-y-0.5">
                    <i class="fas fa-arrow-right-to-bracket"></i> Masuk Sistem
                </a>
            @endif
        </div>
    </header>

    <!-- HERO SECTION -->
    <main class="w-full max-w-5xl mx-auto px-6 py-12 text-center z-10 flex flex-col items-center">
        
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-bold text-sky-300 backdrop-blur-md mb-6 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Pelayanan Cepat & Terintegrasi Operasional Pelabuhan
        </div>

        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight mb-6 max-w-4xl">
            Sistem Informasi <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-blue-400 to-orange-400">
                Pelaporan & Penanganan Kerusakan
            </span>
        </h1>

        <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed mb-10 font-normal">
            Solusi digital satu pintu untuk staf, teknisi, dan manajemen dalam melaporkan, menindaklanjuti, dan memverifikasi kelayakan sarana terminal peti kemas.
        </p>

        <!-- CTA BUTTONS -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-16">
            <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-sm shadow-xl shadow-blue-600/30 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                <span>Mulai Lapor / Masuk</span>
                <i class="fas fa-arrow-right text-xs"></i>
            </a>
            <a href="#fitur" class="w-full sm:w-auto px-7 py-4 rounded-2xl bg-white/10 hover:bg-white/15 text-white font-bold text-sm border border-white/20 backdrop-blur-md transition flex items-center justify-center gap-2">
                <i class="fas fa-layer-group text-slate-300"></i>
                <span>Fitur Unggulan</span>
            </a>
        </div>

        <!-- 3 VALUE PILLARS -->
        <div id="fitur" class="grid grid-cols-1 md:grid-cols-3 gap-5 w-full text-left">
            <div class="bg-slate-900/60 backdrop-blur-md border border-white/10 p-6 rounded-2xl shadow-xl hover:border-blue-500/40 transition">
                <div class="w-12 h-12 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center text-xl mb-4">
                    <i class="fas fa-camera"></i>
                </div>
                <h3 class="font-bold text-white text-base mb-1">Bukti Foto Sebelum & Sesudah</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Setiap penanganan wajib disertai dokumentasi foto visual untuk memastikan kualitas pengerjaan lapangan.
                </p>
            </div>

            <div class="bg-slate-900/60 backdrop-blur-md border border-white/10 p-6 rounded-2xl shadow-xl hover:border-orange-500/40 transition">
                <div class="w-12 h-12 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center text-xl mb-4">
                    <i class="fas fa-bell"></i>
                </div>
                <h3 class="font-bold text-white text-base mb-1">Notifikasi Telegram & Email</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Pengingat otomatis kepada teknisi dan supervisor saat ada tiket baru maupun tiket yang siap divalidasi.
                </p>
            </div>

            <div class="bg-slate-900/60 backdrop-blur-md border border-white/10 p-6 rounded-2xl shadow-xl hover:border-emerald-500/40 transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl mb-4">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <h3 class="font-bold text-white text-base mb-1">Export Laporan & PDF BAP</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Cetak berita acara pengerjaan tunggal maupun rekapitulasi bulanan secara instan untuk kebutuhan audit.
                </p>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="w-full max-w-7xl mx-auto px-6 py-6 border-t border-white/10 text-center text-xs text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-2 z-10">
        <span>&copy; {{ date('Y') }} <strong>PT. Prima Multi Terminal</strong> - Pelindo Group</span>
        <span class="text-slate-500">Kuala Tanjung, Sumatera Utara</span>
    </footer>

</body>
</html>
