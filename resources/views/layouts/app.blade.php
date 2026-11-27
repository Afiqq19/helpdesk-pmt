<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helpdesk PMT') | PT. Prima Multi Terminal</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            navy: '#0A2540',
                            dark: '#0B132B',
                            primary: '#1E40AF',
                            blue: '#2563EB',
                            light: '#EFF6FF',
                            orange: '#F97316',
                            teal: '#0D9488',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ApexCharts (if needed) -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Custom Ultra-thin Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .sidebar-bg {
            background: linear-gradient(180deg, #091322 0%, #0F172A 50%, #070D19 100%);
        }

        .nav-item-active {
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.18) 0%, rgba(37, 99, 235, 0.03) 100%);
            border-left: 3px solid #3B82F6;
            color: #60A5FA !important;
            font-weight: 600;
        }

        .badge-pulse::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
            background-color: currentColor;
            opacity: 0.5;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50/80 text-slate-800 antialiased h-full overflow-hidden flex flex-col">

    @php
        $user = Auth::user();
        $role = strtolower($user->role ?? 'user');

        $roleLabels = [
            'admin' => ['label' => 'Administrator', 'badge' => 'bg-rose-500/10 text-rose-400 border-rose-500/30', 'icon' => 'fa-shield-halved'],
            'manager' => ['label' => 'Executive Manager', 'badge' => 'bg-purple-500/10 text-purple-400 border-purple-500/30', 'icon' => 'fa-chart-pie'],
            'supervisor' => ['label' => 'Field Supervisor', 'badge' => 'bg-amber-500/10 text-amber-400 border-amber-500/30', 'icon' => 'fa-user-check'],
            'technician' => ['label' => 'Technical Specialist', 'badge' => 'bg-sky-500/10 text-sky-400 border-sky-500/30', 'icon' => 'fa-screwdriver-wrench'],
            'user' => ['label' => 'Staff Pelapor', 'badge' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30', 'icon' => 'fa-user-tie'],
        ];
        $currentRole = $roleLabels[$role] ?? $roleLabels['user'];
    @endphp

    <div class="flex h-full w-full overflow-hidden">
        
        <!-- SIDEBAR DESKTOP -->
        <aside class="w-72 sidebar-bg text-slate-300 hidden lg:flex flex-col border-r border-slate-800/80 shadow-2xl z-30 select-none flex-shrink-0">
            
            <!-- BRAND LOGO -->
            <div class="h-20 flex items-center px-6 border-b border-slate-800/80 gap-3.5">
                <div class="bg-white/10 p-2 rounded-xl backdrop-blur-md border border-white/10 shadow-inner flex items-center justify-center">
                    <img src="{{ asset('images/pelindo_logo.png') }}" class="h-7 w-auto object-contain brightness-0 invert" alt="Pelindo PMT">
                </div>
                <div class="overflow-hidden">
                    <div class="flex items-center gap-1.5">
                        <span class="font-extrabold text-base tracking-tight text-white">HELPDESK</span>
                        <span class="text-xs font-bold text-orange-400 bg-orange-500/10 px-1.5 py-0.5 rounded border border-orange-500/20">PMT</span>
                    </div>
                    <p class="text-[10px] text-slate-400 font-medium tracking-wider uppercase mt-0.5 truncate">Prima Multi Terminal</p>
                </div>
            </div>

            <!-- USER MINI CARD -->
            <div class="px-5 py-4 border-b border-slate-800/60 bg-slate-900/40">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-sky-400 p-0.5 shadow-md shadow-blue-900/30">
                            @if($user && $user->avatar && Storage::disk('public')->exists($user->avatar))
                                <img src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover rounded-[10px]" alt="{{ $user->name }}">
                            @else
                                <div class="w-full h-full bg-slate-800 rounded-[10px] flex items-center justify-center font-bold text-white text-sm">
                                    {{ substr($user->name ?? 'U', 0, 2) }}
                                </div>
                            @endif
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-500 border-2 border-slate-900 rounded-full"></span>
                    </div>
                    <div class="overflow-hidden flex-1">
                        <h4 class="text-xs font-bold text-white truncate">{{ $user->name ?? 'User' }}</h4>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold border {{ $currentRole['badge'] }}">
                                <i class="fas {{ $currentRole['icon'] }} text-[8px]"></i>
                                {{ $currentRole['label'] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NAVIGATION MENU -->
            <nav class="flex-1 px-3.5 py-5 space-y-1.5 overflow-y-auto">
                <div class="px-3 pb-2 text-[10px] font-extrabold tracking-wider text-slate-400 uppercase">Navigasi Utama</div>

                @if($role === 'admin')
                    <!-- ADMIN MENUS -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-all {{ request()->routeIs('admin.dashboard') ? 'nav-item-active' : '' }}">
                        <div class="w-8 h-8 rounded-lg bg-slate-800/80 flex items-center justify-center text-slate-300">
                            <i class="fas fa-users-gear text-sm"></i>
                        </div>
                        <span>Manajemen User</span>
                    </a>
                @elseif($role === 'manager')
                    <!-- MANAGER MENUS -->
                    <a href="{{ route('manager.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-all {{ request()->routeIs('manager.dashboard') ? 'nav-item-active' : '' }}">
                        <div class="w-8 h-8 rounded-lg bg-slate-800/80 flex items-center justify-center text-slate-300">
                            <i class="fas fa-chart-line text-sm"></i>
                        </div>
                        <span>Executive Dashboard</span>
                    </a>
                    <a href="{{ route('manager.report') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-all {{ request()->routeIs('manager.report*') ? 'nav-item-active' : '' }}">
                        <div class="w-8 h-8 rounded-lg bg-slate-800/80 flex items-center justify-center text-slate-300">
                            <i class="fas fa-file-invoice text-sm"></i>
                        </div>
                        <span>Laporan & Rekap PDF</span>
                    </a>
                @elseif($role === 'supervisor')
                    <!-- SUPERVISOR MENUS -->
                    <a href="{{ route('supervisor.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-all {{ request()->routeIs('supervisor.dashboard') ? 'nav-item-active' : '' }}">
                        <div class="w-8 h-8 rounded-lg bg-slate-800/80 flex items-center justify-center text-slate-300">
                            <i class="fas fa-list-check text-sm"></i>
                        </div>
                        <span>Validasi & Pengawasan</span>
                    </a>
                    <a href="{{ route('spv.history') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-all {{ request()->routeIs('spv.history*') ? 'nav-item-active' : '' }}">
                        <div class="w-8 h-8 rounded-lg bg-slate-800/80 flex items-center justify-center text-slate-300">
                            <i class="fas fa-clock-rotate-left text-sm"></i>
                        </div>
                        <span>Riwayat & Rekap Tiket</span>
                    </a>
                @elseif($role === 'technician')
                    <!-- TECHNICIAN MENUS -->
                    <a href="{{ route('technician.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-all {{ request()->routeIs('technician.dashboard') ? 'nav-item-active' : '' }}">
                        <div class="w-8 h-8 rounded-lg bg-slate-800/80 flex items-center justify-center text-slate-300">
                            <i class="fas fa-toolbox text-sm"></i>
                        </div>
                        <span>Tugas & Pengerjaan</span>
                    </a>
                @else
                    <!-- USER / PELAPOR MENUS -->
                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-all {{ request()->routeIs('user.dashboard') ? 'nav-item-active' : '' }}">
                        <div class="w-8 h-8 rounded-lg bg-slate-800/80 flex items-center justify-center text-slate-300">
                            <i class="fas fa-ticket text-sm"></i>
                        </div>
                        <span>Laporan Kendala Saya</span>
                    </a>
                @endif

                <div class="pt-4 pb-2 px-3 text-[10px] font-extrabold tracking-wider text-slate-400 uppercase">Akun & Sistem</div>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800/60 transition-all {{ request()->routeIs('profile.edit') ? 'nav-item-active' : '' }}">
                    <div class="w-8 h-8 rounded-lg bg-slate-800/80 flex items-center justify-center text-slate-300">
                        <i class="fas fa-user-pen text-sm"></i>
                    </div>
                    <span>Profil & Keamanan</span>
                </a>
            </nav>

            <!-- SIDEBAR FOOTER -->
            <div class="p-4 border-t border-slate-800/80 bg-slate-950/40">
                <form id="logout-form-desktop" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" onclick="confirmLogoutModal('logout-form-desktop')" class="w-full flex items-center justify-center gap-2.5 bg-slate-900 hover:bg-rose-600/90 text-slate-300 hover:text-white text-xs font-bold py-2.5 px-4 rounded-xl border border-slate-800 hover:border-rose-500/40 transition-all duration-300 group shadow-sm">
                        <i class="fas fa-arrow-right-from-bracket group-hover:-translate-x-1 transition-transform"></i>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN VIEW WRAPPER -->
        <div class="flex-1 flex flex-col h-full overflow-hidden bg-slate-50">
            
            <!-- TOP NAVBAR -->
            <header class="h-20 glass-panel border-b border-slate-200/80 flex items-center justify-between px-6 lg:px-8 z-20 flex-shrink-0 shadow-sm">
                
                <!-- Left Title & Mobile Toggle -->
                <div class="flex items-center gap-4">
                    <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-600 flex items-center justify-center hover:bg-slate-100 focus:outline-none shadow-sm">
                        <i class="fas fa-bars-staggered text-sm"></i>
                    </button>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg lg:text-xl font-extrabold text-slate-900 tracking-tight">@yield('page_title', 'Helpdesk PMT')</h2>
                            <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200/60">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                                Live Monitoring
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium hidden sm:block">@yield('page_subtitle', 'Sistem Pengaduan Sarana & Fasilitas Pelabuhan')</p>
                    </div>
                </div>

                <!-- Right Actions & Profile Menu -->
                <div class="flex items-center gap-3 sm:gap-4">
                    
                    <!-- Quick Time Indicator -->
                    <div class="hidden md:flex flex-col text-right pr-2 border-r border-slate-200">
                        <span class="text-xs font-bold text-slate-700 font-mono">{{ date('d M Y') }}</span>
                        <span class="text-[10px] text-slate-400 font-medium">PT. Prima Multi Terminal</span>
                    </div>

                    <!-- Profile Dropdown Button -->
                    <div class="relative" id="userDropdownContainer">
                        <button type="button" onclick="toggleUserDropdown()" class="flex items-center gap-3 p-1.5 pl-2 sm:pr-3 rounded-full hover:bg-slate-100 border border-transparent hover:border-slate-200 transition focus:outline-none">
                            <div class="text-right hidden sm:block">
                                <p class="text-xs font-bold text-slate-800 leading-tight">{{ $user->name ?? 'User' }}</p>
                                <p class="text-[10px] text-slate-500 font-medium capitalize">{{ $user->unit ?? $role }}</p>
                            </div>
                            <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-md border-2 border-white">
                                @if($user && $user->avatar && Storage::disk('public')->exists($user->avatar))
                                    <img src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover rounded-full">
                                @else
                                    {{ substr($user->name ?? 'U', 0, 2) }}
                                @endif
                            </div>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 hidden sm:block"></i>
                        </button>

                        <!-- Dropdown Panel -->
                        <div id="userDropdownPanel" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-2xl border border-slate-100 py-2 z-50 transform origin-top-right transition-all">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-800">{{ $user->name ?? 'User' }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ $user->email ?? '' }}</p>
                                @if($user && $user->nipp)
                                    <span class="inline-block mt-1 text-[9px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">NIPP: {{ $user->nipp }}</span>
                                @endif
                            </div>

                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                                <i class="fas fa-user-gear w-4 text-slate-400"></i>
                                <span>Edit Profil Saya</span>
                            </a>

                            <div class="border-t border-slate-100 my-1"></div>

                            <form id="logout-form-header" action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="button" onclick="confirmLogoutModal('logout-form-header')" class="w-full flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                    <i class="fas fa-power-off w-4 text-rose-500"></i>
                                    <span>Keluar dari Aplikasi</span>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </header>

            <!-- MAIN CONTENT AREA -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <div class="max-w-7xl mx-auto space-y-6">
                    @yield('content')
                </div>
            </main>

        </div>
    </div>

    <!-- MOBILE SIDEBAR DRAWER -->
    <div id="mobileSidebarDrawer" class="fixed inset-0 z-50 hidden">
        <div onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-y-0 left-0 w-72 sidebar-bg text-white shadow-2xl flex flex-col z-10">
            <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/pelindo_logo.png') }}" class="h-7 brightness-0 invert" alt="Logo">
                    <span class="font-extrabold text-sm tracking-tight">PMT HELPDESK</span>
                </div>
                <button onclick="toggleMobileSidebar()" class="text-slate-400 hover:text-white text-lg">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="flex-1 px-4 py-6 overflow-y-auto space-y-2">
                @if($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fas fa-users-gear"></i> Manajemen User
                    </a>
                @elseif($role === 'manager')
                    <a href="{{ route('manager.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('manager.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fas fa-chart-line"></i> Dashboard Eksekutif
                    </a>
                    <a href="{{ route('manager.report') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('manager.report*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fas fa-file-invoice"></i> Laporan & Rekap PDF
                    </a>
                @elseif($role === 'supervisor')
                    <a href="{{ route('supervisor.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('supervisor.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fas fa-list-check"></i> Validasi Tiket
                    </a>
                    <a href="{{ route('spv.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('spv.history*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fas fa-clock-rotate-left"></i> Riwayat & Rekap
                    </a>
                @elseif($role === 'technician')
                    <a href="{{ route('technician.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('technician.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fas fa-toolbox"></i> Tugas & Pengerjaan
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('user.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fas fa-ticket"></i> Laporan Saya
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('profile.edit') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fas fa-user-pen"></i> Profil Saya
                </a>
            </div>
            <div class="p-4 border-t border-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- GLOBAL JS LOGIC -->
    <script>
        // Toggle User Dropdown
        function toggleUserDropdown() {
            const panel = document.getElementById('userDropdownPanel');
            panel.classList.toggle('hidden');
        }

        // Close dropdown when clicked outside
        window.addEventListener('click', function(e) {
            const container = document.getElementById('userDropdownContainer');
            if (container && !container.contains(e.target)) {
                const panel = document.getElementById('userDropdownPanel');
                if (panel && !panel.classList.contains('hidden')) {
                    panel.classList.add('hidden');
                }
            }
        });

        // Mobile Sidebar Toggle
        function toggleMobileSidebar() {
            const drawer = document.getElementById('mobileSidebarDrawer');
            drawer.classList.toggle('hidden');
        }

        // Logout Confirmation with SweetAlert2
        function confirmLogoutModal(formId) {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: 'Apakah Anda yakin ingin keluar dari sistem Helpdesk PMT?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#E11D48',
                cancelButtonColor: '#64748B',
                confirmButtonText: '<i class="fas fa-power-off mr-1.5"></i> Ya, Keluar',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-3xl shadow-2xl border border-slate-100',
                    confirmButton: 'rounded-xl font-bold px-5 py-2.5 shadow-md',
                    cancelButton: 'rounded-xl font-bold px-5 py-2.5'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        // Auto display session alerts
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    timer: 2500,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-3xl shadow-2xl' }
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian!',
                    text: "{{ session('error') }}",
                    customClass: { popup: 'rounded-3xl shadow-2xl' }
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Input',
                    text: "{{ $errors->first() }}",
                    customClass: { popup: 'rounded-3xl shadow-2xl' }
                });
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
