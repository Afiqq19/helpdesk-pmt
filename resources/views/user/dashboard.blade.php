<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Helpdesk</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        
        /* Animasi Dropdown */
        .dropdown-menu { transition: all 0.2s ease-in-out; transform-origin: top right; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/pelindo_logo.png') }}" class="h-8" alt="Logo">
                <div class="h-6 w-px bg-slate-300 hidden sm:block"></div>
                <h1 class="font-bold text-slate-700 tracking-tight text-sm sm:text-base">HELPDESK SYSTEM</h1>
            </div>

            <div class="relative">
                <button id="profileMenuBtn" class="flex items-center gap-3 hover:bg-slate-50 p-1.5 pr-3 rounded-full transition border border-transparent hover:border-slate-200 focus:outline-none">
                    
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-700">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-500 uppercase tracking-wider">{{ Auth::user()->unit ?? 'User' }}</p>
                    </div>

                    <div class="h-9 w-9 rounded-full bg-gradient-to-tr from-blue-600 to-blue-400 flex items-center justify-center text-white font-bold text-sm shadow-md">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="h-full w-full rounded-full object-cover">
                        @else
                            {{ substr(Auth::user()->name, 0, 2) }}
                        @endif
                    </div>
                    
                    <i class="fas fa-chevron-down text-xs text-slate-400 hidden sm:block"></i>
                </button>

                <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50 dropdown-menu">
                    
                    <div class="px-4 py-2 border-b border-slate-100 sm:hidden">
                        <p class="text-sm font-bold text-slate-700">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ Auth::user()->nipp }}</p>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition flex items-center gap-2">
                        <i class="fas fa-user-circle text-lg w-6"></i> Profil Saya
                    </a>

                    <div class="border-t border-slate-100 my-1"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-2">
                            <i class="fas fa-sign-out-alt text-lg w-6"></i> Keluar Aplikasi
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-6 space-y-6">

        <div class="flex flex-col md:flex-row gap-6 justify-between items-start md:items-end">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Halo, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h2>
                <p class="text-slate-500 text-sm mt-1">Laporkan kendala IT/Teknis di sini. Tim kami siap membantu.</p>
            </div>
            <button onclick="document.getElementById('ticketModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg shadow-blue-200 font-bold flex items-center gap-2 transition transform hover:-translate-y-1">
                <i class="fas fa-plus-circle"></i> Buat Laporan Baru
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 text-center">
                <p class="text-xs text-slate-400 uppercase font-bold">Total Laporan</p>
                <p class="text-2xl font-bold text-slate-700">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 text-center border-b-4 border-yellow-400">
                <p class="text-xs text-slate-400 uppercase font-bold">Menunggu / Proses</p>
                <p class="text-2xl font-bold text-yellow-600">{{ $stats['open'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 text-center border-b-4 border-green-500">
                <p class="text-xs text-slate-400 uppercase font-bold">Selesai</p>
                <p class="text-2xl font-bold text-green-600">{{ $stats['completed'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-700">Riwayat Tiket Saya</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="bg-white text-slate-500 font-bold uppercase text-xs border-b">
                        <tr>
                            <th class="p-4">Kode & Tanggal</th>
                            <th class="p-4">Kendala</th>
                            <th class="p-4">Lokasi</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Foto</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($tickets as $ticket)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4">
                                <span class="block font-mono font-bold text-blue-600">{{ $ticket->ticket_code }}</span>
                                <span class="text-xs text-slate-400">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-800">{{ $ticket->title }}</p>
                                <p class="text-xs text-slate-500 truncate max-w-[200px]">{{ $ticket->description }}</p>
                            </td>
                            <td class="p-4">{{ $ticket->location }}</td>
                            <td class="p-4 text-center">
                                @php
                                    $statusColor = [
                                        'pending'          => 'bg-orange-100 text-orange-600 border-orange-200',
                                        'open'             => 'bg-gray-100 text-gray-600 border-gray-200',
                                        'in_progress'      => 'bg-blue-100 text-blue-600 border-blue-200',
                                        'waiting_approval' => 'bg-yellow-100 text-yellow-600 border-yellow-200',
                                        'approval'         => 'bg-green-100 text-green-600 border-green-200',
                                        'rejected'         => 'bg-red-100 text-red-600 border-red-200',
                                    ];
                                    $statusLabel = [
                                        'pending'          => 'Menunggu Validasi',
                                        'open'             => 'Menunggu Teknisi',
                                        'in_progress'      => 'Sedang Dikerjakan',
                                        'waiting_approval' => 'Menunggu Approval',
                                        'approval'         => 'Selesai (Approved)',
                                        'rejected'         => 'Ditolak/Revisi',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusColor[$ticket->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $statusLabel[$ticket->status] ?? 'Unknown' }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                @if($ticket->image_before)
                                    <a href="{{ asset('storage/' . $ticket->image_before) }}" target="_blank" class="text-blue-500 hover:underline text-xs">
                                        <i class="fas fa-image"></i> Lihat
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-clipboard-list text-4xl mb-2 text-slate-200"></i>
                                    <p>Belum ada laporan yang dibuat.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">
                {{ $tickets->links() }}
            </div>
        </div>
    </div>

    <div id="ticketModal" class="fixed inset-0 bg-black/60 hidden z-50 flex justify-center items-center backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="font-bold text-slate-800">Buat Laporan Baru</h3>
                <button onclick="document.getElementById('ticketModal').classList.add('hidden')" class="text-slate-400 hover:text-red-500 text-2xl">&times;</button>
            </div>
            
            <form action="{{ route('user.ticket.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Judul Kendala</label>
                    <input type="text" name="title" placeholder="Contoh: AC Ruang Server Mati / Internet Lantai 2 Putus" required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Area / Gedung</label>
                        <select name="location_main" required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                            <option value="">Pilih Area...</option>
                            <option value="Gedung MO">Gedung MO</option>
                            <option value="Gedung ROS">Gedung ROS</option>
                            <option value="PREGATE">PREGATE</option>
                            <option value="MAINGATE">MAINGATE</option>
                            <option value="Area Dermaga">Area Dermaga</option>
                            <option value="Ruang Server">Ruang Server</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Detail Ruangan / Titik</label>
                        <input type="text" name="location_detail" placeholder="Cth: R. Rapat, Meja No. 5" required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi Masalah</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan detail masalahnya..." required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Foto Bukti (Wajib)</label>
                    <input type="file" name="image_before" accept="image/*" required class="w-full border border-slate-300 rounded-lg p-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG. Maks 2MB.</p>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-100 mt-2">
                    <button type="button" onclick="document.getElementById('ticketModal').classList.add('hidden')" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg text-sm font-bold hover:bg-slate-200">Batal</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 shadow-lg">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 1. Script SweetAlert untuk Notifikasi Sukses
        var successMsg = JSON.parse('{!! json_encode(session("success")) !!}');
        if (successMsg) {
            Swal.fire({
                icon: 'success',
                title: 'Terkirim!',
                text: successMsg,
                confirmButtonColor: '#2563eb'
            });
        }

        // 2. Script Dropdown Profil Navbar
        const profileBtn = document.getElementById('profileMenuBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        if(profileBtn && profileDropdown) {
            // Toggle klik tombol
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation(); // Mencegah event bubbling
                profileDropdown.classList.toggle('hidden');
            });

            // Tutup dropdown jika klik di luar
            document.addEventListener('click', (e) => {
                if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                    profileDropdown.classList.add('hidden');
                }
            });
        }
    </script>

</body>
</html>