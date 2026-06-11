<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Mata Pelajaran - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans flex">

    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed">
        <div>
            <div class="flex items-center space-x-3 mb-8 px-2 text-white"><span class="text-xl font-bold">E-Learning</span></div>
            <nav class="space-y-2">
                <a href="/admin/dashboard" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Dashboard</span></a>
                <a href="/admin/users" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Kelola Pengguna</span></a>
                <a href="/admin/kelas" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Kelola Kelas</span></a>
                <a href="/admin/mapel" class="flex items-center space-x-3 px-4 py-3 bg-indigo-600 text-white rounded-lg"><span>Mata Pelajaran</span></a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Mata Pelajaran & Pengampu (`tabel mata_pelajaran`)</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
                <h3 class="font-bold text-slate-700 mb-4">Tambah Mata Pelajaran</h3>
                <form action="/admin/mapel" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Nama Mata Pelajaran</label>
                        <input type="text" name="nama_mapel" placeholder="Contoh: Matematika Diskrit" class="w-full border p-2 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Pilih Guru Pengampu</label>
                        <select name="guru_id" class="w-full border p-2 rounded-lg bg-white" required>
                            <option value="2">Budi Utomo, S.Pd (Dummy)</option>
                        </select>
                    </div>
                    <button class="bg-indigo-600 text-white w-full py-2 rounded-lg font-semibold shadow-md hover:bg-indigo-700 transition">Hubungkan Data</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-slate-700 mb-4">Relasi Kurikulum Aktif</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold text-sm">
                            <th class="p-3">Nama Mapel</th><th class="p-3">Guru Pengampu</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700">
                        <tr class="border-b border-slate-100"><td class="p-3 font-medium">Pemrograman Web (PHP)</td><td class="p-3 text-slate-600">Budi Utomo, S.Pd</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>