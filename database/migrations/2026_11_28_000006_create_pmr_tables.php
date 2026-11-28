<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_pmr', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->text('alasan');
            $table->string('status', 20)->default('Menunggu'); // Menunggu | Diterima | Ditolak
            $table->timestamps();
        });

        Schema::create('anggota_pmr', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->unique()->constrained('siswa')->cascadeOnDelete();
            $table->string('jabatan', 50)->default('Anggota');
            $table->string('angkatan', 10);
            $table->timestamps();
        });

        Schema::create('jadwal_jaga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_pmr_id')->constrained('anggota_pmr')->cascadeOnDelete();
            $table->string('hari', 10);
            $table->string('jam_jaga', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_jaga');
        Schema::dropIfExists('anggota_pmr');
        Schema::dropIfExists('pendaftaran_pmr');
    }
};
