<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai Saya - E-Learning</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 font-sans flex">

    <!-- SIDEBAR NAVIGATION (Konsisten dengan Dashboard Siswa) -->
    <aside class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between fixed shadow-xl">
        <div>
            <!-- Header Brand -->
            <div class="flex items-center space-x-3 mb-8 px-2">
                <div class="bg-violet-600 p-2 rounded-lg text-white">
                    <i class="fa-solid fa-graduation-cap text-lg"></i>
                </div>
                <span class="text-xl font-bold text-white tracking-wide">E-Learning</span>
            </div>
            
            <!-- Navigation Links -->
            <nav class="space-y-2">
                <a href="/siswa/dashboard" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-lg font-medium transition text-slate-400">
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
                <a href="/siswa/nilai" class="flex items-center space-x-3 px-4 py-3 bg-violet-600 text-white rounded-lg font-medium transition">
                    <i class="fa-solid fa-award w-5"></i>
                    <span>Lihat Nilai</span>
                </a>
            </nav>
        </div>

        <!-- User Profile & Logout -->
        <div class="border-t border-slate-800 pt-4">
            <div class="flex items-center space-x-3 px-2 mb-4">
                <div class="w-9 h-9 rounded-full bg-violet-500 flex items-center justify-center text-white font-bold text-sm">SSW</div>
                <div>
                    <h4 class="text-sm font-semibold text-white">{{ auth()->user()->name ?? 'Siswa Aktif' }}</h4>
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

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 ml-64 p-8">
        
        <!-- TOP BAR / HEADER -->
        <header class="flex justify-between items-center mb-8 bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 font-semibold uppercase tracking-wider mb-1">
                    <a href="/siswa/dashboard" class="hover:text-violet-600 transition">Dashboard</a>
                    <span>&bull;</span>
                    <span class="text-slate-600">Nilai Tugas</span>
                </div>
                <h1 class="text-2xl font-bold text-slate-800">Transkrip Skor Penugasan</h1>
            </div>
            <div class="text-sm font-medium text-slate-600 bg-slate-100 px-4 py-2 rounded-full shadow-inner">
                <i class="fa-solid fa-book mr-2 text-violet-500"></i> Rekap Akademik
            </div>
        </header>

        <!-- TABLE CARD -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-700">Daftar Nilai Masuk (`tabel nilai` & `tabel tugas`)</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-xs">
                            <th class="p-4">Nama Penugasan</th>
                            <th class="p-4 text-center">Status Kelulusan</th>
                            <th class="p-4 text-center">Skor Angka</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700 divide-y divide-slate-100">
                        @forelse($nilais as $nilai)
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Hubungan relasi object tugas, sesuaikan dengan nama kolom database kamu -->
                            <td class="p-4 font-medium text-slate-800">
                                {{ $nilai->judul_tugas ?? $nilai->tugas->judul_tugas }}
                            </td>
                            
                            <!-- Status kelulusan dinamis berdasarkan nilai KKM (misal KKM: 75) -->
                            <td class="p-4 text-center">
                                @if(($nilai->skor) >= 75)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        <i class="fa-solid fa-circle-check mr-1.5"></i> Kompeten
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        <i class="fa-solid fa-circle-exclamation mr-1.5"></i> Perbaikan (Remedial)
                                    </span>
                                @endif
                            </td>
                            
                            <!-- Skor Angka Besar -->
                            <td class="p-4 text-center">
                                <span class="text-lg font-extrabold {{ $nilai->skor >= 75 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $nilai->skor }}
                                </span>
                                <span class="text-xs text-slate-400">/100</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-12 text-center text-slate-400">
                                <div class="text-4xl mb-3 text-slate-300">
                                    <i class="fa-regular fa-folder-open"></i>
                                </div>
                                <p class="font-medium">Belum ada nilai yang diinputkan oleh guru.</p>
                                <p class="text-xs text-slate-400 mt-1">Nilai tugas akan muncul di sini secara otomatis setelah diperiksa.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>