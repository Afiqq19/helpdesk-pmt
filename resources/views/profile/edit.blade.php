<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Helpdesk PMT</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
    </style>
</head>
<body class="bg-gray-100 font-sans pb-10">

    {{-- LOGIKA PENENTUAN LINK DASHBOARD BERDASARKAN ROLE --}}
    @php
        $role = strtolower(Auth::user()->role);
        
        // 1. Tentukan Link Dashboard
        if ($role == 'admin') $dashLink = route('admin.dashboard');
        elseif ($role == 'manager') $dashLink = route('manager.dashboard');
        elseif ($role == 'supervisor') $dashLink = route('supervisor.dashboard');
        elseif ($role == 'technician') $dashLink = route('technician.dashboard');
        else $dashLink = route('user.dashboard'); // Default User

        // 2. Tentukan Label Role (Agar tulisan di header sesuai)
        if ($role == 'admin') $roleLabel = 'Administrator';
        elseif ($role == 'manager') $roleLabel = 'Manager Operasional';
        elseif ($role == 'supervisor') $roleLabel = 'Supervisor Lapangan';
        elseif ($role == 'technician') $roleLabel = 'Field Technician';
        else $roleLabel = 'User Pelapor';
    @endphp

    <nav class="bg-gradient-to-r from-blue-900 to-blue-800 text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            
            <div class="flex items-center space-x-3 select-none"> 
                <div class="bg-white p-1.5 rounded-lg shadow-sm">
                    <img src="{{ asset('images/pelindo_logo.png') }}" class="h-8 w-auto" alt="Logo">
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight">HELPDESK PMT</h1>
                    {{-- TAMPILKAN ROLE SECARA DINAMIS --}}
                    <p class="text-[10px] text-blue-200 uppercase tracking-widest">{{ $roleLabel }}</p>
                </div>
            </div>

            {{-- TOMBOL KEMBALI (LINK SUDAH DINAMIS) --}}
            <a href="{{ $dashLink }}" class="text-sm bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg transition border border-white/20">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto p-6">
        
        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>
        @endif

        <div class="flex items-center gap-3 mb-6">
            <div class="bg-blue-600 w-1 h-8 rounded-full"></div>
            <h2 class="text-2xl font-bold text-gray-800">Pengaturan Profil</h2>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-1">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 text-center">
                        <div class="relative w-32 h-32 mx-auto mb-4 group">
                            
                            <img id="avatarPreview" 
                                 src="{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}" 
                                 class="{{ $user->avatar ? '' : 'hidden' }} w-32 h-32 rounded-full object-cover object-center border-4 border-blue-50 shadow-md">

                            <div id="avatarPlaceholder" class="{{ $user->avatar ? 'hidden' : '' }} w-32 h-32 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-4xl font-bold border-4 border-blue-50">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            
                            <label for="avatarInput" class="absolute inset-0 bg-black/50 rounded-full flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition cursor-pointer">
                                <div class="text-center">
                                    <i class="fas fa-camera text-2xl mb-1 block"></i>
                                    <span class="text-xs font-semibold">Ganti Foto</span>
                                </div>
                            </label>
                            <input type="file" id="avatarInput" name="avatar" class="hidden" accept="image/*" onchange="previewImage(event)">
                        </div>

                        <h3 class="font-bold text-lg text-gray-800">{{ $user->name }}</h3>
                        {{-- TAMPILKAN ROLE DI KARTU PROFIL JUGA --}}
                        <p class="text-sm text-gray-500 mb-3">{{ $roleLabel }}</p>
                        
                        <div class="flex justify-center gap-2">
                            <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-bold">● Aktif</span>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                        <h4 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2 flex items-center gap-2">
                            <i class="fas fa-user-edit text-blue-500"></i> Biodata Diri
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-3 top-3 text-gray-400"></i>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm bg-gray-50">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">NIPP <span class="text-red-500 text-[10px]">(Hubungi Admin untuk ubah)</span></label>
                                <div class="relative">
                                    <i class="fas fa-id-card absolute left-3 top-3 text-gray-400"></i>
                                    <input type="text" value="{{ $user->nipp }}" class="w-full pl-10 pr-4 py-2 border rounded-lg text-sm bg-gray-200 text-gray-500 cursor-not-allowed" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Email Dinas <span class="text-red-500 text-[10px]">(Readonly)</span></label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i>
                                    <input type="email" value="{{ $user->email }}" class="w-full pl-10 pr-4 py-2 border rounded-lg text-sm bg-gray-200 text-gray-500 cursor-not-allowed" readonly>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp</label>
                                <div class="relative">
                                    <i class="fab fa-whatsapp absolute left-3 top-3 text-gray-400"></i>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0812..." class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm bg-gray-50">
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Unit Kerja / Lokasi Standby</label>
                                <div class="relative">
                                    <i class="fas fa-building absolute left-3 top-3 text-gray-400"></i>
                                    <input type="text" name="unit" value="{{ old('unit', $user->unit) }}" placeholder="Contoh: Divisi IT - Gedung Pusat" class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm bg-gray-50">
                                </div>
                            </div>
                        </div>

                        <h4 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2 flex items-center gap-2 mt-8">
                            <i class="fas fa-lock text-red-500"></i> Keamanan (Ganti Password)
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Password Baru</label>
                                <input type="password" name="password" placeholder="Kosongkan jika tidak diganti" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-200 focus:outline-none text-sm bg-gray-50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-200 focus:outline-none text-sm bg-gray-50">
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transform hover:-translate-y-0.5 transition flex items-center gap-2 ml-auto">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // FUNGSI PREVIEW GAMBAR
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('avatarPreview');
                const placeholder = document.getElementById('avatarPlaceholder');
                
                // Masukkan hasil gambar ke src
                output.src = reader.result;
                
                // Tampilkan IMG, Sembunyikan DIV Placeholder
                output.classList.remove('hidden'); 
                if(placeholder) {
                    placeholder.classList.add('hidden');
                }
            };
            // Baca file yang dipilih
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>

</body>
</html>