<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KunjunganExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private int $no = 0;

    public function __construct(private string $dari, private string $sampai, private ?string $status = null) {}

    public function query(): Builder
    {
        return Kunjungan::query()
            ->with(['user.siswa', 'obat'])
            ->whereDate('date', '>=', $this->dari)
            ->whereDate('date', '<=', $this->sampai)
            ->when($this->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('date');
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'NIS', 'Nama Siswa', 'Rombel', 'Rayon', 'Keluhan', 'Diagnosa', 'Tindakan', 'Obat Diberikan', 'Status'];
    }

    public function map($k): array
    {
        return [
            ++$this->no,
            $k->date->format('d/m/Y H:i'),
            $k->user->siswa->nis ?? '-',
            $k->user->name,
            $k->user->siswa->rombel ?? '-',
            $k->user->siswa->rayon ?? '-',
            $k->keluhan,
            $k->diagnosa ?? '-',
            $k->tindakan ?? '-',
            $k->obat->map(fn ($o) => "{$o->nama_obat} ({$o->pivot->jumlah} {$o->satuan})")->implode(', ') ?: '-',
            $k->status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '059669']]]];
    }

    public function title(): string
    {
        return 'Kunjungan UKS';
    }
}
