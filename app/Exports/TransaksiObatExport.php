<?php

namespace App\Exports;

use App\Models\TransaksiObat;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiObatExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private int $no = 0;

    public function __construct(private string $dari, private string $sampai) {}

    public function query(): Builder
    {
        return TransaksiObat::query()
            ->with('obat')
            ->whereBetween('tanggal', [$this->dari, $this->sampai])
            ->orderBy('tanggal')->orderBy('id');
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Nama Obat', 'Jenis', 'Jumlah', 'Satuan', 'Keterangan'];
    }

    public function map($t): array
    {
        return [
            ++$this->no,
            $t->tanggal->format('d/m/Y'),
            $t->obat->nama_obat ?? '-',
            ucfirst($t->jenis_transaksi),
            $t->jumlah,
            $t->obat->satuan ?? '-',
            $t->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '059669']]]];
    }

    public function title(): string
    {
        return 'Transaksi Obat';
    }
}
