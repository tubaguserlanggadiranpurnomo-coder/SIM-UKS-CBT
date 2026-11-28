<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan UKS - {{ $kunjungan->user->name ?? 'Siswa' }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 15mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #333333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 15pt;
            text-transform: uppercase;
            font-weight: bold;
        }
        .header h2 {
            margin: 2px 0 0 0;
            font-size: 13pt;
            color: #047857;
        }
        .header p {
            margin: 2px 0 0 0;
            font-size: 8pt;
            color: #555555;
        }
        .title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 14px;
        }
        table.info {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }
        table.info td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 10pt;
        }
        .label-col {
            width: 32%;
            font-weight: bold;
            color: #444;
        }
        .colon-col {
            width: 3%;
        }
        .desc-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            border-radius: 4px;
            margin-bottom: 12px;
            font-size: 10pt;
        }
        .signature-table {
            width: 100%;
            margin-top: 24px;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 10pt;
        }
        .sign-space {
            height: 50px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Unit Kesehatan Sekolah (UKS)</h1>
        <h2>SMK WIKRAMA BOGOR</h2>
        <p>Jl. Raya Wangun Kel. Sindangsari, Kec. Bogor Timur, Kota Bogor, Jawa Barat</p>
    </div>

    <div class="title">SURAT KETERANGAN PEMERIKSAAN UKS</div>

    <p style="margin-bottom: 10px; font-size: 10pt;">
        Berdasarkan hasil pemeriksaan petugas UKS SMK Wikrama Bogor pada hari ini, menerangkan bahwa siswa berikut:
    </p>

    <table class="info">
        <tr>
            <td class="label-col">Nama Lengkap</td>
            <td class="colon-col">:</td>
            <td><strong>{{ $kunjungan->user->name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">NIS / Kelas</td>
            <td class="colon-col">:</td>
            <td>{{ $kunjungan->user?->siswa?->nis ?? '-' }} / {{ $kunjungan->user?->siswa?->rombel ?? '-' }} ({{ $kunjungan->user?->siswa?->rayon ?? '-' }})</td>
        </tr>
        <tr>
            <td class="label-col">Waktu Kunjungan</td>
            <td class="colon-col">:</td>
            <td>{{ ($kunjungan->date ?? $kunjungan->created_at ?? now())->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="label-col">Keluhan</td>
            <td class="colon-col">:</td>
            <td>{{ $kunjungan->keluhan }}</td>
        </tr>
        <tr>
            <td class="label-col">Hasil Diagnosa</td>
            <td class="colon-col">:</td>
            <td>{{ $kunjungan->diagnosa ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Tindakan / Terapi</td>
            <td class="colon-col">:</td>
            <td>{{ $kunjungan->tindakan ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Obat Diberikan</td>
            <td class="colon-col">:</td>
            <td>
                @if($kunjungan->obat->isNotEmpty())
                    {{ $kunjungan->obat->map(fn($o) => $o->nama_obat . ' (' . $o->pivot->jumlah . ' ' . $o->satuan . ')')->join(', ') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td class="label-col">Status Rekomendasi</td>
            <td class="colon-col">:</td>
            <td><strong>{{ $kunjungan->status }}</strong></td>
        </tr>
    </table>

    <div class="desc-box">
        @if($kunjungan->status === 'Istirahat')
            Siswa yang bersangkutan disarankan untuk <strong>beristirahat di ruang UKS</strong> sampai kondisinya membaik untuk mengikuti kegiatan belajar mengajar kembali.
        @elseif($kunjungan->status === 'Dipulangkan')
            Siswa yang bersangkutan direkomendasikan untuk <strong>diizinkan pulang</strong> ke rumah / dirujuk ke fasilitas kesehatan lebih lanjut untuk perawatan optimal.
        @else
            Siswa yang bersangkutan telah mendapatkan penanganan medis pertama di UKS dan diperbolehkan kembali beraktivitas sesuai anjuran petugas.
        @endif
        <br>
        <em>Mohon permakluman kepada Bapak/Ibu Guru dan pihak terkait.</em>
    </div>

    <table class="signature-table">
        <tr>
            <td></td>
            <td>
                Bogor, {{ now()->translatedFormat('d F Y') }}<br>
                Petugas UKS SMK Wikrama,
                <div class="sign-space"></div>
                <strong>{{ $petugas->name ?? Auth::user()->name }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
