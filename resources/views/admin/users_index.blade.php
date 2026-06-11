<!DOCTYPE html>
<html lang="en">
<head><title>Kelola User</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 p-8">
    <a href="/admin/dashboard" class="text-blue-500">&larr; Kembali</a>
    <h1 class="text-2xl font-bold my-4">Tambah User Baru</h1>
    
    <form action="/admin/users" method="POST" class="bg-white p-4 rounded shadow mb-6 max-w-md">
        @csrf
        <input type="text" name="name" placeholder="Nama" class="border w-full p-2 mb-2" required>
        <input type="email" name="email" placeholder="Email" class="border w-full p-2 mb-2" required>
        <input type="password" name="password" placeholder="Password" class="border w-full p-2 mb-2" required>
        <select name="role" class="border w-full p-2 mb-4">
            <option value="guru">Guru</option>
            <option value="siswa">Siswa</option>
        </select>
        <button class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
    </form>

    <h2 class="text-xl font-bold mb-2">Daftar User Saat Ini (Tabel Users)</h2>
    <table class="w-full bg-white shadow rounded">
        <thead><tr class="bg-gray-200 text-left"><th class="p-2">Nama</th><th class="p-2">Email</th><th class="p-2">Role</th></tr></thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-b"><td class="p-2">{{ $user->name }}</td><td class="p-2">{{ $user->email }}</td><td class="p-2">{{ $user->role }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>