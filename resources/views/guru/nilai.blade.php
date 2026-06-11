<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Input Nilai - Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans flex">

    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed">
        <div>
            <div class="flex items-center space-x-3 mb-8 px-2 text-white"><span class="text-xl font-bold">E-Learning</span></div>
            <nav class="space-y-2">
                <a href="/guru/dashboard" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Dashboard</span></a>
                <a href="/guru/materi/create" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Tambah Materi</span></a>
                <a href="/guru/tugas" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Kelola Tugas</span></a>
                <a href="/guru/nilai" class="flex items-center space-x-3 px-4 py-3 bg-teal-600 text-white rounded-lg"><span>Input Nilai</span></a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Entry Skor Penilaian Siswa (`tabel nilai`)</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
                <h3 class="font-bold text-slate-700 mb-4">Input Skor Siswa</h3>
                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Pilih Penugasan</label>
                        <select name="tugas_id" class="w-full border p-2 rounded-lg bg-white text-sm">
                            <option value="1">Tugas Dasar Framework MVC</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Nama Siswa</label>
                        <select name="siswa_id" class="w-full border p-2 rounded-lg bg-white text-sm">
                            <option value="3">Siswa Pratama (Dummy)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Skor Angka (0-100)</label>
                        <input type="number" name="skor" min="0" max="100" placeholder="Contoh: 95" class="w-full border p-2 rounded-lg text-sm" required>
                    </div>
                    <button class="bg-teal-600 text-white w-full py-2 rounded-lg font-semibold shadow-md hover:bg-teal-700 transition text-sm">Simpan Nilai</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-slate-700 mb-4">Rekap Skor Siswa Selesai Diperiksa</h3>
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold">
                            <th class="p-3">Siswa</th><th class="p-3">Nama Tugas</th><th class="p-3 text-center">Skor Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700">
                        <tr class="border-b border-slate-100">
                            <td class="p-3 font-medium">Siswa Pratama</td>
                            <td class="p-3 text-slate-600">Tugas Dasar Framework MVC</td>
                            <td class="p-3 text-center font-bold text-emerald-600">95</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>