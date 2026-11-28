<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = ['nama_obat', 'stok', 'satuan', 'kadaluarsa'];

    public const BATAS_STOK_MENIPIS = 10;

    protected function casts(): array
    {
        return ['kadaluarsa' => 'date', 'stok' => 'integer'];
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiObat::class);
    }

    public function detailPemberian(): HasMany
    {
        return $this->hasMany(DetailPemberianObat::class);
    }

    /* ===== Scope untuk filter ORM ===== */

    public function scopeMenipis(Builder $query): Builder
    {
        return $query->where('stok', '<=', self::BATAS_STOK_MENIPIS);
    }

    public function scopeHampirKadaluarsa(Builder $query, int $hari = 30): Builder
    {
        return $query->whereNotNull('kadaluarsa')->whereDate('kadaluarsa', '<=', now()->addDays($hari));
    }

    public function getStatusStokAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }

        return $this->stok <= self::BATAS_STOK_MENIPIS ? 'Menipis' : 'Aman';
    }

    public function getStatusKadaluarsaAttribute(): ?string
    {
        if (! $this->kadaluarsa) {
            return null;
        }
        if ($this->kadaluarsa->isPast()) {
            return 'Kadaluarsa';
        }

        return $this->kadaluarsa->lte(now()->addDays(30)) ? 'Segera' : 'Aman';
    }
}
