<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Tugas Kelas - Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans flex">

    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed">
        <div>
            <div class="flex items-center space-x-3 mb-8 px-2 text-white"><span class="text-xl font-bold">E-Learning</span></div>
            <nav class="space-y-2">
                <a href="/siswa/dashboard" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Beranda</span></a>
                <a href="/siswa/materi" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Materi Pelajaran</span></a>
                <a href="/siswa/tugas" class="flex items-center space-x-3 px-4 py-3 bg-violet-600 text-white rounded-lg"><span>Tugas Kelas</span></a>
                <a href="/siswa/nilai" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Lihat Nilai</span></a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Daftar Penugasan Kelas (`tabel tugas`)</h1>
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold">
                            <th class="p-3">Mata Pelajaran</th>
                            <th class="p-3">Nama Tugas</th>
                            <th class="p-3">Batas Pengumpulan (Deadline)</th>
                            <th class="p-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700">
                        <tr class="border-b border-slate-100 hover:bg-slate-50">
                            <td class="p-3 text-slate-500">Pemrograman Web (PHP)</td>
                            <td class="p-3 font-medium text-slate-800">Tugas Dasar Framework MVC</td>
                            <td class="p-3 text-rose-600 font-medium">18 Juni 2026 - 23:59 WIB</td>
                            <td class="p-3 text-center">
                                <span class="bg-amber-100 text-amber-800 font-semibold px-2.5 py-1 rounded text-xs">Belum Dikumpul</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>