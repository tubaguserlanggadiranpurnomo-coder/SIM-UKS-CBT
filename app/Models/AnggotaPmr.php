<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnggotaPmr extends Model
{
    protected $table = 'anggota_pmr';

    protected $fillable = ['siswa_id', 'jabatan', 'angkatan'];

    public const JABATAN = ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Koordinator', 'Anggota'];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function jadwalJaga(): HasMany
    {
        return $this->hasMany(JadwalJaga::class);
    }
}
