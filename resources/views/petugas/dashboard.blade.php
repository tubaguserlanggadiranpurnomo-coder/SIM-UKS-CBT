<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - SIM UKS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden">
    
    <!-- Sidebar -->
    <div class="w-64 bg-emerald-900 text-white flex flex-col justify-between shadow-xl z-10">
        <div>
            <div class="p-6 border-b border-emerald-800">
                <h2 class="text-2xl font-bold tracking-tight">SIM-UKS</h2>
                <p class="text-emerald-300 text-sm mt-1">Panel Petugas</p>
            </div>
            <ul class="p-4 space-y-2">
                <li>
                    <a href="{{ route('petugas.dashboard') }}" class="block p-3 rounded-lg bg-emerald-800 font-semibold shadow">
                        Dashboard Utama
                    </a>
                </li>
                <li>
                    <a href="{{ route('petugas.kunjungan.index') }}" class="block p-3 rounded-lg hover:bg-emerald-800 transition duration-200">
                        Validasi Kunjungan
                    </a>
                </li>
                <li>
                    <a href="{{ route('petugas.obat.index') }}" class="block p-3 rounded-lg hover:bg-emerald-800 transition duration-200">
                        Data Master Obat
                    </a>
                </li>
            </ul>
        </div>
        <div class="p-4 border-t border-emerald-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-rose-600 text-white p-3 rounded-lg font-bold hover:bg-rose-700 transition duration-200 shadow-md">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8 overflow-y-auto">
        
        <!-- Header Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-800">Halo, {{ Auth::user()->name }}!</h1>
            <p class="text-slate-500 mt-2 text-lg">Selamat datang di Pusat Kendali SIM-UKS. Berikut adalah ringkasan hari ini.</p>
        </div>

        <!-- Statistik Cards -->
         <!-- Alert Stok Menipis -->
        @if($obatMenipis->count() > 0)
        <div class="bg-rose-50 border-l-4 border-rose-500 p-4 mb-8 rounded-r-xl shadow-sm">
            <div class="flex items-center mb-2">
                <svg class="w-6 h-6 text-rose-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h3 class="text-rose-800 font-bold text-lg">Peringatan: Stok Obat Menipis!</h3>
            </div>
            <ul class="list-disc list-inside text-rose-700 ml-8">
                @foreach($obatMenipis as $o)
                    <li><strong>{{ $o->nama_obat }}</strong> tersisa {{ $o->stok }} unit.</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-l-4 border-l-blue-500">
                <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-1">Total Siswa</h3>
                <p class="text-4xl font-black text-slate-700">{{ $totalSiswa }}</p>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-l-4 border-l-amber-500">
                <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-1">Menunggu Validasi</h3>
                <p class="text-4xl font-black text-amber-600">{{ $pendingCount }}</p>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-l-4 border-l-emerald-500">
                <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-1">Total Kunjungan</h3>
                <p class="text-4xl font-black text-slate-700">{{ $totalKunjungan }}</p>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 border-l-4 border-l-rose-500">
                <h3 class="text-slate-400 text-sm font-bold uppercase tracking-wider mb-1">Jenis Obat</h3>
                <p class="text-4xl font-black text-slate-700">{{ $totalObat }}</p>
            </div>

        </div>

        <!-- Aksi Cepat -->
        <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-100">
            <h2 class="text-xl font-bold text-slate-800 mb-6">Aksi Cepat</h2>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('petugas.kunjungan.index') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition shadow">
                    Tinjau Pengajuan Masuk
                </a>
                <a href="{{ route('petugas.obat.index') }}" class="bg-slate-800 text-white px-6 py-3 rounded-lg font-semibold hover:bg-slate-900 transition shadow">
                    Kelola Inventaris Obat
                </a>
            </div>
        </div>

    </div>
</body>
</html>