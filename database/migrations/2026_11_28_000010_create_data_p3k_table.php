<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel khusus Petugas UKS: inventaris P3K & alur rujukan.
     */
    public function up(): void
    {
        Schema::create('data_p3k', function (Blueprint $table) {
            $table->id();
            $table->string('nama_item', 120);
            $table->string('kategori', 40)->default('Obat P3K');
            $table->unsignedInteger('jumlah')->default(0);
            $table->string('satuan', 30)->default('pcs');
            $table->date('kadaluarsa')->nullable();
            $table->string('lokasi_simpan', 100)->nullable();
            $table->text('alur_rujukan')->nullable(); // langkah rujukan, khusus petugas
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_p3k');
    }
};
