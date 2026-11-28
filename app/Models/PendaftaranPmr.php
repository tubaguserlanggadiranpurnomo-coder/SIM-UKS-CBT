<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranPmr extends Model
{
    protected $table = 'pendaftaran_pmr';

    protected $fillable = ['siswa_id', 'alasan', 'status'];

    public const STATUS = ['Menunggu', 'Diterima', 'Ditolak'];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}
