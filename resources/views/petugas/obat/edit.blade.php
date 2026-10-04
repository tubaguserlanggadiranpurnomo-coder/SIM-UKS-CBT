<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Obat - SIM UKS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 flex h-screen items-center justify-center p-6">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-lg border border-slate-100">
        <h2 class="text-2xl font-bold mb-6 text-slate-800">Edit Data Obat</h2>
        
        <form action="{{ route('petugas.obat.update', $obat->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Obat</label>
                <input type="text" name="nama_obat" value="{{ $obat->nama_obat }}" required class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500 outline-none transition">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                <input type="text" name="kategori" value="{{ $obat->kategori }}" required class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500 outline-none transition">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Stok Saat Ini</label>
                <input type="number" name="stok" value="{{ $obat->stok }}" required min="0" class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500 outline-none transition">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring focus:ring-emerald-200 focus:border-emerald-500 outline-none transition">{{ $obat->keterangan }}</textarea>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-amber-500 text-white px-4 py-2.5 rounded-lg font-bold shadow hover:bg-amber-600 transition">Update Data</button>
                <a href="{{ route('petugas.obat.index') }}" class="px-4 py-2.5 rounded-lg font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition border border-slate-200">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>