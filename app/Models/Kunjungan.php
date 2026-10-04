<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'keluhan', 'status', 'diagnosa', 'obat_id'];

    public function siswa() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function obat() {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}
