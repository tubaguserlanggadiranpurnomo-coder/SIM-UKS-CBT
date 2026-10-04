<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat - Petugas UKS</title>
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
                <li><a href="{{ route('petugas.dashboard') }}" class="block p-3 rounded-lg hover:bg-emerald-800 transition duration-200">Dashboard Utama</a></li>
                <li><a href="{{ route('petugas.kunjungan.index') }}" class="block p-3 rounded-lg hover:bg-emerald-800 transition duration-200">Validasi Kunjungan</a></li>
                <li><a href="{{ route('petugas.obat.index') }}" class="block p-3 rounded-lg bg-emerald-800 font-semibold shadow">Data Master Obat</a></li>
            </ul>
        </div>
        <div class="p-4 border-t border-emerald-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-rose-600 text-white p-3 rounded-lg font-bold hover:bg-rose-700 transition duration-200 shadow-md">Logout</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800">Inventaris Obat</h1>
                <p class="text-slate-500 mt-2">Kelola data master dan ketersediaan stok obat UKS.</p>
            </div>
            <a href="{{ route('petugas.obat.create') }}" class="bg-emerald-600 text-white px-5 py-2.5 rounded-lg font-bold shadow-md hover:bg-emerald-700 transition">
                + Tambah Obat
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded shadow-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-sm uppercase tracking-wider">
                        <th class="p-4 font-semibold">No</th>
                        <th class="p-4 font-semibold">Nama Obat</th>
                        <th class="p-4 font-semibold">Kategori</th>
                        <th class="p-4 font-semibold">Stok</th>
                        <th class="p-4 font-semibold">Keterangan</th>
                        <th class="p-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-700">
                    @forelse($obats as $index => $obat)
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                        <td class="p-4">{{ $index + 1 }}</td>
                        <td class="p-4 font-bold text-slate-800">{{ $obat->nama_obat }}</td>
                        <td class="p-4"><span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-semibold">{{ $obat->kategori }}</span></td>
                        <td class="p-4">
                            <span class="font-bold {{ $obat->stok < 10 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $obat->stok }}</span>
                        </td>
                        <td class="p-4 text-sm">{{ $obat->keterangan ?? '-' }}</td>
                        <td class="p-4 flex gap-2 justify-center">
                            <a href="{{ route('petugas.obat.edit', $obat->id) }}" class="bg-amber-500 text-white px-3 py-1.5 rounded shadow text-sm font-semibold hover:bg-amber-600 transition">Edit</a>
                            <form action="{{ route('petugas.obat.destroy', $obat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data obat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-rose-500 text-white px-3 py-1.5 rounded shadow text-sm font-semibold hover:bg-rose-600 transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-500">Belum ada data obat yang ditambahkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>