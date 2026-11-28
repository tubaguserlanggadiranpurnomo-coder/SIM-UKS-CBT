<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = ['user_id', 'nis', 'rayon', 'rombel', 'jenis_kelamin', 'golongan_darah'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pendaftaranPmr(): HasMany
    {
        return $this->hasMany(PendaftaranPmr::class);
    }

    public function anggotaPmr(): HasOne
    {
        return $this->hasOne(AnggotaPmr::class);
    }
}
