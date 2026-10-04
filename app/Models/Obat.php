<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;
    protected $fillable = ['nama_obat', 'kategori', 'stok', 'keterangan'];

    public function kunjungans() {
        return $this->hasMany(Kunjungan::class);
    }
}