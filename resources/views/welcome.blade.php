<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIM-UKS Sekolah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">
    <nav class="bg-emerald-600 text-white p-4 shadow flex justify-between items-center px-8">
        <h1 class="font-bold text-lg">SIM-UKS Wikrama</h1>
        <div>
            <a href="{{ route('login') }}" class="bg-white text-emerald-700 px-4 py-2 rounded font-semibold mr-2">Login</a>
            <a href="{{ route('register') }}" class="bg-emerald-700 border border-white px-4 py-2 rounded font-semibold">Register</a>
        </div>
    </nav>
    <div class="flex-1 flex flex-col justify-center items-center text-center p-6">
        <h2 class="text-4xl font-extrabold mb-4 text-emerald-900">Sistem Informasi Manajemen Unit Kesehatan Sekolah</h2>
        <p class="text-lg text-slate-600 max-w-xl mb-6">Kelola data obat dan inventaris kesehatan sekolah dengan mudah dan terstruktur menggunakan Laravel.</p>
        <a href="{{ route('login') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-bold shadow hover:bg-emerald-700">Mulai Kelola UKS</a>
    </div>
</body>
</html>