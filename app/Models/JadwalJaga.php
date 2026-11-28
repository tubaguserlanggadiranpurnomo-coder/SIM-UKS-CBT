<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalJaga extends Model
{
    protected $table = 'jadwal_jaga';

    protected $fillable = ['anggota_pmr_id', 'hari', 'jam_jaga'];

    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    public const JAM = ['07.00 - 10.00', '10.00 - 12.30', '12.30 - 15.00', '15.00 - 16.30'];

    public function anggotaPmr(): BelongsTo
    {
        return $this->belongsTo(AnggotaPmr::class);
    }
}
