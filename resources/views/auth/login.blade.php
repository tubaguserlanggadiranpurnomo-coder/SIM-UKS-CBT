<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Login - SIM UKS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-emerald-700">Login UKS</h2>
        @if(session('success'))
            <div class="bg-emerald-100 text-emerald-700 p-2 rounded mb-4 text-sm">{{ session('success') }}</div>
        @endif
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" required class="w-full border rounded p-2 focus:ring focus:ring-emerald-300">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded p-2 focus:ring focus:ring-emerald-300">
            </div>
            <button type="submit" class="w-full bg-emerald-600 text-white p-2 rounded font-bold hover:bg-emerald-700">Login</button>
        </form>
        <p class="mt-4 text-sm text-center">Belum punya akun? <a href="{{ route('register') }}" class="text-emerald-600 font-semibold">Register</a></p>
    </div>
</body>
</html>