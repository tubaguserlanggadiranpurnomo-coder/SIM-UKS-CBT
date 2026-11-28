<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesertaAgenda extends Model
{
    protected $table = 'peserta_agenda';

    protected $fillable = ['agenda_id', 'user_id', 'status_kehadiran'];

    public const STATUS = ['Terdaftar', 'Hadir', 'Tidak Hadir'];

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(AgendaKegiatan::class, 'agenda_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
