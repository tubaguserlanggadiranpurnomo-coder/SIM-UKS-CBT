<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('kunjungans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relasi ke Siswa
        $table->text('keluhan');
        $table->enum('status', ['Menunggu Validasi', 'Istirahat', 'Selesai'])->default('Menunggu Validasi');
        $table->text('diagnosa')->nullable();
        $table->foreignId('obat_id')->nullable()->constrained('obats')->nullOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
