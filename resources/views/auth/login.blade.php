<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Login E-Learning</h2>
        @if($errors->any()) <p class="text-red-500 mb-4 text-sm">{{ $errors->first() }}</p> @endif
        <form action="/login" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 text-sm">Email</label>
                <input type="email" name="email" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-6">
                <label class="block mb-1 text-sm">Password</label>
                <input type="password" name="password" class="w-full border p-2 rounded" required>
            </div>
            <button class="bg-blue-500 text-white w-full py-2 rounded font-semibold">Masuk</button>
        </form>
    </div>
</body>
</html>