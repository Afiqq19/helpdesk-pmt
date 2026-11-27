@extends('layouts.app')

@section('title', 'Manajemen Pengguna - Admin')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola data pegawai, unit kerja, dan hak akses operasional')

@section('content')
<!-- HEADER ACTION & KPI CARDS -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <p class="text-xs text-slate-500 font-medium">Total Akun Terdaftar: <strong class="text-slate-800">{{ $totalUsers }} Pegawai</strong></p>
    </div>
    <button onclick="openCreateModal()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold shadow-lg shadow-blue-500/20 hover:shadow-xl hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-2 transform active:scale-95">
        <i class="fas fa-user-plus text-xs"></i>
        <span>Tambah Pengguna Baru</span>
    </button>
</div>

<!-- STAT CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition">
        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl border border-blue-100 flex-shrink-0">
            <i class="fas fa-users"></i>
        </div>
        <div class="overflow-hidden">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Semua Pengguna</p>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-0.5">{{ $totalUsers }}</h3>
            <span class="text-[10px] text-blue-600 font-semibold bg-blue-50 px-1.5 py-0.5 rounded">Akun Aktif</span>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition">
        <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-2xl border border-orange-100 flex-shrink-0">
            <i class="fas fa-screwdriver-wrench"></i>
        </div>
        <div class="overflow-hidden">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Teknisi Lapangan</p>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-0.5">{{ $technicians }}</h3>
            <span class="text-[10px] text-orange-600 font-semibold bg-orange-50 px-1.5 py-0.5 rounded">Spesialis Fisik/IT</span>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 hover:shadow-md transition">
        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl border border-indigo-100 flex-shrink-0">
            <i class="fas fa-user-tie"></i>
        </div>
        <div class="overflow-hidden">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Staff & Manajerial</p>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-0.5">{{ max(0, $totalUsers - $technicians) }}</h3>
            <span class="text-[10px] text-indigo-600 font-semibold bg-indigo-50 px-1.5 py-0.5 rounded">Pelapor & Supervisor</span>
        </div>
    </div>
</div>

<!-- USER TABLE CONTAINER -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    
    <!-- SEARCH & FILTER BAR -->
    <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-3">
        <form action="{{ route('admin.dashboard') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <div class="relative w-full sm:w-52">
                <i class="fas fa-filter absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <select name="role" onchange="this.form.submit()" class="w-full pl-9 pr-8 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none shadow-sm cursor-pointer">
                    <option value="">Semua Peran (Role)</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="supervisor" {{ request('role') == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                    <option value="technician" {{ request('role') == 'technician' ? 'selected' : '' }}>Teknisi</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User (Pelapor)</option>
                </select>
            </div>
            @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
        </form>

        <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full md:w-80 relative">
            @if(request('role'))
                <input type="hidden" name="role" value="{{ request('role') }}">
            @endif
            <i class="fas fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, NIPP..." class="w-full pl-9 pr-8 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none shadow-sm transition">
            @if(request('search'))
                <a href="{{ route('admin.dashboard', request('role') ? ['role' => request('role')] : []) }}" class="absolute right-3 top-2.5 text-xs text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5">Identitas Pegawai</th>
                    <th class="px-5 py-3.5">Peran & Hak Akses</th>
                    <th class="px-5 py-3.5">Unit Kerja & Kontak</th>
                    <th class="px-5 py-3.5 text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($users as $u)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-slate-100 to-slate-200 border border-slate-200 flex items-center justify-center font-bold text-slate-600 shadow-sm flex-shrink-0">
                                @if($u->avatar && Storage::disk('public')->exists($u->avatar))
                                    <img src="{{ asset('storage/' . $u->avatar) }}" class="w-full h-full object-cover rounded-xl">
                                @else
                                    {{ substr($u->name, 0, 2) }}
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 leading-snug">{{ $u->name }}</p>
                                <p class="text-slate-400 text-[11px]">{{ $u->email }}</p>
                                @if($u->nipp)
                                    <span class="inline-block mt-0.5 text-[10px] font-mono px-1.5 py-0.5 bg-slate-100 rounded text-slate-500 font-semibold border border-slate-200/60">
                                        NIPP: {{ $u->nipp }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>

                    <td class="px-5 py-3.5">
                        @php
                            $roleBadges = [
                                'admin' => ['label' => 'ADMIN', 'class' => 'bg-rose-50 text-rose-600 border-rose-200', 'icon' => 'fa-shield-halved'],
                                'manager' => ['label' => 'MANAGER', 'class' => 'bg-purple-50 text-purple-600 border-purple-200', 'icon' => 'fa-chart-pie'],
                                'supervisor' => ['label' => 'SUPERVISOR', 'class' => 'bg-amber-50 text-amber-600 border-amber-200', 'icon' => 'fa-user-check'],
                                'technician' => ['label' => 'TEKNISI', 'class' => 'bg-sky-50 text-sky-600 border-sky-200', 'icon' => 'fa-screwdriver-wrench'],
                                'user' => ['label' => 'USER', 'class' => 'bg-emerald-50 text-emerald-600 border-emerald-200', 'icon' => 'fa-user'],
                            ];
                            $badge = $roleBadges[strtolower($u->role)] ?? $roleBadges['user'];
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['class'] }}">
                            <i class="fas {{ $badge['icon'] }} text-[9px]"></i>
                            {{ $badge['label'] }}
                        </span>
                    </td>

                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-1.5 text-slate-700 font-semibold">
                            <i class="fas fa-building text-slate-400 text-xs"></i>
                            <span>{{ $u->unit ?? 'Belum Diatur' }}</span>
                        </div>
                        @if($u->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $u->phone) }}" target="_blank" class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100 transition">
                                <i class="fab fa-whatsapp text-xs"></i>
                                <span>{{ $u->phone }}</span>
                            </a>
                        @endif
                    </td>

                    <td class="px-5 py-3.5 text-center">
                        <div class="inline-flex items-center gap-1.5">
                            <button onclick="openEditModal(this)" data-user='@json($u)' class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white transition flex items-center justify-center border border-amber-200 shadow-sm" title="Edit Data User">
                                <i class="fas fa-pen text-xs"></i>
                            </button>

                            @if(Auth::id() !== $u->id)
                                <form id="delete-form-{{ $u->id }}" action="{{ route('admin.user.delete', $u->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDeleteUser('delete-form-{{ $u->id }}', '{{ $u->name }}')" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white transition flex items-center justify-center border border-rose-200 shadow-sm" title="Hapus User">
                                        <i class="fas fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-12 text-center text-slate-400">
                        <i class="fas fa-user-slash text-3xl mb-2 text-slate-300"></i>
                        <p class="font-medium text-xs">Tidak ada data pegawai yang sesuai kriteria pencarian.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $users->links() }}
    </div>
