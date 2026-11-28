<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agenda_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_agenda');
            $table->date('tanggal');
            $table->string('lokasi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('peserta_agenda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->constrained('agenda_kegiatan')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status_kehadiran', 20)->default('Terdaftar'); // Terdaftar | Hadir | Tidak Hadir
            $table->timestamps();
            $table->unique(['agenda_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_agenda');
        Schema::dropIfExists('agenda_kegiatan');
    }
};
