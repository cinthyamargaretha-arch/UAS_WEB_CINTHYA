<!DOCTYPE html>
<html lang="en">
<head><title>Buat Materi</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 p-8">
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Buat Materi Baru (Tabel Materi)</h1>
        <form action="/guru/materi" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">Judul Materi</label>
                <input type="text" name="judul" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Isi Konten</label>
                <textarea name="konten" class="w-full border p-2 rounded h-32" required></textarea>
            </div>
            <button class="bg-green-600 text-white px-4 py-2 rounded font-semibold">Publish</button>
            <a href="/guru/dashboard" class="ml-2 text-gray-500">Batal</a>
        </form>
    </div>
</body>
</html>