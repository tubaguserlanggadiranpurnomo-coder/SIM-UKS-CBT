<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Dashboard Siswa - SIM UKS</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script></head>
<body class="bg-slate-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Halo, {{ auth()->user()->name }} (Siswa)</h1>
            <form action="{{ route('logout') }}" method="POST">@csrf <button class="bg-red-500 text-white px-3 py-1 rounded">Logout</button></form>
        </div>

        <!-- Form Pengajuan Izin Mandiri -->
        <div class="bg-emerald-50 p-4 rounded mb-6 border border-emerald-200">
            <h2 class="font-bold text-emerald-800 mb-2">Ajukan Izin Kunjungan UKS</h2>
            <form action="{{ route('siswa.kunjungan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium">Keluhan / Alasan Kunjungan</label>
                    <textarea name="keluhan" required class="w-full border bg-white p-2 rounded" placeholder="Contoh: Pusing dan demam sejak pagi"></textarea>
                </div>
                <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded font-bold">Kirim Pengajuan</button>
            </form>
        </div>

        <!-- Riwayat & Status Pengajuan -->
        <h3 class="font-bold text-lg mb-3">Riwayat Kunjungan Saya</h3>
        <table class="w-full text-left border">
            <tr class="bg-slate-100 border-b"><th class="p-2">Tanggal</th><th class="p-2">Keluhan</th><th class="p-2">Status</th><th class="p-2">Diagnosa & Obat</th></tr>
            @foreach($kunjungans as $k)
            <tr class="border-b">
                <td class="p-2">{{ $k->created_at->format('d M Y H:i') }}</td>
                <td class="p-2">{{ $k->keluhan }}</td>
                <td class="p-2">
                    <span class="px-2 py-1 rounded text-xs font-bold 
                        {{ $k->status == 'Menunggu Validasi' ? 'bg-amber-100 text-amber-700' : ($k->status == 'Istirahat' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                        {{ $k->status }}
                    </span>
                </td>
                <td class="p-2 text-sm">{{ $k->diagnosa ?? '-' }} (Obat: {{ $k->obat->nama_obat ?? 'Tidak ada' }})</td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>