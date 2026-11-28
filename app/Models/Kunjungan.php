<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = ['user_id', 'keluhan', 'diagnosa', 'tindakan', 'status', 'date'];

    public const STATUS = ['Menunggu Validasi', 'Diperiksa', 'Istirahat', 'Dipulangkan', 'Selesai'];

    public const STATUS_COLOR = [
        'Menunggu Validasi' => 'amber',
        'Diperiksa' => 'sky',
        'Istirahat' => 'indigo',
        'Dipulangkan' => 'rose',
        'Selesai' => 'emerald',
    ];

    protected function casts(): array
    {
        return ['date' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detailObat(): HasMany
    {
        return $this->hasMany(DetailPemberianObat::class);
    }

    public function obat(): BelongsToMany
    {
        return $this->belongsToMany(Obat::class, 'detail_pemberian_obat')
            ->withPivot('id', 'jumlah')
            ->withTimestamps();
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLOR[$this->status] ?? 'slate';
    }
}
