<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiObat extends Model
{
    protected $table = 'transaksi_obat';

    protected $fillable = ['obat_id', 'jenis_transaksi', 'jumlah', 'tanggal', 'keterangan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class);
    }
}
