<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Learning</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 font-sans flex">

    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed shadow-xl">
        <div>
            <div class="flex items-center space-x-3 mb-8 px-2">
                <div class="bg-indigo-600 p-2 rounded-lg text-white">
                    <i class="fa-solid :graduate"></i>
                </div>
                <span class="text-xl font-bold text-white tracking-wide">E-Learning</span>
            </div>
            
            <nav class="space-y-2">
                <a href="/admin/dashboard" class="flex items-center space-x-3 px-4 py-3 bg-indigo-600 text-white rounded-lg font-medium transition">
                    <i class="fa-solid :chart-pie w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="/admin/users" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid :users w-5"></i>
                    <span>Kelola Pengguna</span>
                </a>
                <a href="/admin/kelas" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid :school w-5"></i>
                    <span>Kelola Kelas</span>
                </a>
                <a href="/admin/mapel" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
                    <i class="fa-solid :book-open w-5"></i>
                    <span>Mata Pelajaran</span>
                </a>
            </nav>
        </div>

        <div class="border-t border-slate-800 pt-4">
            <div class="flex items-center space-x-3 px-2 mb-4">
                <div class="w-9 h-9 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold text-sm">ADM</div>
                <div>
                    <h4 class="text-sm font-semibold text-white">Administrator</h4>
                    <span class="text-xs text-slate-500">Superuser</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf 
                <button class="w-full flex items-center space-x-3 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-medium transition text-sm shadow-md">
                    <i class="fa-solid :sign-out-alt"></i>
                    <span>Keluar Aplikasi</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <header class="flex justify-between items-center mb-8 bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Ringkasan Sistem</h1>
                <p class="text-sm text-slate-500">Selamat datang kembali, pengendali data akademik.</p>
            </div>
            <div class="text-sm font-medium text-slate-600 bg-slate-100 px-4 py-2 rounded-full shadow-inner">
                <i class="fa-regular :calendar-alt mr-2 text-indigo-500"></i> {{ date('d M Y') }}
            </div>
        </header>

        <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <span class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Total Guru Pengajar</span>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $totalGuru }} Guru</h3>
                </div>
                <div class="p-4 bg-indigo-50 text-indigo-600 rounded-2xl text-2xl">
                    <i class="fa-solid :chalkboard-user"></i>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <span class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Siswa Terdaftar</span>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ $totalSiswa }} Siswa</h3>
                </div>
                <div class="p-4 bg-emerald-50 text-emerald-600 rounded-2xl text-2xl">
                    <i class="fa-solid :user-graduate"></i>
                </div>
            </div>
        </section>

        <section class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-bold text-slate-800 mb-4">Akses Cepat Pengelolaan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="/admin/users" class="p-4 bg-slate-50 hover:bg-indigo-50 rounded-lg border border-slate-100 flex flex-col items-center justify-center text-center group transition">
                    <i class="fa-solid :user-plus text-slate-500 group-hover:text-indigo-600 text-xl mb-2"></i>
                    <span class="font-medium text-slate-700 group-hover:text-indigo-700 text-sm">Registrasi User</span>
                </a>
                <a href="/admin/kelas" class="p-4 bg-slate-50 hover:bg-amber-50 rounded-lg border border-slate-100 flex flex-col items-center justify-center text-center group transition">
                    <i class="fa-solid :folder-plus text-slate-500 group-hover:text-amber-600 text-xl mb-2"></i>
                    <span class="font-medium text-slate-700 group-hover:text-amber-700 text-sm">Buat Kelas Baru</span>
                </a>
                <a href="/admin/mapel" class="p-4 bg-slate-50 hover:bg-purple-50 rounded-lg border border-slate-100 flex flex-col items-center justify-center text-center group transition">
                    <i class="fa-solid :square-plus text-slate-500 group-hover:text-purple-600 text-xl mb-2"></i>
                    <span class="font-medium text-slate-700 group-hover:text-purple-700 text-sm">Tambah Mapel</span>
                </a>
            </div>
        </section>
    </main>

</body>
</html>