<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | PMT Helpdesk</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .sidebar-gradient { background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased h-screen overflow-hidden flex">

    <aside class="w-72 sidebar-gradient text-white hidden md:flex flex-col shadow-2xl z-20">
        <div class="h-20 flex items-center px-8 border-b border-slate-700/50">
            <div class="bg-white/10 p-2 rounded-lg mr-3 backdrop-blur-sm">
                <img src="{{ asset('images/pelindo_logo.png') }}" class="h-6 brightness-0 invert" alt="Logo">
            </div>
            <div>
                <h1 class="font-bold text-lg tracking-tight text-white leading-none">PMT <span class="text-blue-400">ADMIN</span></h1>
                <p class="text-[10px] text-slate-400 font-medium tracking-widest mt-1">HELPDESK SYSTEM</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Main Menu</p>
            
            <a href="#" class="flex items-center gap-3 px-4 py-3 bg-blue-600/90 rounded-xl text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition-all hover:bg-blue-600">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                    <i class="fas fa-users-cog text-white"></i>
                </div>
                <span>Manajemen User</span>
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800/50 hover:text-white rounded-xl text-sm font-medium transition-all group">
                <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center group-hover:bg-blue-500/20 group-hover:text-blue-400 transition">
                    <i class="fas fa-tags"></i>
                </div>
                <span>Kategori Masalah</span>
                <span class="ml-auto bg-slate-800 text-[10px] px-2 py-0.5 rounded text-slate-400 border border-slate-700">Soon</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-700/50 bg-[#0b1120]/50">
            <div class="flex items-center gap-3 mb-4 px-2">
                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-500 flex items-center justify-center text-sm font-bold text-white shadow-lg border-2 border-white/10">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-emerald-400 font-bold flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Online
                    </p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center justify-center gap-2 bg-slate-800 hover:bg-red-600/90 hover:text-white text-slate-400 text-xs font-bold py-2.5 rounded-lg transition-all duration-300 group border border-slate-700 hover:border-red-500">
                    <i class="fas fa-sign-out-alt group-hover:-translate-x-1 transition-transform"></i> Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 h-full overflow-y-auto bg-slate-50 relative flex flex-col">
        
        <div class="md:hidden bg-white/80 backdrop-blur-md p-4 flex justify-between items-center shadow-sm sticky top-0 z-10 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/pelindo_logo.png') }}" class="h-6" alt="Logo">
                <span class="font-bold text-slate-800">Admin Panel</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-slate-400 hover:text-red-600"><i class="fas fa-power-off text-lg"></i></button>
            </form>
        </div>

        <div class="p-6 md:p-10 max-w-7xl mx-auto w-full">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Manajemen Pengguna</h2>
                    <p class="text-slate-500 mt-2 text-sm">Kelola hak akses, unit kerja, dan data pegawai PMT dengan mudah.</p>
                </div>
                <button onclick="openCreateModal()" class="group bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl shadow-lg shadow-blue-500/30 font-bold flex items-center gap-3 transition-all transform hover:-translate-y-1">
                    <div class="bg-white/20 p-1.5 rounded-full">
                        <i class="fas fa-plus text-xs"></i>
                    </div>
                    <span>Tambah User Baru</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-lg transition-all group relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-1.5 bg-blue-500"></div>
                    <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Total Akun</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">{{ $totalUsers }}</h3>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-lg transition-all group relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-1.5 bg-orange-500"></div>
                    <div class="w-16 h-16 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Teknisi Lapangan</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">{{ $technicians }}</h3>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-lg transition-all group relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-1.5 bg-indigo-500"></div>
                    <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-3xl group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Staff / Management</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">{{ $totalUsers - $technicians }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                
                <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
                    <form action="" method="GET" class="flex items-center gap-3 w-full md:w-auto">
                        <div class="relative w-full md:w-56">
                            <i class="fas fa-filter absolute left-3 top-3 text-slate-400 text-xs"></i>
                            <select name="role" onchange="this.form.submit()" class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none cursor-pointer shadow-sm">
                                <option value="">Semua Role</option>
                                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                                <option value="technician" {{ request('role') == 'technician' ? 'selected' : '' }}>Teknisi</option>
                                <option value="supervisor" {{ request('role') == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                                <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                            </select>
                        </div>
                    </form>
                    <form action="" method="GET" class="w-full md:w-80 relative group">
                        <i class="fas fa-search absolute left-4 top-3 text-slate-400 group-hover:text-blue-500 transition"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau NIPP..." class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition shadow-sm">
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold tracking-wider">
                                <th class="px-6 py-4">User Profile</th>
                                <th class="px-6 py-4">Role & Akses</th>
                                <th class="px-6 py-4">Kontak & Unit</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $user)
                            <tr class="hover:bg-blue-50/30 transition duration-150 group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-sm font-bold text-slate-600 border border-slate-300 shadow-sm">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm group-hover:text-blue-600 transition">{{ $user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                            @if($user->nipp)
                                                <span class="inline-block mt-1 text-[10px] px-1.5 py-0.5 bg-slate-100 rounded text-slate-500 border border-slate-200 font-mono">NIPP: {{ $user->nipp }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $roleConfig = [
                                            'admin' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'border' => 'border-red-200', 'icon' => 'fa-shield-alt'],
                                            'manager' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'border' => 'border-purple-200', 'icon' => 'fa-chart-line'],
                                            'supervisor' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-indigo-200', 'icon' => 'fa-user-check'],
                                            'technician' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'border' => 'border-orange-200', 'icon' => 'fa-tools'],
                                            'user' => ['bg' => 'bg-green-50', 'text' => 'text-green-600', 'border' => 'border-green-200', 'icon' => 'fa-user'],
                                        ];
                                        $config = $roleConfig[$user->role] ?? $roleConfig['user'];
                                    @endphp
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }}">
                                        <i class="fas {{ $config['icon'] }} text-[10px]"></i>
                                        {{ strtoupper($user->role) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2 text-slate-600 text-sm font-medium">
                                        <i class="fas fa-building text-slate-400"></i>
                                        {{ $user->unit }}
                                    </div>
                                    
                                    @if($user->phone)
                                        <a href="https://wa.me/{{ $user->phone }}" target="_blank" class="inline-flex items-center gap-1.5 mt-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 hover:text-emerald-800 px-2.5 py-1 rounded-md text-xs font-bold transition border border-emerald-100 group/wa">
                                            <i class="fab fa-whatsapp text-emerald-500 text-sm group-hover/wa:scale-110 transition-transform"></i>
                                            {{ $user->phone }}
                                        </a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        
                                        <button onclick="openEditModal(this)" data-user='@json($user)' 
                                            class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-amber-500 hover:text-amber-600 hover:border-amber-200 hover:bg-amber-50 transition shadow-sm flex items-center justify-center group/btn" 
                                            title="Edit User">
                                            <i class="fas fa-pencil-alt text-sm group-hover/btn:scale-110 transition-transform"></i>
                                        </button>

                                        @if(auth()->user()->id !== $user->id)
                                            <form id="delete-form-{{ $user->id }}" action="{{ route('admin.user.delete', $user->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="button" onclick="confirmDelete('delete-form-{{ $user->id }}')" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-200 hover:bg-red-50 transition shadow-sm flex items-center justify-center group/btn" title="Hapus User">
                                                    <i class="fas fa-trash-alt text-sm group-hover/btn:scale-110 transition-transform"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center">
                                        <div class="bg-slate-50 p-4 rounded-full mb-3">
                                            <i class="fas fa-search text-3xl text-slate-300"></i>
                                        </div>
                                        <p class="text-sm font-medium">Tidak ada data user ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </main>

    <div id="userModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" id="modalBackdrop"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" id="modalPanel">
                    
                    <div class="bg-slate-50 px-6 py-5 border-b border-slate-200 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 shadow-sm">
                                <i class="fas fa-user-plus text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 leading-tight">Tambah Pengguna Baru</h3>
                                <p class="text-xs text-slate-500">Lengkapi data pegawai di bawah ini.</p>
                            </div>
                        </div>
                        <button onclick="closeCreateModal()" class="text-slate-400 hover:text-red-500 transition text-2xl focus:outline-none">&times;</button>
                    </div>

                    <form action="{{ route('admin.user.store') }}" method="POST" class="p-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                            <div><label class="block text-xs font-bold text-slate-600 uppercase mb-2">Nama Lengkap</label><input type="text" name="name" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
                            <div><label class="block text-xs font-bold text-slate-600 uppercase mb-2">NIPP</label><input type="text" name="nipp" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
                            <div><label class="block text-xs font-bold text-slate-600 uppercase mb-2">Email</label><input type="email" name="email" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
                            <div><label class="block text-xs font-bold text-slate-600 uppercase mb-2">No HP (WhatsApp)</label><input type="number" name="phone" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></div>
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Unit Kerja</label>
                                <select name="unit" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition">
                                    <option value="IT Support">IT Support</option><option value="Jaringan & Server">Jaringan & Server</option><option value="Operasional">Operasional</option><option value="Teknik">Teknik</option><option value="Keuangan">Keuangan</option><option value="HSSE">HSSE</option><option value="Umum">Umum</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Role</label>
                                <select name="role" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition">
                                    <option value="user">User</option><option value="technician">Teknisi</option><option value="supervisor">Supervisor</option><option value="manager">Manager</option><option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3 mb-6">
                            <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                            <div>
                                <p class="text-xs text-blue-700 font-bold mb-1">Password Default</p>
                                <p class="text-xs text-blue-600">Password otomatis diset: <span class="font-mono bg-white border border-blue-200 px-1.5 py-0.5 rounded text-blue-800">Pelindo123</span></p>
                            </div>
                            <input type="hidden" name="password" value="Pelindo123">
                        </div>

                        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                            <button type="button" onclick="closeCreateModal()" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition shadow-sm">Batal</button>
                            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="editUserModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" id="editModalBackdrop"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" id="editModalPanel">
                    
                    <div class="bg-slate-50 px-6 py-5 border-b border-slate-200 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 shadow-sm">
                                <i class="fas fa-pencil-alt text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 leading-tight">Edit Data Pengguna</h3>
                                <p class="text-xs text-slate-500">Perbarui informasi pegawai.</p>
                            </div>
                        </div>
                        <button onclick="closeEditModal()" class="text-slate-400 hover:text-red-500 transition text-2xl focus:outline-none">&times;</button>
                    </div>

                    <form id="editForm" method="POST" class="p-6">
                        @csrf
                        @method('PUT') 
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                            <div><label class="block text-xs font-bold text-slate-600 uppercase mb-2">Nama Lengkap</label><input type="text" name="name" id="edit_name" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"></div>
                            <div><label class="block text-xs font-bold text-slate-600 uppercase mb-2">NIPP</label><input type="text" name="nipp" id="edit_nipp" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"></div>
                            <div><label class="block text-xs font-bold text-slate-600 uppercase mb-2">Email</label><input type="email" name="email" id="edit_email" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"></div>
                            <div><label class="block text-xs font-bold text-slate-600 uppercase mb-2">No HP (WhatsApp)</label><input type="number" name="phone" id="edit_phone" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"></div>
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Unit Kerja</label>
                                <select name="unit" id="edit_unit" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 outline-none transition">
                                    <option value="IT Support">IT Support</option><option value="Jaringan & Server">Jaringan & Server</option><option value="Operasional">Operasional</option><option value="Teknik">Teknik</option><option value="Keuangan">Keuangan</option><option value="HSSE">HSSE</option><option value="Umum">Umum</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Role</label>
                                <select name="role" id="edit_role" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 outline-none transition">
                                    <option value="user">User</option><option value="technician">Teknisi</option><option value="supervisor">Supervisor</option><option value="manager">Manager</option><option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Ganti Password (Opsional)</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-4 top-3 text-slate-400"></i>
                                <input type="text" name="password_new" placeholder="Isi jika ingin ubah password" class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-4">
                            <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition shadow-sm">Batal</button>
                            <button type="submit" class="px-6 py-2.5 bg-amber-500 text-white rounded-xl text-sm font-bold hover:bg-amber-600 shadow-lg shadow-amber-200 transition">Update Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- LOGIC MODAL CREATE ---
        const createModal = document.getElementById('userModal');
        const createBackdrop = document.getElementById('modalBackdrop');
        const createPanel = document.getElementById('modalPanel');

        function openCreateModal() {
            createModal.classList.remove('hidden');
            setTimeout(() => {
                createBackdrop.classList.remove('opacity-0');
                createPanel.classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
                createPanel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
            }, 10);
        }

        function closeCreateModal() {
            createBackdrop.classList.add('opacity-0');
            createPanel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
            createPanel.classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
            setTimeout(() => {
                createModal.classList.add('hidden');
            }, 300);
        }

        // --- LOGIC MODAL EDIT ---
        const editModal = document.getElementById('editUserModal');
        const editBackdrop = document.getElementById('editModalBackdrop');
        const editPanel = document.getElementById('editModalPanel');

        function openEditModal(button) {
            // Ambil data JSON dari tombol
            const user = JSON.parse(button.getAttribute('data-user'));

            // Isi Form dengan data
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_nipp').value = user.nipp || '';
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_phone').value = user.phone || '';
            document.getElementById('edit_unit').value = user.unit;
            document.getElementById('edit_role').value = user.role;

            // Set Action URL Update
            let form = document.getElementById('editForm');
            let actionUrl = "{{ route('admin.user.update', ':id') }}";
            form.action = actionUrl.replace(':id', user.id);

            // Tampilkan Modal
            editModal.classList.remove('hidden');
            setTimeout(() => {
                editBackdrop.classList.remove('opacity-0');
                editPanel.classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
                editPanel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
            }, 10);
        }

        function closeEditModal() {
            editBackdrop.classList.add('opacity-0');
            editPanel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
            editPanel.classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
            setTimeout(() => {
                editModal.classList.add('hidden');
            }, 300);
        }

        // --- ALERT NOTIFIKASI ---
        var successMsg = JSON.parse('{!! json_encode(session("success")) !!}');
        var errorMsg   = JSON.parse('{!! json_encode(session("error")) !!}');

        if (successMsg) Swal.fire({ icon: 'success', title: 'Berhasil!', text: successMsg, timer: 2000, showConfirmButton: false });
        if (errorMsg) Swal.fire({ icon: 'error', title: 'Gagal!', text: errorMsg });

        // --- KONFIRMASI HAPUS ---
        function confirmDelete(formId) {
            Swal.fire({
                title: 'Hapus Pengguna?',
                text: "Data tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) document.getElementById(formId).submit();
            })
        }
    </script>
</body>
</html>