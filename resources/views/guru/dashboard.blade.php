<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guru Dashboard - E-Learning</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 font-sans flex">

    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed shadow-xl">
        <div>
            <div class="flex items-center space-x-3 mb-8 px-2">
                <div class="bg-teal-600 p-2 rounded-lg text-white">
                    <i class="fa-solid fa-graduation-cap text-lg"></i>
                </div>
                <span class="text-xl font-bold text-white tracking-wide">E-Learning</span>
            </div>
            
            <nav class="space-y-2">
                <a href="/guru/dashboard" class="flex items-center space-x-3 px-4 py-3 bg-teal-600 text-white rounded-lg font-medium transition">
                    <i class="fa-solid fa-chart-pie w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="/guru/materi/create" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid fa-book w-5"></i>
                    <span>Tambah Materi</span>
                </a>
                <a href="/guru/tugas" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid fa-list-check w-5"></i>
                    <span>Kelola Tugas</span>
                </a>
                <a href="/guru/nilai" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid fa-star w-5"></i>
                    <span>Input Nilai</span>
                </a>
            </nav>
        </div>

        <div class="border-t border-slate-800 pt-4">
            <div class="flex items-center space-x-3 px-2 mb-4">
                <div class="w-9 h-9 rounded-full bg-teal-500 flex items-center justify-center text-white font-bold text-sm">GRU</div>
                <div>
                    <h4 class="text-sm font-semibold text-white">Budi Utomo, S.Pd</h4>
                    <span class="text-xs text-slate-500">Tenaga Pengajar</span>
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
                <h1 class="text-2xl font-bold text-slate-800">Ruang Pengajar</h1>
                <p class="text-sm text-slate-500">Kelola bahan ajar, penugasan, dan evaluasi siswa di sini.</p>
            </div>
            <div class="text-sm font-medium text-slate-600 bg-slate-100 px-4 py-2 rounded-full shadow-inner">
                <i class="fa-regular fa-calendar mr-2 text-teal-500"></i> {{ date('d M Y') }}
            </div>
        </header>

        @if(session('success')) 
            <div class="bg-emerald-100 border border-emerald-200 text-emerald-800 p-4 rounded-xl mb-6 shadow-sm flex items-center space-x-3">
                <i class="fa-solid fa-circle-check text-xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div> 
        @endif

        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <span class="text-sm font-semibold text-slate-400 uppercase">Materi Ajar</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-1">Berbagi Berkas</h3>
                    <a href="/guru/materi/create" class="text-xs text-teal-600 font-semibold hover:underline mt-2 block">Buat Materi &rarr;</a>
                </div>
                <div class="p-4 bg-teal-50 text-teal-600 rounded-2xl text-2xl">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <span class="text-sm font-semibold text-slate-400 uppercase">Lembar Kerja</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-1">Evaluasi Tugas</h3>
                    <a href="/guru/tugas" class="text-xs text-teal-600 font-semibold hover:underline mt-2 block">Atur Penugasan &rarr;</a>
                </div>
                <div class="p-4 bg-amber-50 text-amber-600 rounded-2xl text-2xl">
                    <i class="fa-solid fa-book-open"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <span class="text-sm font-semibold text-slate-400 uppercase">Penilaian</span>
                    <h3 class="text-xl font-bold text-slate-800 mt-1">Skor Akademik</h3>
                    <a href="/guru/nilai" class="text-xs text-teal-600 font-semibold hover:underline mt-2 block">Input Nilai &rarr;</a>
                </div>
                <div class="p-4 bg-indigo-50 text-indigo-600 rounded-2xl text-2xl">
                    <i class="fa-solid fa-marker"></i>
                </div>
            </div>
        </section>

        <section class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-bold text-slate-800 mb-2">Panduan Aktivitas Kelas</h2>
            <p class="text-slate-600 text-sm leading-relaxed">
                Pilih salah satu menu di bilah navigasi samping (*sidebar*) atau tombol pintasan di atas untuk mengelola data operasional kelas Anda. Pastikan berkas atau batas waktu pengerjaan tugas (*deadline*) diisi dengan benar guna mempermudah akses siswa di akun mereka.
            </p>
        </section>
    </main>

</body>
</html>