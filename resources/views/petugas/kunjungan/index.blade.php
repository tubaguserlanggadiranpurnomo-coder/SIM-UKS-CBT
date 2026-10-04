<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Validasi Kunjungan - Petugas UKS</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script></head>
<body class="bg-slate-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Panel Petugas UKS - Validasi & Rekam Medis</h1>
            <a href="{{ route('petugas.dashboard') }}" class="bg-slate-500 text-white px-3 py-1 rounded">Dashboard</a>
        </div>
        <table class="w-full text-left border">
            <tr class="bg-slate-100 border-b"><th class="p-2">Siswa</th><th class="p-2">Keluhan</th><th class="p-2">Status Saat Ini</th><th class="p-2">Aksi / Rekam Medis</th></tr>
            @foreach($kunjungans as $k)
            <tr class="border-b">
                <td class="p-2 font-semibold">{{ $k->siswa->name }}</td>
                <td class="p-2">{{ $k->keluhan }}</td>
                <td class="p-2"><span class="px-2 py-1 rounded text-xs font-bold bg-amber-100 text-amber-800">{{ $k->status }}</span></td>
                <td class="p-2">
                    <form action="{{ route('petugas.kunjungan.update', $k->id) }}" method="POST" class="flex gap-2 items-center">
                        @csrf @method('PUT')
                        <select name="status" class="border p-1 text-sm rounded">
                            <option value="Menunggu Validasi" {{ $k->status == 'Menunggu Validasi' ? 'selected' : '' }}>Menunggu Validasi</option>
                            <option value="Istirahat" {{ $k->status == 'Istirahat' ? 'selected' : '' }}>Istirahat</option>
                            <option value="Selesai" {{ $k->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <input type="text" name="diagnosa" value="{{ $k->diagnosa }}" placeholder="Diagnosa..." class="border p-1 text-sm rounded">
                        <select name="obat_id" class="border p-1 text-sm rounded">
                            <option value="">-- Pilih Obat --</option>
                            @foreach($obats as $obat)
                                <option value="{{ $obat->id }}" {{ $k->obat_id == $obat->id ? 'selected' : '' }}>{{ $obat->nama_obat }} (Stok: {{ $obat->stok }})</option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-emerald-600 text-white px-3 py-1 text-sm rounded">Simpan</button>
                        <a href="{{ route('petugas.kunjungan.cetak', $k->id) }}" target="_blank" class="bg-slate-800 text-white px-3 py-1 text-sm rounded hover:bg-slate-900 transition">Cetak</a>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>