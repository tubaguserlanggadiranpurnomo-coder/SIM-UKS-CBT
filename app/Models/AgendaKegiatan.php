<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgendaKegiatan extends Model
{
    protected $table = 'agenda_kegiatan';

    protected $fillable = ['nama_agenda', 'tanggal', 'lokasi', 'keterangan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function peserta(): HasMany
    {
        return $this->hasMany(PesertaAgenda::class, 'agenda_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'peserta_agenda', 'agenda_id', 'user_id')
            ->withPivot('status_kehadiran')
            ->withTimestamps();
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->tanggal->gte(today());
    }
}
