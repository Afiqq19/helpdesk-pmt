<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan | PMT Helpdesk</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style> .modal-open { overflow: hidden; } </style>
</head>
<body class="bg-gray-100 pb-10">
    <nav class="bg-blue-900 text-white p-4 shadow-lg mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/pelindo_logo.png') }}" class="h-8 bg-white p-1 rounded">
                <span class="font-bold tracking-wider text-lg">PMT HELPDESK</span>
            </div>
            <a href="{{ route('user.dashboard') }}" class="text-sm bg-blue-800 hover:bg-blue-700 px-4 py-2 rounded-lg transition font-semibold">← Kembali</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 max-w-4xl">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-200">
            <div class="bg-gray-50 p-6 border-b flex justify-between items-center">
                <div>
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Kode Tiket</span>
                    <h1 class="text-2xl font-mono font-bold text-blue-600">{{ $ticket->ticket_code }}</h1>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 rounded-full text-xs font-bold uppercase 
                        {{ $ticket->status == 'open' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $ticket->status == 'in_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $ticket->status == 'completed' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $ticket->status == 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ str_replace('_', ' ', $ticket->status) }}
                    </span>
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="text-sm font-bold text-gray-400 uppercase mb-2">Informasi Masalah</h3>
                        <p class="text-xl font-bold text-gray-800 mb-1">{{ $ticket->title }}</p>
                        <p class="text-gray-600 flex items-center gap-2">
                            <span class="bg-gray-200 p-1 rounded text-xs">📍</span> {{ $ticket->location }}
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-400 uppercase mb-2">Waktu Lapor</h3>
                        <p class="text-gray-700 font-medium">{{ $ticket->created_at->format('d M Y - H:i') }} WIB</p>
                    </div>
                </div>

                <div class="mb-8">
                    <h3 class="text-sm font-bold text-gray-400 uppercase mb-2">Deskripsi Kerusakan</h3>
                    <div class="bg-gray-50 p-4 rounded-xl text-gray-700 italic border-l-4 border-blue-900 shadow-sm">
                        "{{ $ticket->description }}"
                    </div>
                </div>

                @php
                    // Kita siapkan URL-nya di sini agar HTML di bawah tidak berantakan
                    $imgBefore = asset('storage/' . $ticket->image_before);
                    $imgAfter = $ticket->image_after ? asset('storage/' . $ticket->image_after) : null;
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm font-bold text-gray-400 uppercase mb-3 text-center">Foto Sebelum (Before)</h3>
                        <div class="group relative rounded-2xl overflow-hidden shadow-md border-2 border-gray-100 cursor-pointer hover:border-blue-400 transition-all" 
                             onclick="openModal('{{ $imgBefore }}')">
                            <img src="{{ $imgBefore }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500" alt="Before">
                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                <span class="text-white font-bold text-sm bg-black/50 px-4 py-2 rounded-full">Klik untuk Memperbesar</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-gray-400 uppercase mb-3 text-center">Foto Sesudah (After)</h3>
                        <div class="group relative rounded-2xl overflow-hidden shadow-md border-2 border-gray-100 bg-gray-50 flex items-center justify-center h-64 cursor-pointer hover:border-blue-400 transition-all"
                             @if($imgAfter) onclick="openModal('{{ $imgAfter }}')" @endif>
                            
                            @if($imgAfter)
                                <img src="{{ $imgAfter }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500" alt="After">
                                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                    <span class="text-white font-bold text-sm bg-black/50 px-4 py-2 rounded-full">Klik untuk Memperbesar</span>
                                </div>
                            @else
                                <div class="text-center p-6 text-gray-400">
                                    <p class="text-sm italic">Belum ada foto perbaikan.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if($ticket->supervisor_note)
                <div class="mt-8 p-6 bg-orange-50 rounded-2xl border border-orange-100 shadow-sm">
                    <h3 class="text-orange-800 font-bold mb-2 flex items-center gap-2">
                        <span class="text-xl">📝</span> Catatan Supervisor:
                    </h3>
                    <p class="text-orange-700 text-sm leading-relaxed">{{ $ticket->supervisor_note }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div id="imageModal" class="fixed inset-0 bg-black/95 hidden z-[99] flex items-center justify-center p-4 backdrop-blur-sm shadow-2xl transition-all duration-300" onclick="closeModal()">
        <button class="absolute top-5 right-8 text-white text-5xl font-light hover:text-gray-300 transition">&times;</button>
        <img id="modalImage" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl transition-all duration-300 scale-95" src="">
    </div>

    <script>
        function openModal(src) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImage');
            document.body.classList.add('modal-open');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            img.src = src;
            setTimeout(() => { 
                img.classList.remove('scale-95', 'opacity-0'); 
                img.classList.add('scale-100', 'opacity-100'); 
            }, 10);
        }

        function closeModal() {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImage');
            img.classList.add('scale-95', 'opacity-0');
            setTimeout(() => { 
                modal.classList.add('hidden'); 
                modal.classList.remove('flex');
                document.body.classList.remove('modal-open');
            }, 200);
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") closeModal();
        });
    </script>
</body>
</html>