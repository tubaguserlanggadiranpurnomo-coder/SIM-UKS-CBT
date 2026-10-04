<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan UKS - {{ $kunjungan->siswa->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-white p-8 text-slate-800 max-w-2xl mx-auto border border-slate-200 my-8">
    
    <div class="no-print mb-6 flex justify-end">
        <button onclick="window.print()" class="bg-slate-800 text-white px-4 py-2 rounded font-bold hover:bg-slate-900">🖨️ Cetak Surat</button>
        <a href="{{ route('petugas.kunjungan.index') }}" class="ml-2 bg-slate-200 px-4 py-2 rounded font-bold">Kembali</a>
    </div>

    <div class="text-center border-b-4 border-slate-800 pb-4 mb-6">
        <h1 class="text-2xl font-black uppercase">Unit Kesehatan Sekolah (UKS)</h1>
        <h2 class="text-xl font-bold">SMK Wikrama Bogor</h2>
        <p class="text-sm mt-1">Jl. Raya Wangun Kelurahan Sindangsari, Bogor Timur</p>
    </div>

    <h3 class="text-center font-bold text-lg mb-6 underline">SURAT KETERANGAN ISTIRAHAT</h3>

    <p class="mb-4">Berdasarkan hasil pemeriksaan petugas UKS pada hari ini, menerangkan bahwa siswa/i:</p>
    
    <table class="w-full mb-6 text-left">
        <tr><td class="w-1/3 py-1 font-semibold">Nama Lengkap</td><td>: {{ $kunjungan->siswa->name }}</td></tr>
        <tr><td class="py-1 font-semibold">Waktu Pemeriksaan</td><td>: {{ $kunjungan->updated_at->format('d M Y - H:i') }}</td></tr>
        <tr><td class="py-1 font-semibold">Keluhan</td><td>: {{ $kunjungan->keluhan }}</td></tr>
        <tr><td class="py-1 font-semibold">Hasil Diagnosa</td><td>: {{ $kunjungan->diagnosa ?? '-' }}</td></tr>
        <tr><td class="py-1 font-semibold">Tindakan/Obat</td><td>: {{ $kunjungan->obat->nama_obat ?? 'Tanpa obat' }}</td></tr>
    </table>

    <p class="mb-8 leading-relaxed">
        Siswa/i tersebut dalam kondisi kurang sehat dan disarankan untuk diberikan izin <strong>ISTIRAHAT DI UKS</strong> / <strong>PULANG</strong> sampai kondisinya membaik. Mohon permakluman dari Bapak/Ibu Guru yang mengajar.
    </p>

    <div class="flex justify-end text-center mt-12">
        <div>
            <p>Bogor, {{ date('d M Y') }}</p>
            <p class="mb-16 font-semibold">Petugas UKS</p>
            <p class="font-bold underline">{{ Auth::user()->name }}</p>
        </div>
    </div>
</body>
</html>