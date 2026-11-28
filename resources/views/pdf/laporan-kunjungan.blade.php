<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS</title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: Arial, sans-serif; font-size: 9pt; color: #333; line-height: 1.3; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 14pt; text-transform: uppercase; }
        .header h2 { margin: 2px 0 0; font-size: 12pt; color: #047857; }
        .header p { margin: 2px 0 0; font-size: 8pt; color: #666; }
        .title { text-align: center; font-size: 11pt; font-weight: bold; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ddd; padding: 5px; text-align: left; }
        th { background-color: #f3f4f6; font-size: 8.5pt; text-transform: uppercase; font-weight: bold; }
        .text-center { text-align: center; }
        .badge { padding: 2px 6px; border-radius: 4px; font-weight: bold; font-size: 8pt; }
        .footer { margin-top: 20px; float: right; text-align: center; width: 200px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK WIKRAMA BOGOR</h1>
        <h2>UNIT KESEHATAN SEKOLAH (SIM-UKS)</h2>
        <p>Jl. Raya Wangun Kel. Sindangsari Kec. Bogor Timur, Kota Bogor · Telp. (0251) 8242411</p>
    </div>

    <div class="title">
        LAPORAN REKAM MEDIS & KUNJUNGAN SISWA<br>
        <span style="font-size: 9pt; font-weight: normal; color: #555;">Periode: {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">#</th>
                <th>Waktu</th>
                <th>Nama Siswa</th>
                <th>NIS / Rombel / Rayon</th>
                <th>Keluhan</th>
                <th>Diagnosa</th>
                <th>Tindakan UKS</th>
                <th>Obat Diberikan</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $k)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ ($k->date ?? $k->created_at)->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $k->user->name ?? '-' }}</strong></td>
                    <td>{{ $k->user->siswa->nis ?? '-' }} / {{ $k->user->siswa->rombel ?? '-' }} / {{ $k->user->siswa->rayon ?? '-' }}</td>
                    <td>{{ $k->keluhan }}</td>
                    <td>{{ $k->diagnosa ?? '-' }}</td>
                    <td>{{ $k->tindakan ?? '-' }}</td>
                    <td>{{ $k->obat->pluck('nama_obat')->join(', ') ?: '-' }}</td>
                    <td class="text-center">{{ $k->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data kunjungan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Bogor, {{ now()->translatedFormat('d F Y') }}<br>Petugas UKS,</p>
        <br><br><br>
        <p><strong>{{ auth()->user()->name ?? 'Petugas UKS' }}</strong></p>
    </div>
</body>
</html>
