<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Dashboard - E-Learning</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 font-sans flex">

    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed shadow-xl">
        <div>
            <div class="flex items-center space-x-3 mb-8 px-2">
                <div class="bg-violet-600 p-2 rounded-lg text-white">
                    <i class="fa-solid fa-graduation-cap text-lg"></i>
                </div>
                <span class="text-xl font-bold text-white tracking-wide">E-Learning</span>
            </div>
            
            <nav class="space-y-2">
                <a href="/siswa/dashboard" class="flex items-center space-x-3 px-4 py-3 bg-violet-600 text-white rounded-lg font-medium transition">
                    <i class="fa-solid fa-house w-5"></i>
                    <span>Beranda</span>
                </a>
                <a href="/siswa/materi" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid fa-book-open w-5"></i>
                    <span>Materi Pelajaran</span>
                </a>
                <a href="/siswa/tugas" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid fa-clock-rotate-left w-5"></i>
                    <span>Tugas Kelas</span>
                </a>
                <a href="/siswa/nilai" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid fa-award w-5"></i>
                    <span>Lihat Nilai</span>
                </a>
            </nav>
        </div>

        <div class="border-t border-slate-800 pt-4">
            <div class="flex items-center space-x-3 px-2 mb-4">
                <div class="w-9 h-9 rounded-full bg-violet-500 flex items-center justify-center text-white font-bold text-sm">SSW</div>
                <div>
                    <h4 class="text-sm font-semibold text-white">{{ auth()->user()->name }}</h4>
                    <span class="text-xs text-slate-500">Siswa Aktif</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf 
                <button class="w-full flex items-center space-x-3 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-medium transition text-sm shadow-md">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <header class="flex justify-between items-center mb-8 bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Ruang Belajar Siswa</h1>
                <p class="text-sm text-slate-500">Pantau perkembangan akademik dan selesaikan tugasmu tepat waktu.</p>
            </div>
            <div class="text-sm font-medium text-slate-600 bg-slate-100 px-4 py-2 rounded-full shadow-inner">
                <i class="fa-regular fa-calendar mr-2 text-violet-500"></i> {{ date('d M Y') }}
            </div>
        </header>

        <section class="bg-gradient-to-r from-violet-600 to-indigo-700 rounded-2xl p-6 text-white shadow-md mb-8 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <h2 class="text-2xl font-bold mb-2">Selamat Datang Kembali, {{ auth()->user()->name }}!</h2>
                <p class="text-violet-100 text-sm max-w-xl">"Pendidikan adalah tiket ke masa depan, hari esok dimiliki oleh orang-orang yang mempersiapkan dirinya sejak hari ini."</p>
            </div>
            <div class="bg-white/10 p-4 rounded-xl text-4xl text-violet-200">
                <i class="fa-solid fa-user-astronaut animate-bounce"></i>
            </div>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <span class="text-sm font-semibold text-slate-400 uppercase">Bahan Ajar</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-1">Materi Kuliah</h3>
                    <a href="/siswa/materi" class="text-xs text-violet-600 font-semibold hover:underline mt-2 block">Buka Materi &rarr;</a>
                </div>
                <div class="p-4 bg-violet-50 text-violet-600 rounded-2xl text-2xl">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <span class="text-sm font-semibold text-slate-400 uppercase">Lembar Kerja</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-1">Tugas Aktif</h3>
                    <a href="/siswa/tugas" class="text-xs text-violet-600 font-semibold hover:underline mt-2 block">Lihat Tugas &rarr;</a>
                </div>
                <div class="p-4 bg-amber-50 text-amber-600 rounded-2xl text-2xl">
                    <i class="fa-solid fa-list-check"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <span class="text-sm font-semibold text-slate-400 uppercase">Evaluasi</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-1">Capaian Nilai</h3>
                    <a href="/siswa/nilai" class="text-xs text-violet-600 font-semibold hover:underline mt-2 block">Buka Rapor &rarr;</a>
                </div>
                <div class="p-4 bg-emerald-50 text-emerald-600 rounded-2xl text-2xl">
                    <i class="fa-solid fa-square-poll-vertical"></i>
                </div>
            </div>
        </section>
    </main>

</body>
</html>