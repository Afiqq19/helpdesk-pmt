<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk | PT. Prima Multi Terminal</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        .bg-pelindo {
            /* Menggunakan file background_pelindo.png dari folder public/images */
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), 
                        url("{{ asset('images/background_pelindo.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="bg-pelindo h-screen flex flex-col justify-center items-center text-white px-4">
        
        <div class="mb-8 bg-white p-6 rounded-2xl shadow-2xl flex flex-col items-center">
             <img src="{{ asset('images/pelindo_logo.png') }}" alt="Logo Pelindo" class="h-16 mb-2">
             <div class="text-center">
                 <h1 class="text-2xl font-bold text-blue-900 leading-none">PMT <span class="text-orange-500">Helpdesk</span></h1>
                 <p class="text-[10px] text-gray-500 tracking-widest font-bold uppercase mt-1">PT. Prima Multi Terminal</p>
             </div>
        </div>

        <div class="text-center max-w-2xl bg-black/20 backdrop-blur-sm p-8 rounded-3xl border border-white/10">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-4 drop-shadow-lg">
                Sistem Informasi <br> <span class="text-orange-400">Pelaporan Kerusakan</span>
            </h2>
            <p class="text-lg mb-8 text-gray-100 italic">
                "Layanan pengaduan sarana dan prasarana pelabuhan yang cepat, transparan, dan terukur untuk kelancaran operasional."
            </p>
            
            <div class="flex gap-4 justify-center">
                <a href="/login" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 px-10 rounded-full transition duration-300 shadow-xl hover:scale-105 transform">
                    Masuk ke Sistem
                </a>
            </div>
        </div>

        <div class="absolute bottom-6 text-sm text-gray-300 font-light tracking-wide">
            &copy; 2026 **PT. Prima Multi Terminal** - Pelindo Group
        </div>
    </div>
</body>
</html>