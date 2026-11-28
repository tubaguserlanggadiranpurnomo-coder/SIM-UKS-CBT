<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * Data khusus Petugas UKS: perlengkapan P3K & alur rujukan ke faskes.
 * Tidak memiliki endpoint untuk role siswa.
 */
class DataP3k extends Model
{
    protected $table = 'data_p3k';

    protected $fillable = [
        'nama_item',
        'kategori',
        'jumlah',
        'satuan',
        'kadaluarsa',
        'lokasi_simpan',
        'alur_rujukan',
        'catatan',
    ];

    public const KATEGORI = ['Obat P3K', 'Alat Medis', 'Bahan Habis Pakai', 'Perlengkapan Rujukan'];

    protected function casts(): array
    {
        return ['kadaluarsa' => 'date'];
    }

    /* ===================== SCOPE ===================== */

    public function scopeHabis($q)
    {
        return $q->where('jumlah', '<=', 0);
    }

    public function scopeKadaluarsaSoon($q, int $hari = 30)
    {
        return $q->whereNotNull('kadaluarsa')
            ->whereDate('kadaluarsa', '<=', now()->addDays($hari));
    }

    /* ===================== HELPER ===================== */

    protected function statusItem(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this->jumlah <= 0 => 'Habis',
                $this->kadaluarsa?->lte(today()) => 'Kadaluarsa',
                $this->kadaluarsa?->lte(now()->addDays(30)) => 'Menjelang Kadaluarsa',
                default => 'Aman',
            },
        );
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status_item) {
            'Habis', 'Kadaluarsa' => 'rose',
            'Menjelang Kadaluarsa' => 'amber',
            default => 'emerald',
        };
    }
}
