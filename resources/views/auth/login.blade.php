<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem | Helpdesk PT. Prima Multi Terminal</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .bg-mesh {
            background: linear-gradient(135deg, rgba(10, 37, 64, 0.94) 0%, rgba(15, 23, 42, 0.92) 100%),
                        url("{{ asset('images/background_pelindo.png') }}");
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-mesh min-h-screen flex items-center justify-center p-4 antialiased">

    <!-- LOGIN WRAPPER -->
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 rounded-3xl overflow-hidden shadow-2xl border border-white/20 glass-card">
        
        <!-- LEFT SIDE: HERO BRANDING -->
        <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 p-8 sm:p-10 text-white flex flex-col justify-between relative overflow-hidden">
            <!-- Decorative Glow Circles -->
            <div class="absolute -top-20 -left-20 w-60 h-60 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -right-20 w-60 h-60 bg-orange-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-white/10 p-2.5 rounded-2xl backdrop-blur-md border border-white/20 shadow-md">
                        <img src="{{ asset('images/pelindo_logo.png') }}" class="h-8 w-auto brightness-0 invert" alt="Pelindo">
                    </div>
                    <div>
                        <h1 class="font-extrabold text-xl tracking-tight leading-none text-white">HELPDESK PMT</h1>
                        <p class="text-[10px] text-blue-300 font-semibold uppercase tracking-widest mt-1">PT. Prima Multi Terminal</p>
                    </div>
                </div>

                <div class="space-y-4 my-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-500/20 text-blue-300 border border-blue-400/30">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Enterprise Port Service v2.5
                    </span>
                    <h2 class="text-3xl font-extrabold leading-snug tracking-tight">
                        Layanan Cepat & Tanggap <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-orange-400">Kerusakan Fasilitas</span>
                    </h2>
                    <p class="text-xs text-slate-300 leading-relaxed font-normal">
                        Platform terpadu untuk pelaporan kendala IT, sarana, dan fasilitas operasional pelabuhan dengan tracking transparan dan audit real-time.
                    </p>
                </div>
            </div>

            <!-- QUICK ACCREDITATION / STATS -->
            <div class="relative z-10 border-t border-white/10 pt-6 mt-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/5 p-3 rounded-xl border border-white/10">
                        <p class="text-[10px] text-slate-400 uppercase font-semibold">Tingkat Penanganan</p>
                        <p class="text-lg font-extrabold text-sky-400 mt-0.5">99.2%</p>
                    </div>
                    <div class="bg-white/5 p-3 rounded-xl border border-white/10">
                        <p class="text-[10px] text-slate-400 uppercase font-semibold">Respon Validasi</p>
                        <p class="text-lg font-extrabold text-orange-400 mt-0.5">&lt; 15 Menit</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE: LOGIN FORM -->
        <div class="lg:col-span-7 p-8 sm:p-12 bg-white flex flex-col justify-between">
            
            <div>
                <!-- FORM HEADER -->
                <div class="mb-6">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Selamat Datang Kembali 👋</h3>
                    <p class="text-xs text-slate-500 mt-1">Silakan masuk dengan akun pegawai atau pilih role uji coba di bawah.</p>
                </div>

                <!-- QUICK LOGIN SHORTCUT PILLS -->
                <div class="mb-6 p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80">
                    <p class="text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                        <i class="fas fa-bolt text-amber-500 text-xs"></i>
                        Pilih Cepat Akun Demo:
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-1.5 text-center">
                        <button type="button" onclick="fillAccount('admin@pmt.co.id')" class="px-2 py-1.5 rounded-lg text-[11px] font-bold bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 hover:border-rose-300 transition shadow-sm">
                            Admin
                        </button>
                        <button type="button" onclick="fillAccount('manager@pmt.co.id')" class="px-2 py-1.5 rounded-lg text-[11px] font-bold bg-white hover:bg-purple-50 text-purple-600 border border-slate-200 hover:border-purple-300 transition shadow-sm">
                            Manager
                        </button>
                        <button type="button" onclick="fillAccount('supervisor@pmt.co.id')" class="px-2 py-1.5 rounded-lg text-[11px] font-bold bg-white hover:bg-amber-50 text-amber-600 border border-slate-200 hover:border-amber-300 transition shadow-sm">
                            Supervisor
                        </button>
                        <button type="button" onclick="fillAccount('teknisi@pmt.co.id')" class="px-2 py-1.5 rounded-lg text-[11px] font-bold bg-white hover:bg-sky-50 text-sky-600 border border-slate-200 hover:border-sky-300 transition shadow-sm">
                            Teknisi
                        </button>
                        <button type="button" onclick="fillAccount('user@pmt.co.id')" class="px-2 py-1.5 rounded-lg text-[11px] font-bold bg-white hover:bg-emerald-50 text-emerald-600 border border-slate-200 hover:border-emerald-300 transition shadow-sm col-span-2 sm:col-span-1">
                            User
                        </button>
                    </div>
                </div>

                <!-- ERROR ALERT -->
                @if ($errors->any())
                    <div class="mb-5 p-3.5 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl shadow-sm flex items-start gap-3">
                        <i class="fas fa-circle-exclamation text-rose-500 text-base mt-0.5"></i>
                        <div class="text-xs text-rose-700 font-medium">
                            <span class="font-bold block">Autentikasi Gagal:</span>
                            {{ $errors->first() }}
                        </div>
                    </div>
                @endif

                <!-- MAIN FORM -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email / ID</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-envelope text-xs"></i>
                            </div>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   required 
                                   autofocus
                                   placeholder="contoh: user@pmt.co.id" 
                                   class="w-full pl-10 pr-4 py-3 bg-slate-50/50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-lock text-xs"></i>
                            </div>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   placeholder="••••••••" 
                                   class="w-full pl-10 pr-11 py-3 bg-slate-50/50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition shadow-sm">
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <i id="eyeIcon" class="fas fa-eye text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 hover:from-blue-800 hover:to-indigo-800 text-white text-xs font-extrabold uppercase tracking-wider shadow-lg shadow-blue-600/30 hover:shadow-xl hover:shadow-blue-600/40 transition-all duration-300 transform active:scale-[0.99] flex items-center justify-center gap-2">
                            <span>Masuk ke Dashboard</span>
                            <i class="fas fa-arrow-right text-xs"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- FOOTER INFO -->
            <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <a href="/" class="hover:text-blue-600 transition flex items-center gap-1 font-semibold">
                    <i class="fas fa-chevron-left text-[9px]"></i> Beranda
                </a>
                <span>&copy; {{ date('Y') }} PT. Prima Multi Terminal</span>
            </div>

        </div>

    </div>

    <script>
        function fillAccount(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
        }

        function togglePasswordVisibility() {
            const passInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
