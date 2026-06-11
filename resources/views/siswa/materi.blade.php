<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Materi Pelajaran - Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans flex">

    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed">
        <div>
            <div class="flex items-center space-x-3 mb-8 px-2 text-white"><span class="text-xl font-bold">E-Learning</span></div>
            <nav class="space-y-2">
                <a href="/siswa/dashboard" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Beranda</span></a>
                <a href="/siswa/materi" class="flex items-center space-x-3 px-4 py-3 bg-violet-600 text-white rounded-lg"><span>Materi Pelajaran</span></a>
                <a href="/siswa/tugas" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Tugas Kelas</span></a>
                <a href="/siswa/nilai" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-slate-400"><span>Lihat Nilai</span></a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Materi Pembelajaran Tersedia (`tabel materi`)</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <span class="text-xs font-bold text-violet-600 bg-violet-50 px-2 py-1 rounded">Pemrograman Web</span>
                <h3 class="text-lg font-bold text-slate-800 mt-2">Pengenalan Arsitektur MVC di PHP</h3>
                <p class="text-slate-600 text-sm mt-2 line-clamp-3">Model-View-Controller atau MVC adalah pola arsitektur perangkat lunak yang memisahkan aplikasi menjadi tiga komponen logika utama...</p>
                <div class="border-t border-slate-100 mt-4 pt-3 flex justify-between items-center text-xs text-slate-400">
                    <span>Oleh: Budi Utomo, S.Pd</span>
                    <button class="text-violet-600 font-semibold hover:underline">Baca Selengkapnya &rarr;</button>
                </div>
            </div>
        </div>
    </main>
</body>
</html>