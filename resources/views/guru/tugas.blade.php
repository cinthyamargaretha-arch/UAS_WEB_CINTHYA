<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Kelola Penugasan - Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 font-sans flex">

    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed">
        <div>
            <div class="flex items-center space-x-3 mb-8 px-2 text-white"><span class="text-xl font-bold">E-Learning</span></div>
            <nav class="space-y-2">
                <a href="/guru/dashboard" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Dashboard</span></a>
                <a href="/guru/materi/create" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Tambah Materi</span></a>
                <a href="/guru/tugas" class="flex items-center space-x-3 px-4 py-3 bg-teal-600 text-white rounded-lg"><span>Kelola Tugas</span></a>
                <a href="/guru/nilai" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Input Nilai</span></a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Kelola Tugas Kelas (`tabel tugas`)</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
                <h3 class="font-bold text-slate-700 mb-4">Buat Tugas Baru</h3>
                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Judul / Deskripsi Tugas</label>
                        <input type="text" name="judul_tugas" placeholder="Contoh: Praktikum CRUD PHP" class="w-full border p-2 rounded-lg text-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Batas Waktu (Deadline)</label>
                        <input type="datetime-local" name="deadline" class="w-full border p-2 rounded-lg text-sm" required>
                    </div>
                    <button class="bg-teal-600 text-white w-full py-2 rounded-lg font-semibold shadow-md hover:bg-teal-700 transition text-sm">Rilis ke Siswa</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-slate-700 mb-4">Daftar Penugasan Aktif</h3>
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold">
                            <th class="p-3">Mata Pelajaran</th><th class="p-3">Judul Tugas</th><th class="p-3">Batas Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700">
                        <tr class="border-b border-slate-100">
                            <td class="p-3 text-slate-500">Pemrograman Web (PHP)</td>
                            <td class="p-3 font-medium">Tugas Dasar Framework MVC</td>
                            <td class="p-3 text-rose-600 font-medium">7 Hari Lagi</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>