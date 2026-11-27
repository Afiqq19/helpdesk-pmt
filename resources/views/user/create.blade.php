<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Laporan | PMT Helpdesk</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold text-blue-900 mb-6">Lapor Kerusakan Baru</h2>
        
        <form action="{{ route('user.ticket.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block font-bold mb-1">Nama Kerusakan / Judul</label>
                <input type="text" name="title" class="w-full border p-2 rounded-lg" placeholder="Contoh: Lampu Dermaga Padam" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-1">Lokasi</label>
                <input type="text" name="location" class="w-full border p-2 rounded-lg" placeholder="Contoh: Gudang B / Area Parkir" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-1">Deskripsi Detail</label>
                <textarea name="description" class="w-full border p-2 rounded-lg" rows="3" required></textarea>
            </div>

            <div class="mb-6">
                <label class="block font-bold mb-1">Foto Kerusakan (Before)</label>
                <input type="file" name="image_before" class="w-full" required>
            </div>

            <button type="submit" class="w-full bg-orange-500 text-white font-bold py-3 rounded-lg hover:bg-orange-600">
                KIRIM LAPORAN
            </button>
        </form>
    </div>
</body>
</html>