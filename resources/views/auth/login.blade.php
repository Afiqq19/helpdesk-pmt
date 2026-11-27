<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PMT Helpdesk</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200 h-screen flex items-center justify-center font-sans">
    
    <div class="fixed inset-0 z-0">
        <img src="{{ asset('images/background_pelindo.png') }}" 
             class="w-full h-full object-cover" 
             alt="Background Pelindo">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>
    
    <div class="relative z-10 bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-2xl w-full max-w-md border-t-4 border-orange-500 transform transition-all hover:scale-[1.01]">
        
        <div class="text-center mb-8">
            <img src="{{ asset('images/pelindo_logo.png') }}" alt="Logo PMT" class="h-16 mx-auto mb-4 object-contain">
            <h2 class="text-2xl font-bold text-blue-900 tracking-tight">Masuk ke Sistem</h2>
            <p class="text-sm text-gray-500 mt-1">Helpdesk PT. Prima Multi Terminal</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 rounded-r shadow-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="text-sm text-red-700">
                    <span class="font-bold block">Gagal Masuk:</span>
                    {{ $errors->first() }}
                </div>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email / ID Pengguna</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <input type="email" 
                           id="email"
                           name="email" 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all shadow-sm" 
                           placeholder="nama@pmt.co.id"
                           value="{{ old('email') }}"
                           required
                           autofocus>
                </div>
            </div>
            
            <div class="mb-8">
                <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input type="password" 
                           id="password"
                           name="password" 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all shadow-sm" 
                           placeholder="••••••••"
                           required>
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-blue-900 to-blue-800 hover:from-blue-800 hover:to-blue-700 text-white font-extrabold py-3 rounded-lg transition duration-300 shadow-lg tracking-wide transform active:scale-95">
                MASUK
            </button>
        </form>

        <div class="mt-8 text-center border-t border-gray-100 pt-4">
            <a href="/" class="text-xs text-gray-500 hover:text-orange-600 transition flex items-center justify-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>