<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mutasi Transaksi Stok Obat</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        body { font-family: Arial, sans-serif; font-size: 9.5pt; color: #333; line-height: 1.3; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 14pt; text-transform: uppercase; }
        .header h2 { margin: 2px 0 0; font-size: 12pt; color: #047857; }
        .header p { margin: 2px 0 0; font-size: 8pt; color: #666; }
        .title { text-align: center; font-size: 11pt; font-weight: bold; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; margin-bottom: 16px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f3f4f6; font-size: 8.5pt; text-transform: uppercase; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 24px; float: right; text-align: center; width: 200px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK WIKRAMA BOGOR</h1>
        <h2>UNIT KESEHATAN SEKOLAH (SIM-UKS)</h2>
        <p>Jl. Raya Wangun Kel. Sindangsari Kec. Bogor Timur, Kota Bogor · Telp. (0251) 8242411</p>
    </div>

    <div class="title">
        LAPORAN MUTASI & TRANSAKSI STOK OBAT<br>
        <span style="font-size: 9pt; font-weight: normal; color: #555;">Periode: {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</span>
    </div>

    <h3 style="font-size: 10pt; margin: 10px 0 4px; text-transform: uppercase;">1. Riwayat Transaksi Mutasi</h3>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">#</th>
                <th>Tanggal</th>
                <th>Nama Obat</th>
                <th>Jenis Transaksi</th>
                <th class="text-right">Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $t)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td><strong>{{ $t->obat->nama_obat ?? 'Obat' }}</strong></td>
                    <td style="color: {{ $t->jenis_transaksi === 'masuk' ? '#059669' : '#dc2626' }}; font-weight: bold;">
                        {{ ucfirst($t->jenis_transaksi) }}
                    </td>
                    <td class="text-right"><strong>{{ $t->jenis_transaksi === 'masuk' ? '+' : '-' }}{{ $t->jumlah }} {{ $t->obat->satuan ?? '' }}</strong></td>
                    <td>{{ $t->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Bogor, {{ now()->translatedFormat('d F Y') }}<br>Penanggung Jawab Inventaris,</p>
        <br><br><br>
        <p><strong>{{ auth()->user()->name ?? 'Petugas UKS' }}</strong></p>
    </div>
</body>
</html>