</div>

<!-- MODAL TAMBAH USER -->
<div id="userModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeCreateModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4">
        <div class="relative w-full max-w-xl bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all">
            
            <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-6 py-5 text-white flex justify-between items-center shadow-md">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white">
                        <i class="fas fa-user-plus text-base"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base leading-tight">Tambah Pegawai Baru</h3>
                        <p class="text-[11px] text-blue-100 opacity-90">Lengkapi profil akun Helpdesk PMT</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>

            <form action="{{ route('admin.user.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Nama lengkap pegawai" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIPP</label>
                        <input type="text" name="nipp" required placeholder="Nomor Induk Pegawai" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                        <input type="email" name="email" required placeholder="nama@pmt.co.id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor HP / WhatsApp</label>
                        <input type="number" name="phone" required placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Unit Kerja / Divisi</label>
                        <select name="unit" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="IT Support">IT Support</option>
                            <option value="Jaringan & Server">Jaringan & Server</option>
                            <option value="Operasional">Operasional</option>
                            <option value="Teknik">Teknik</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="HSSE">HSSE</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Peran Sistem (Role)</label>
                        <select name="role" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="user">User (Pelapor)</option>
                            <option value="technician">Teknisi Lapangan</option>
                            <option value="supervisor">Supervisor</option>
                            <option value="manager">Manager Eksekutif</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>

                <div class="bg-blue-50 p-3.5 rounded-xl border border-blue-100 flex items-start gap-2.5">
                    <i class="fas fa-shield text-blue-500 text-sm mt-0.5"></i>
                    <div class="text-[11px] text-blue-800">
                        <span class="font-bold">Password Default Akun Baru:</span>
                        <code class="ml-1 bg-white px-1.5 py-0.5 rounded border border-blue-200 font-mono font-bold text-blue-900">Pelindo123</code>
                        <p class="text-blue-600 mt-0.5">Pegawai dapat mengganti kata sandi kapan saja di menu Edit Profil.</p>
                        <input type="hidden" name="password" value="Pelindo123">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/30 transition">Simpan Pegawai</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT USER -->
<div id="editUserModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4">
        <div class="relative w-full max-w-xl bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all">
            
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-5 text-white flex justify-between items-center shadow-md">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white">
                        <i class="fas fa-user-pen text-base"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base leading-tight">Edit Data Pegawai</h3>
                        <p class="text-[11px] text-amber-100 opacity-90">Perbarui profil dan wewenang pengguna</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>

            <form id="editForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" id="edit_name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIPP</label>
                        <input type="text" name="nipp" id="edit_nipp" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                        <input type="email" name="email" id="edit_email" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor HP / WhatsApp</label>
                        <input type="number" name="phone" id="edit_phone" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Unit Kerja / Divisi</label>
                        <select name="unit" id="edit_unit" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                            <option value="IT Support">IT Support</option>
                            <option value="Jaringan & Server">Jaringan & Server</option>
                            <option value="Operasional">Operasional</option>
                            <option value="Teknik">Teknik</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="HSSE">HSSE</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Peran Sistem (Role)</label>
                        <select name="role" id="edit_role" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                            <option value="user">User (Pelapor)</option>
                            <option value="technician">Teknisi Lapangan</option>
                            <option value="supervisor">Supervisor</option>
                            <option value="manager">Manager Eksekutif</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>

                <div class="pt-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ganti Password (Kosongkan bila tidak diubah)</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                        <input type="text" name="password_new" placeholder="Masukkan password baru..." class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-md shadow-amber-500/30 transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('userModal').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('userModal').classList.add('hidden');
    }

    function openEditModal(button) {
        const user = JSON.parse(button.getAttribute('data-user'));
        document.getElementById('edit_name').value = user.name;
        document.getElementById('edit_nipp').value = user.nipp || '';
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_phone').value = user.phone || '';
        document.getElementById('edit_unit').value = user.unit || 'IT Support';
        document.getElementById('edit_role').value = user.role;

        let form = document.getElementById('editForm');
        let actionUrl = "{{ route('admin.user.update', ':id') }}";
        form.action = actionUrl.replace(':id', user.id);

        document.getElementById('editUserModal').classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('editUserModal').classList.add('hidden');
    }

    function confirmDeleteUser(formId, userName) {
        Swal.fire({
            title: 'Hapus Pegawai?',
            text: 'Akun "' + userName + '" akan dihapus permanen dari sistem.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#E11D48',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus Akun',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-3xl shadow-2xl border border-slate-100'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }
</script>
@endpush
