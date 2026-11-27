@extends('layouts.app')

@section('title', 'Profil Pegawai - Helpdesk PMT')
@section('page_title', 'Profil & Pengaturan Akun')
@section('page_subtitle', 'Kelola informasi pribadi, foto profil, dan kata sandi Anda')

@section('content')
<div class="max-w-5xl mx-auto">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- LEFT COLUMN: AVATAR & QUICK STATS -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm text-center">
                    
                    <div class="relative w-32 h-32 mx-auto mb-4 group">
                        <img id="avatarPreview" 
                             src="{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}" 
                             class="{{ $user->avatar ? '' : 'hidden' }} w-32 h-32 rounded-3xl object-cover object-center border-4 border-slate-100 shadow-md">

                        <div id="avatarPlaceholder" class="{{ $user->avatar ? 'hidden' : '' }} w-32 h-32 rounded-3xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white text-3xl font-extrabold border-4 border-slate-100 shadow-md">
                            {{ substr($user->name, 0, 2) }}
                        </div>
                        
                        <label for="avatarInput" class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs rounded-3xl flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer">
                            <div class="text-center">
                                <i class="fas fa-camera text-xl mb-1 block"></i>
                                <span class="text-[10px] font-bold uppercase tracking-wider">Ubah Foto</span>
                            </div>
                        </label>
                        <input type="file" id="avatarInput" name="avatar" class="hidden" accept="image/*" onchange="previewImage(event)">
                    </div>

                    <h3 class="font-extrabold text-base text-slate-900 leading-tight">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $user->email }}</p>

                    <div class="mt-4 flex flex-wrap justify-center gap-1.5">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                            <i class="fas fa-id-badge text-[9px]"></i>
                            {{ strtoupper($user->role) }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            AKUN AKTIF
                        </span>
                    </div>

                    <div class="mt-6 pt-5 border-t border-slate-100 text-left space-y-2.5 text-xs text-slate-600">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 font-medium">Nomor Induk Pegawai</span>
                            <span class="font-mono font-bold text-slate-800">{{ $user->nipp ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 font-medium">Unit Penugasan</span>
                            <span class="font-bold text-slate-800">{{ $user->unit ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- SECURITY HINT CARD -->
                <div class="bg-gradient-to-br from-blue-900 to-slate-900 text-white p-5 rounded-3xl shadow-md border border-slate-800">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-sky-400 flex-shrink-0">
                            <i class="fas fa-shield-halved text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-sky-300">Keamanan Data</h4>
                            <p class="text-[11px] text-slate-300 mt-1 leading-relaxed">
                                Pastikan password Anda kuat dan rutin diperbarui. Jika perlu perubahan NIPP atau email, hubungi Administrator IT.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: FORM BIODATA & PASSWORD -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- BIODATA CARD -->
                <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                            <i class="fas fa-user-pen"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Informasi Pribadi Pegawai</h4>
                            <p class="text-[11px] text-slate-400">Data profil yang digunakan dalam notifikasi dan pelaporan</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIPP (Nomor Induk Pegawai)</label>
                            <input type="text" value="{{ $user->nipp }}" readonly class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-medium text-slate-500 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email Dinas</label>
                            <input type="email" value="{{ $user->email }}" readonly class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-medium text-slate-500 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor WhatsApp / HP</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Unit Kerja / Divisi Standby</label>
                            <input type="text" name="unit" value="{{ old('unit', $user->unit) }}" placeholder="Contoh: IT Support - Gedung Utama" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>
                </div>

                <!-- PASSWORD CARD -->
                <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Ubah Kata Sandi (Opsional)</h4>
                            <p class="text-[11px] text-slate-400">Kosongkan bagian ini bila Anda tidak ingin mengganti password</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password Baru</label>
                            <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none">
                        </div>
                    </div>
                </div>

                <!-- ACTION BUTTON -->
                <div class="flex justify-end">
                    <button type="submit" class="px-7 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold shadow-lg shadow-blue-500/30 hover:shadow-xl transition transform active:scale-95 flex items-center gap-2">
                        <i class="fas fa-check text-xs"></i>
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </div>

            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('avatarPreview');
            const placeholder = document.getElementById('avatarPlaceholder');
            preview.src = reader.result;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        }
        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endpush
