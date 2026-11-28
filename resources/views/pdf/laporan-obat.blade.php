<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Obat UKS</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        body { font-family: Arial, sans-serif; font-size: 9.5pt; color: #333; line-height: 1.3; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 14pt; text-transform: uppercase; }
        .header h2 { margin: 2px 0 0; font-size: 12pt; color: #047857; }
        .header p { margin: 2px 0 0; font-size: 8pt; color: #666; }
        .title { text-align: center; font-size: 11pt; font-weight: bold; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f3f4f6; font-size: 9pt; text-transform: uppercase; font-weight: bold; }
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
        LAPORAN MASTER DATA & INVENTARIS STOK OBAT<br>
        <span style="font-size: 9pt; font-weight: normal; color: #555;">Per Tanggal: {{ now()->translatedFormat('d F Y') }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">#</th>
                <th>Nama Obat</th>
                <th>Satuan</th>
                <th class="text-right">Sisa Stok</th>
                <th>Tanggal Kadaluarsa</th>
                <th>Status Persediaan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $o)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $o->nama_obat }}</strong></td>
                    <td>{{ $o->satuan }}</td>
                    <td class="text-right"><strong>{{ $o->stok }}</strong></td>
                    <td>{{ $o->kadaluarsa ? $o->kadaluarsa->format('d/m/Y') : '-' }}</td>
                    <td>
                        @if($o->stok <= 0)
                            <span style="color: #dc2626; font-weight: bold;">Habis</span>
                        @elseif($o->stok <= 10)
                            <span style="color: #d97706; font-weight: bold;">Menipis</span>
                        @else
                            <span style="color: #059669;">Tersedia</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data obat di inventaris.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Bogor, {{ now()->translatedFormat('d F Y') }}<br>Petugas Farmasi & UKS,</p>
        <br><br><br>
        <p><strong>{{ auth()->user()->name ?? 'Petugas UKS' }}</strong></p>
    </div>
</body>
</html>
